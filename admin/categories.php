<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-layout.php';

$editId  = (int)($_GET['edit'] ?? 0);
$editing = null;
if ($editId > 0) {
    $st = db()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $st->execute([$editId]);
    $editing = $st->fetch() ?: null;
}
$categories = db()->query(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS total_items FROM categories c ORDER BY c.display_order ASC, c.name ASC'
)->fetchAll();

render_admin_header('Category Management', 'categories');
?>
<div class="admin-grid-2">
    <section class="admin-panel">
        <h2><?= $editing ? 'Edit Category' : 'Add Category' ?></h2>
        <form action="../actions/category.php" method="post" enctype="multipart/form-data" class="styled-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
            <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>

            <div class="form-group">
                <label>Category Name *</label>
                <input type="text" name="name" required value="<?= e($editing['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?= e($editing['description'] ?? '') ?></textarea>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label>Display Order</label>
                    <input type="number" name="display_order" value="<?= (int)($editing['display_order'] ?? 0) ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?= ($editing['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($editing['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Category Image (Optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <label class="checkbox-row">
                <input type="checkbox" name="is_popular" value="1" <?= !isset($editing) || !empty($editing['is_popular']) ? 'checked' : '' ?>>
                <span>Show in Popular Categories</span>
            </label>
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Category' : 'Add Category' ?></button>
            <?php if ($editing): ?><a href="categories.php" class="btn btn-outline">Cancel</a><?php endif; ?>
        </form>
    </section>

    <section class="admin-panel">
        <h2>Categories (<?= count($categories) ?>)</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead><tr><th>Name</th><th>Products</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><strong><?= e($c['name']) ?></strong><br><small><?= e($c['slug']) ?></small></td>
                            <td><?= (int)$c['total_items'] ?></td>
                            <td><?= (int)$c['display_order'] ?></td>
                            <td class="actions-cell">
                                <a href="categories.php?edit=<?= (int)$c['id'] ?>" class="btn btn-outline btn-xs">Edit</a>
                                <form action="../actions/category.php" method="post" class="inline-form" onsubmit="return confirm('Delete this category?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php render_admin_footer(); ?>