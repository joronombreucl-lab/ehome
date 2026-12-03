<?php
declare(strict_types=1);
$footerCategories = get_active_categories();
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-brand">
            <a href="index.php" class="footer-logo-text">
                <span class="logo-mark-box">E</span>
                <div>
                    <strong><span>E</span>Home</strong>
                    <small>IMPROVEMENT CENTER</small>
                </div>
            </a>
            <p class="footer-desc"><?= e(setting('footer_about')) ?></p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Product Catalog</a></li>
                <li><a href="products.php?offers=1">Special Offers</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Categories</h4>
            <ul>
                <?php foreach ($footerCategories as $cat): ?>
                    <li><a href="category.php?slug=<?= urlencode($cat['slug']) ?>"><?= e($cat['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Store Information</h4>
            <ul class="footer-contact-list">
                <li><strong>Address:</strong> <?= e(setting('contact_address')) ?></li>
                <li><strong>Phone:</strong> <?= e(setting('contact_phone')) ?></li>
                <li><strong>Email:</strong> <?= e(setting('contact_email')) ?></li>
                <li><strong>Hours:</strong> <?= e(setting('contact_hours')) ?></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved. Product Showcase Catalog.</p>
            <a href="admin/index.php" class="footer-admin-link">Admin Portal</a>
        </div>
    </div>
</footer>

<button type="button" id="backToTop" class="back-to-top" aria-label="Back to top" hidden>&uarr;</button>
<script src="assets/js/main.js" defer></script>
</body>
</html>