<?php
declare(strict_types=1);
$navCategories = get_active_categories();
$currentPage   = basename($_SERVER['PHP_SELF']);
$searchValue   = trim((string)($_GET['q'] ?? ''));
?>
<?php if (setting('announcement_enabled', '1') === '1' && setting('announcement_text') !== ''): ?>
<div class="announcement-bar">
    <div class="container announcement-inner">
        <span class="announcement-dot" aria-hidden="true"></span>
        <p><?= e(setting('announcement_text')) ?></p>
    </div>
</div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="index.php" class="brand-logo" aria-label="<?= e(setting('site_name')) ?>">
            <img src="assets/images/logo.svg" alt="<?= e(setting('site_name')) ?>" width="205" height="43">
        </a>

        <form action="search.php" method="get" class="header-search" role="search" autocomplete="off">
            <input
                type="search"
                name="q"
                id="globalSearchInput"
                value="<?= e($searchValue) ?>"
                placeholder="Search electrical, plumbing, tiles, hardware..."
                aria-label="Search products"
            >
            <button type="submit" class="search-submit-btn" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </button>
            <div class="search-suggestions" id="searchSuggestions" hidden></div>
        </form>

        <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <div class="nav-dropdown">
                <a href="products.php" class="<?= in_array($currentPage, ['products.php', 'category.php'], true) ? 'active' : '' ?>">
                    Products
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                </a>
                <div class="dropdown-menu">
                    <a href="products.php" class="dropdown-all">View Full Catalog</a>
                    <?php foreach ($navCategories as $cat): ?>
                        <a href="category.php?slug=<?= urlencode($cat['slug']) ?>">
                            <span><?= e($cat['name']) ?></span>
                            <small><?= (int)$cat['product_count'] ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About Us</a>
            <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>
            <a href="contact.php" class="btn btn-primary btn-sm nav-cta">Inquire Now</a>
        </nav>

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>