<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request token.');
    redirect('../admin/products.php');
}

$action = (string)($_POST['action'] ?? '');

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $st = db()->prepare('SELECT main_image FROM products WHERE id = ?');
    $st->execute([$id]);
    if ($row = $st->fetch()) {
        safe_delete_upload($row['main_image']);
    }
    $imgs = db()->prepare('SELECT image_path FROM product_images WHERE product_id = ?');
    $imgs->execute([$id]);
    foreach ($imgs->fetchAll() as $gi) {
        safe_delete_upload($gi['image_path']);
    }
    db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    set_flash('success', 'Product deleted.');
    redirect('../admin/products.php');
}

if ($action === 'delete_gallery_image') {
    $imgId = (int)($_POST['image_id'] ?? 0);
    $prodId = (int)($_POST['product_id'] ?? 0);
    $st = db()->prepare('SELECT image_path FROM product_images WHERE id = ? AND product_id = ?');
    $st->execute([$imgId, $prodId]);
    if ($row = $st->fetch()) {
        safe_delete_upload($row['image_path']);
        db()->prepare('DELETE FROM product_images WHERE id = ?')->execute([$imgId]);
        set_flash('success', 'Gallery image removed.');
    }
    redirect('../admin/products.php?edit=' . $prodId);
}

$id          = (int)($_POST['id'] ?? 0);
$categoryId  = (int)($_POST['category_id'] ?? 0);
$name        = trim((string)($_POST['name'] ?? ''));
$sku         = trim((string)($_POST['sku'] ?? '')) ?: null;
$shortDesc   = trim((string)($_POST['short_description'] ?? ''));
$description = trim((string)($_POST['description'] ?? ''));
$specs       = trim((string)($_POST['specifications'] ?? ''));
$price       = ($_POST['price'] ?? '') !== '' ? (float)$_POST['price'] : null;
$discPrice   = ($_POST['discount_price'] ?? '') !== '' ? (float)$_POST['discount_price'] : null;
$availability = in_array($_POST['availability'] ?? '', ['in_stock', 'limited_stock', 'out_of_stock', 'inquire'], true) ? $_POST['availability'] : 'inquire';
$status      = ($_POST['status'] ?? 'active') === 'draft' ? 'draft' : 'active';
$isFeatured  = isset($_POST['is_featured']) ? 1 : 0;
$isSample    = isset($_POST['is_sample']) ? 1 : 0;

if ($name === '' || $categoryId <= 0) {
    set_flash('error', 'Product name and category are required.');
    redirect('../admin/products.php' . ($id ? '?edit=' . $id : '?action=new'));
}

$upload = handle_image_upload($_FILES['main_image'] ?? [], UPLOAD_PRODUCTS_DIR, 'uploads/products');
if (!$upload['ok']) {
    set_flash('error', $upload['error']);
    redirect('../admin/products.php' . ($id ? '?edit=' . $id : '?action=new'));
}

if ($action === 'create') {
    $slug = unique_slug('products', slugify($name));
    $stmt = db()->prepare(
        'INSERT INTO products (category_id, sku, name, slug, short_description, description, specifications, price, discount_price, main_image, availability, is_featured, is_sample, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$categoryId, $sku, $name, $slug, $shortDesc, $description, $specs, $price, $discPrice, $upload['path'], $availability, $isFeatured, $isSample, $status]);
    $id = (int)db()->lastInsertId();
    $msg = 'Product created successfully.';
} else {
    $existing = db()->prepare('SELECT main_image FROM products WHERE id = ?');
    $existing->execute([$id]);
    $prev = $existing->fetch();
    $mainImage = $upload['path'] ?? ($prev['main_image'] ?? null);
    if ($upload['path'] && !empty($prev['main_image'])) {
        safe_delete_upload($prev['main_image']);
    }
    $slug = unique_slug('products', slugify($name), $id);
    $stmt = db()->prepare(
        'UPDATE products SET category_id=?, sku=?, name=?, slug=?, short_description=?, description=?, specifications=?, price=?, discount_price=?, main_image=?, availability=?, is_featured=?, is_sample=?, status=? WHERE id=?'
    );
    $stmt->execute([$categoryId, $sku, $name, $slug, $shortDesc, $description, $specs, $price, $discPrice, $mainImage, $availability, $isFeatured, $isSample, $status, $id]);
    $msg = 'Product updated successfully.';
}

// Handle additional gallery uploads
if (!empty($_FILES['gallery_images']['name'][0])) {
    $count = count($_FILES['gallery_images']['name']);
    $insImg = db()->prepare('INSERT INTO product_images (product_id, image_path, alt_text, sort_order) VALUES (?, ?, ?, ?)');
    for ($i = 0; $i < $count; $i++) {
        $single = [
            'name'     => $_FILES['gallery_images']['name'][$i],
            'type'     => $_FILES['gallery_images']['type'][$i],
            'tmp_name' => $_FILES['gallery_images']['tmp_name'][$i],
            'error'    => $_FILES['gallery_images']['error'][$i],
            'size'     => $_FILES['gallery_images']['size'][$i],
        ];
        $gRes = handle_image_upload($single, UPLOAD_PRODUCTS_DIR, 'uploads/products');
        if ($gRes['ok'] && $gRes['path']) {
            $insImg->execute([$id, $gRes['path'], $name, $i]);
        }
    }
}

set_flash('success', $msg);
redirect('../admin/products.php');