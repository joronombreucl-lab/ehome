<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request token.');
    redirect('../admin/categories.php');
}

$action = (string)($_POST['action'] ?? '');
$id     = (int)($_POST['id'] ?? 0);

if ($action === 'delete') {
    $cnt = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
    $cnt->execute([$id]);
    if ((int)$cnt->fetchColumn() > 0) {
        set_flash('error', 'Cannot delete a category that still contains products. Reassign or remove its products first.');
        redirect('../admin/categories.php');
    }
    $st = db()->prepare('SELECT image FROM categories WHERE id = ?');
    $st->execute([$id]);
    if ($r = $st->fetch()) {
        safe_delete_upload($r['image']);
    }
    db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
    set_flash('success', 'Category deleted.');
    redirect('../admin/categories.php');
}

$name      = trim((string)($_POST['name'] ?? ''));
$desc      = trim((string)($_POST['description'] ?? ''));
$order     = (int)($_POST['display_order'] ?? 0);
$status    = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
$isPopular = isset($_POST['is_popular']) ? 1 : 0;

if ($name === '') {
    set_flash('error', 'Category name is required.');
    redirect('../admin/categories.php');
}

$upload = handle_image_upload($_FILES['image'] ?? [], UPLOAD_PRODUCTS_DIR, 'uploads/products');
if (!$upload['ok']) {
    set_flash('error', $upload['error']);
    redirect('../admin/categories.php');
}

if ($action === 'create') {
    $slug = unique_slug('categories', slugify($name));
    db()->prepare('INSERT INTO categories (name, slug, description, image, is_popular, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$name, $slug, $desc, $upload['path'], $isPopular, $order, $status]);
    set_flash('success', 'Category added.');
} else {
    $prev = db()->prepare('SELECT image FROM categories WHERE id = ?');
    $prev->execute([$id]);
    $oldImg = $prev->fetchColumn() ?: null;
    $imgPath = $upload['path'] ?? $oldImg;
    if ($upload['path'] && $oldImg) {
        safe_delete_upload($oldImg);
    }
    $slug = unique_slug('categories', slugify($name), $id);
    db()->prepare('UPDATE categories SET name=?, slug=?, description=?, image=?, is_popular=?, display_order=?, status=? WHERE id=?')
        ->execute([$name, $slug, $desc, $imgPath, $isPopular, $order, $status, $id]);
    set_flash('success', 'Category updated.');
}

redirect('../admin/categories.php');