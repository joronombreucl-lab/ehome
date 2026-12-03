<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-layout.php';

$categories = db()->query('SELECT * FROM categories ORDER BY display_order ASC, name ASC')->fetchAll();
$editId     = (int)($_GET['edit'] ?? 0);
$showForm   = $editId > 0 || (($_GET['action'] ?? '') === 'new');
$editing    = null;
$gallery    = [];

if ($editId > 0) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editing = $stmt->fetch() ?: null;
    if ($editing) {
        $g = db()->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC');
        $g->execute([$editId]);
        $gallery = $g->fetchAll();
    }
}

$products = db()->query(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC'
)->fetchAll();

render_admin_header('Product Management', 'products');
?>
<?php if ($showForm): ?>
<section class="admin-panel">
    <div class="panel-header">
        <h2><?= $editing ? 'Edit Product' : 'Add New Product' ?></h2>
        <a href="products.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
    </div>
    <form action="../actions/product.php" method="post" enctype="multipart/form-data" class="styled-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>

        <div class="form-row-2">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required value="<?= e($editing['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (int)($editing['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-3">
            <div class="form-group">
                <label>SKU / Code</label>
                <input type="text" name="sku" value="<?= e($editing['sku'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Regular Price (Leave blank for "Price Upon Inquiry")</label>
                <input type="number" step="0.01" min="0" name="price" value="<?= e((string)($editing['price'] ?? '')) ?>">
            </div>
            <div class="form-group">
                <label>Discounted Price (Optional)</label>
                <input type="number" step="0.01" min="0" name="discount_price" value="<?= e((string)($editing['discount_price'] ?? '')) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Short Description</label>
            <input type="text" name="short_description" maxlength="320" value="<?= e($editing['short_description'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Full Description</label>
            <textarea name="description" rows="4"><?= e($editing['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Specifications (One per line, e.g. <code>Dimensions: 60x60 cm</code>)</label>
            <textarea name="specifications" rows="4"><?= e($editing['specifications'] ?? '') ?></textarea>
        </div>

        <div class="form-row-3">
            <div class="form-group">
                <label>Availability</label>
                <select name="availability">
                    <?php foreach (['in_stock' => 'Available In Store', 'limited_stock' => 'Limited Stock', 'out_of_stock' => 'Out of Stock', 'inquire' => 'Check Availability'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($editing['availability'] ?? 'inquire') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Visibility Status</label>
                <select name="status">
                    <option value="active" <?= ($editing['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Published)</option>
                    <option value="draft" <?= ($editing['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Hidden)</option>
                </select>
            </div>
            <div class="form-group checkbox-stack">
                <label><input type="checkbox" name="is_featured" value="1" <?= !empty($editing['is_featured']) ? 'checked' : '' ?>> Mark as Featured</label>
                <label><input type="checkbox" name="is_sample" value="1" <?= !empty($editing['is_sample']) ? 'checked' : '' ?>> Sample Listing Badge</label>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Main Product Image (JPG/PNG/WEBP, max 4MB)</label>
                <input type="file" name="main_image" accept=".jpg,.jpeg,.png,.webp">
                <?php if (!empty($editing['main_image'])): ?>
                    <img src="../<?= e($editing['main_image']) ?>" alt="" class="img-preview-sm">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Additional Gallery Images (Multiple allowed)</label>
                <input type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editing ? 'Save Changes' : 'Create Product' ?></button>
    </form>

    <?php if (!empty($gallery)): ?>
        <hr>
        <h3>Current Gallery Images</h3>
        <div class="gallery-admin-strip">
            <?php foreach ($gallery as $gImg): ?>
                <div class="gallery-admin-item">
                    <img src="../<?= e($gImg['image_path']) ?>" alt="">
                    <form action="../actions/product.php" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete_gallery_image">
                        <input type="hidden" name="image_id" value="<?= (int)$gImg['id'] ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$editing['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-xs">Remove</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php else: ?>
<section class="admin-panel">
    <div class="panel-header">
        <h2>All Products (<?= count($products) ?>)</h2>
        <a href="products.php?action=new" class="btn btn-primary">+ Add Product</a>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><img src="<?= e(image_url($p['main_image'], '../')) ?>" alt="" class="table-thumb"></td>
                        <td><strong><?= e($p['name']) ?></strong><br><small><?= e($p['sku'] ?: 'No SKU') ?></small></td>
                        <td><?= e($p['category_name']) ?></td>
                        <td>
                            <?= e(format_price($p['discount_price'] ?: $p['price'])) ?>
                            <?php if (has_discount($p)): ?><br><small class="text-orange">Discounted</small><?php endif; ?>
                        </td>
                        <td><?= !empty($p['is_featured']) ? 'Yes' : 'No' ?></td>
                        <td><span class="pill pill-<?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                        <td class="actions-cell">
                            <a href="products.php?edit=<?= (int)$p['id'] ?>" class="btn btn-outline btn-xs">Edit</a>
                            <form action="../actions/product.php" method="post" class="inline-form" onsubmit="return confirm('Delete this product permanently?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>
<?php render_admin_footer(); ?>