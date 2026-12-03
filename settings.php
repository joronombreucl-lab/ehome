<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request token.');
    redirect('../admin/settings.php');
}

$action = (string)($_POST['action'] ?? '');

if ($action === 'update_settings') {
    $allowedKeys = [
        'site_name', 'site_tagline', 'announcement_text', 'hero_title', 'hero_subtitle',
        'about_headline', 'about_intro', 'about_body', 'about_mission', 'about_vision',
        'contact_address', 'contact_phone', 'contact_email', 'contact_hours', 'contact_map_embed',
        'currency_symbol', 'footer_about'
    ];
    $upsert = db()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    foreach (($_POST['settings'] ?? []) as $k => $v) {
        if (in_array($k, $allowedKeys, true)) {
            $upsert->execute([$k, trim((string)$v)]);
        }
    }
    $heroUpload = handle_image_upload($_FILES['hero_image'] ?? [], UPLOAD_BANNERS_DIR, 'uploads/banners');
    if ($heroUpload['ok'] && $heroUpload['path']) {
        safe_delete_upload(setting('hero_image'));
        $upsert->execute(['hero_image', $heroUpload['path']]);
    }
    set_flash('success', 'Website settings updated successfully.');
    redirect('../admin/settings.php');
}

if ($action === 'change_password') {
    $current = (string)($_POST['current_password'] ?? '');
    $newPass = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    $stmt = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    $hash = (string)$stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        set_flash('error', 'Current password is incorrect.');
    } elseif (strlen($newPass) < 8 || $newPass !== $confirm) {
        set_flash('error', 'New password must be at least 8 characters and match confirmation.');
    } else {
        db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($newPass, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        set_flash('success', 'Admin password updated.');
    }
    redirect('../admin/settings.php');
}

redirect('../admin/settings.php');