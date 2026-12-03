<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_admin();

function render_admin_header(string $title, string $activeNav): void
{
    $admin = current_admin();
    $flash = get_flash();
    $newInquiries = (int)db()->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — EHome Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
        <span class="logo-mark-box">E</span>
        <div>
            <strong>EHome Admin</strong>
            <small>Catalog CMS</small>
        </div>
    </div>
    <nav class="admin-nav">
        <a href="dashboard.php" class="<?= $activeNav === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="products.php" class="<?= $activeNav === 'products' ? 'active' : '' ?>">Products</a>
        <a href="categories.php" class="<?= $activeNav === 'categories' ? 'active' : '' ?>">Categories</a>
        <a href="inquiries.php" class="<?= $activeNav === 'inquiries' ? 'active' : '' ?>">
            Inquiries
            <?php if ($newInquiries > 0): ?><span class="nav-pill"><?= $newInquiries ?></span><?php endif; ?>
        </a>
        <a href="settings.php" class="<?= $activeNav === 'settings' ? 'active' : '' ?>">Site Settings</a>
    </nav>
    <div class="admin-sidebar-footer">
        <a href="../index.php" target="_blank" rel="noopener">View Live Website &nearr;</a>
        <a href="logout.php" class="logout-link">Sign Out</a>
    </div>
</aside>

<div class="admin-main">
    <header class="admin-topbar">
        <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Toggle Menu">&#9776;</button>
        <h1><?= e($title) ?></h1>
        <div class="admin-user">Signed in as <strong><?= e($admin['full_name'] ?? 'Admin') ?></strong></div>
    </header>
    <div class="admin-content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
<?php
}

function render_admin_footer(): void
{
    echo '</div></div><script src="../assets/js/admin.js" defer></script></body></html>';
}