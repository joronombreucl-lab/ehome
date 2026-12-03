<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));
if (mb_strlen($q) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$like = '%' . $q . '%';
$stmt = db()->prepare(
    "SELECT p.name, p.slug, p.price, p.discount_price, p.main_image, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'active' AND c.status = 'active'
       AND (p.name LIKE ? OR p.short_description LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)
     ORDER BY p.is_featured DESC, p.created_at DESC
     LIMIT 6"
);
$stmt->execute([$like, $like, $like, $like]);
$rows = $stmt->fetchAll();

$results = array_map(static function (array $row): array {
    $displayPrice = has_discount($row)
        ? format_price((string)$row['discount_price'])
        : format_price($row['price'] !== null ? (string)$row['price'] : null);
    return [
        'name'     => $row['name'],
        'slug'     => $row['slug'],
        'category' => $row['category_name'],
        'price'    => $displayPrice,
        'image'    => image_url($row['main_image']),
    ];
}, $rows);

echo json_encode(['results' => $results]);