<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-layout.php';

$totalProducts   = (int)db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int)db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$featuredCount   = (int)db()->query('SELECT COUNT(*) FROM products WHERE is_featured = 1')->fetchColumn();
$newInquiries    = (int)db()->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn();

$recentInquiries = db()->query('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
$recentProducts  = db()->query(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC LIMIT 6'
)->fetchAll();

render_admin_header('Dashboard Overview', 'dashboard');
?>
<div class="stats-grid">
    <div class="stat-card"><span>Total Products</span><strong><?= $totalProducts ?></strong></div>
    <div class="stat-card"><span>Categories</span><strong><?= $totalCategories ?></strong></div>
    <div class="stat-card"><span>Featured Products</span><strong><?= $featuredCount ?></strong></div>
    <div class="stat-card stat-highlight"><span>New Inquiries</span><strong><?= $newInquiries ?></strong></div>
</div>

<div class="admin-grid-2">
    <section class="admin-panel">
        <div class="panel-header">
            <h2>Recent Products</h2>
            <a href="products.php?action=new" class="btn btn-primary btn-sm">+ Add Product</a>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($recentProducts as $p): ?>
                        <tr>
                            <td><a href="products.php?edit=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></td>
                            <td><?= e($p['category_name']) ?></td>
                            <td><?= e(format_price($p['discount_price'] ?: $p['price'])) ?></td>
                            <td><span class="pill pill-<?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel">
        <div class="panel-header">
            <h2>Recent Customer Inquiries</h2>
            <a href="inquiries.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead><tr><th>Sender</th><th>Subject</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if (empty($recentInquiries)): ?>
                        <tr><td colspan="3">No inquiries received yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentInquiries as $inq): ?>
                            <tr>
                                <td><strong><?= e($inq['full_name']) ?></strong><br><small><?= e($inq['email']) ?></small></td>
                                <td><?= e($inq['subject']) ?></td>
                                <td><span class="pill pill-<?= e($inq['status']) ?>"><?= e(ucfirst($inq['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php render_admin_footer(); ?>