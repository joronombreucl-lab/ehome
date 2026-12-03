<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-layout.php';

$statusFilter = trim((string)($_GET['status'] ?? ''));
$sql = 'SELECT * FROM inquiries';
$params = [];
if (in_array($statusFilter, ['new', 'read', 'replied', 'archived'], true)) {
    $sql .= ' WHERE status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();

render_admin_header('Customer Inquiries', 'inquiries');
?>
<section class="admin-panel">
    <div class="panel-header">
        <h2>Inquiries (<?= count($inquiries) ?>)</h2>
        <div class="filter-pills">
            <a href="inquiries.php" class="<?= $statusFilter === '' ? 'active' : '' ?>">All</a>
            <a href="inquiries.php?status=new" class="<?= $statusFilter === 'new' ? 'active' : '' ?>">New</a>
            <a href="inquiries.php?status=read" class="<?= $statusFilter === 'read' ? 'active' : '' ?>">Read</a>
            <a href="inquiries.php?status=replied" class="<?= $statusFilter === 'replied' ? 'active' : '' ?>">Replied</a>
            <a href="inquiries.php?status=archived" class="<?= $statusFilter === 'archived' ? 'active' : '' ?>">Archived</a>
        </div>
    </div>

    <?php if (empty($inquiries)): ?>
        <p>No inquiries found for this filter.</p>
    <?php else: ?>
        <div class="inquiry-cards">
            <?php foreach ($inquiries as $inq): ?>
                <article class="inquiry-card">
                    <div class="inquiry-card-top">
                        <div>
                            <h3><?= e($inq['subject']) ?></h3>
                            <p class="inquiry-meta">
                                <strong><?= e($inq['full_name']) ?></strong> &bull;
                                <a href="mailto:<?= e($inq['email']) ?>"><?= e($inq['email']) ?></a>
                                <?php if (!empty($inq['phone'])): ?> &bull; <?= e($inq['phone']) ?><?php endif; ?>
                                &bull; <small><?= e($inq['created_at']) ?></small>
                            </p>
                            <?php if (!empty($inq['product_reference'])): ?>
                                <p class="inquiry-product-ref">Product Reference: <strong><?= e($inq['product_reference']) ?></strong></p>
                            <?php endif; ?>
                        </div>
                        <span class="pill pill-<?= e($inq['status']) ?>"><?= e(ucfirst($inq['status'])) ?></span>
                    </div>
                    <p class="inquiry-message"><?= nl2br(e($inq['message'])) ?></p>
                    <div class="inquiry-actions">
                        <form action="../actions/inquiry.php" method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="status">
                            <input type="hidden" name="id" value="<?= (int)$inq['id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach (['new', 'read', 'replied', 'archived'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $inq['status'] === $st ? 'selected' : '' ?>>Mark as <?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <form action="../actions/inquiry.php" method="post" class="inline-form" onsubmit="return confirm('Delete this inquiry?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$inq['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php render_admin_footer(); ?>