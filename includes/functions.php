<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    start_secure_session();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    start_secure_session();
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

function unique_slug(string $table, string $baseSlug, ?int $ignoreId = null): string
{
    $allowedTables = ['products', 'categories'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Invalid table for slug check.');
    }
    $slug = $baseSlug;
    $counter = 1;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?" . ($ignoreId ? " AND id != ?" : "") . " LIMIT 1";
        $params = $ignoreId ? [$slug, $ignoreId] : [$slug];
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $counter++;
        $slug = $baseSlug . '-' . $counter;
    }
}

function get_settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $rows = db()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
    $cache = [];
    foreach ($rows as $row) {
        $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = get_settings();
    return isset($all[$key]) && $all[$key] !== null ? (string)$all[$key] : $default;
}

function get_active_categories(): array
{
    $sql = "SELECT c.*,
                   (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.status = 'active') AS product_count
            FROM categories c
            WHERE c.status = 'active'
            ORDER BY c.display_order ASC, c.name ASC";
    return db()->query($sql)->fetchAll();
}

function format_price(?string $amount): string
{
    if ($amount === null || $amount === '' || (float)$amount <= 0) {
        return 'Price Upon Inquiry';
    }
    return setting('currency_symbol', '₱') . number_format((float)$amount, 2);
}

function has_discount(array $product): bool
{
    return !empty($product['price'])
        && !empty($product['discount_price'])
        && (float)$product['discount_price'] > 0
        && (float)$product['discount_price'] < (float)$product['price'];
}

function discount_percentage(array $product): int
{
    if (!has_discount($product)) {
        return 0;
    }
    return (int)round((((float)$product['price'] - (float)$product['discount_price']) / (float)$product['price']) * 100);
}

function availability_meta(string $status): array
{
    return match ($status) {
        'in_stock'      => ['label' => 'Available In Store', 'class' => 'badge-stock-in'],
        'limited_stock' => ['label' => 'Limited Stock',      'class' => 'badge-stock-low'],
        'out_of_stock'  => ['label' => 'Currently Out of Stock', 'class' => 'badge-stock-out'],
        default         => ['label' => 'Check Availability', 'class' => 'badge-stock-inquire'],
    };
}

function parse_specifications(?string $raw): array
{
    if (!$raw) {
        return [];
    }
    $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
    $specs = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (str_contains($line, ':')) {
            [$k, $v] = explode(':', $line, 2);
            $specs[] = ['label' => trim($k), 'value' => trim($v)];
        } else {
            $specs[] = ['label' => 'Detail', 'value' => $line];
        }
    }
    return $specs;
}

function image_url(?string $path, string $prefix = ''): string
{
    if (!empty($path)) {
        $clean = ltrim($path, '/');
        if (file_exists(ROOT_PATH . '/' . $clean)) {
            return $prefix . $clean;
        }
    }
    // Lightweight inline SVG fallback so no broken image icon ever appears
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 450">'
         . '<rect width="600" height="450" fill="#F8F7F5"/>'
         . '<rect x="235" y="135" width="130" height="130" rx="24" fill="#FFF3EC" stroke="#F26522" stroke-opacity="0.25" stroke-width="2"/>'
         . '<path d="M268 205 L300 175 L332 205" fill="none" stroke="#F26522" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>'
         . '<path d="M278 202 V232 H322 V202" fill="none" stroke="#1A1D21" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
         . '<text x="300" y="308" text-anchor="middle" font-family="sans-serif" font-size="16" font-weight="700" fill="#1A1D21">EHome Product Visual</text>'
         . '<text x="300" y="332" text-anchor="middle" font-family="sans-serif" font-size="12" fill="#6B7280">Upload product photo via Admin Dashboard</text>'
         . '</svg>';
    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function handle_image_upload(array $file, string $targetDir, string $relativePrefix): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed. Please try again.'];
    }
    if (($file['size'] ?? 0) > MAX_UPLOAD_BYTES) {
        return ['ok' => false, 'error' => 'Image exceeds the 4 MB size limit.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WEBP images are permitted.'];
    }
    if (@getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $ext      = ALLOWED_IMAGE_MIMES[$mime];
    $filename = bin2hex(random_bytes(12)) . '-' . time() . '.' . $ext;
    $dest     = rtrim($targetDir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Could not save uploaded image. Check folder permissions.'];
    }

    return ['ok' => true, 'path' => trim($relativePrefix, '/') . '/' . $filename];
}

function safe_delete_upload(?string $relativePath): void
{
    if (empty($relativePath) || !str_starts_with($relativePath, 'uploads/')) {
        return;
    }
    $full = realpath(ROOT_PATH . '/' . $relativePath);
    $uploadsRoot = realpath(ROOT_PATH . '/uploads');
    if ($full && $uploadsRoot && str_starts_with($full, $uploadsRoot) && is_file($full)) {
        @unlink($full);
    }
}