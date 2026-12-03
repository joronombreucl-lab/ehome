<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$categories = get_active_categories();

$featuredStmt = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'active' AND c.status = 'active' AND p.is_featured = 1
     ORDER BY p.created_at DESC LIMIT 8"
);
$featuredProducts = $featuredStmt->fetchAll();

$latestStmt = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'active' AND c.status = 'active'
     ORDER BY p.created_at DESC LIMIT 8"
);
$latestProducts = $latestStmt->fetchAll();

$offersStmt = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'active' AND c.status = 'active'
       AND p.price IS NOT NULL AND p.discount_price IS NOT NULL
       AND p.discount_price > 0 AND p.discount_price < p.price
     ORDER BY ((p.price - p.discount_price) / p.price) DESC LIMIT 4"
);
$offerProducts = $offersStmt->fetchAll();

$popularCategories = array_filter($categories, static fn($c) => (int)$c['is_popular'] === 1);

$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Banner -->
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="eyebrow-badge"><?= e(setting('hero_badge', 'EHome Improvement Center Inc.')) ?></span>
            <h1><?= e(setting('hero_title')) ?></h1>
            <p class="hero-subtitle"><?= e(setting('hero_subtitle')) ?></p>
            <div class="hero-actions">
                <a href="<?= e(setting('hero_cta_primary_link', 'products.php')) ?>" class="btn btn-primary btn-lg">
                    <?= e(setting('hero_cta_primary_text', 'Browse Catalog')) ?>
                </a>
                <a href="<?= e(setting('hero_cta_secondary_link', 'contact.php')) ?>" class="btn btn-outline-light btn-lg">
                    <?= e(setting('hero_cta_secondary_text', 'Contact Store')) ?>
                </a>
            </div>
            <div class="hero-highlights">
                <div><strong><?= count($categories) ?>+</strong><span>Core Departments</span></div>
                <div><strong>Direct Inquiry</strong><span>Store &amp; Project Support</span></div>
                <div><strong>Curated Catalog</strong><span>Home &amp; Hardware</span></div>
            </div>
        </div>
        <div class="hero-visual">
            <?php if (setting('hero_image') !== ''): ?>
                <img src="<?= e(image_url(setting('hero_image'))) ?>" alt="<?= e(setting('site_name')) ?>" class="hero-custom-img">
            <?php else: ?>
                <div class="hero-showcase-card">
                    <div class="hero-showcase-top">
                        <span>Explore Departments</span>
                        <strong>EHome Catalog</strong>
                    </div>
                    <div class="hero-dept-pills">
                        <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                            <a href="category.php?slug=<?= urlencode($cat['slug']) ?>">
                                <span><?= e($cat['name']) ?></span>
                                <small><?= (int)$cat['product_count'] ?> items &rarr;</small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 2. Browse by Categories -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-kicker">Product Departments</span>
                <h2>Browse by Categories</h2>
            </div>
            <a href="products.php" class="section-link">Explore All Products &rarr;</a>
        </div>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="category.php?slug=<?= urlencode($cat['slug']) ?>" class="category-card">
                    <div class="category-card-thumb">
                        <img src="<?= e(image_url($cat['image'] ?? null)) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                    </div>
                    <div class="category-card-body">
                        <h3><?= e($cat['name']) ?></h3>
                        <p><?= e(mb_strimwidth((string)$cat['description'], 0, 95, '...')) ?></p>
                        <span class="category-count"><?= (int)$cat['product_count'] ?> Products &rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Featured Products -->
<?php if (!empty($featuredProducts)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-kicker">Curated Selection</span>
                <h2>Featured Products</h2>
            </div>
            <a href="products.php?sort=featured" class="section-link">View All Featured &rarr;</a>
        </div>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <?php require __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 4. Special Offers / Discounted Products -->
<?php if (!empty($offerProducts)): ?>
<section class="section">
    <div class="container">
        <div class="promo-banner">
            <div>
                <span class="eyebrow-badge">Promotional Highlights</span>
                <h2>Special Offers &amp; Featured Savings</h2>
                <p>Explore current discounted catalog items. Contact our store team to confirm branch availability and volume pricing.</p>
            </div>
            <a href="products.php?offers=1" class="btn btn-primary">See All Offers</a>
        </div>
        <div class="product-grid">
            <?php foreach ($offerProducts as $product): ?>
                <?php require __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Latest Products -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-kicker">New Additions</span>
                <h2>Latest Products</h2>
            </div>
            <a href="products.php?sort=latest" class="section-link">Browse Full Catalog &rarr;</a>
        </div>
        <div class="product-grid">
            <?php foreach ($latestProducts as $product): ?>
                <?php require __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Popular Product Categories Strip -->
<?php if (!empty($popularCategories)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-kicker">Most Explored</span>
                <h2>Popular Product Categories</h2>
            </div>
        </div>
        <div class="popular-cat-strip">
            <?php foreach ($popularCategories as $cat): ?>
                <a href="category.php?slug=<?= urlencode($cat['slug']) ?>" class="popular-cat-pill">
                    <strong><?= e($cat['name']) ?></strong>
                    <span><?= (int)$cat['product_count'] ?> items</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 7. About EHome & Why Choose EHome -->
<section class="section section-alt">
    <div class="container about-split">
        <div>
            <span class="section-kicker">About EHome</span>
            <h2><?= e(setting('about_headline')) ?></h2>
            <p class="lead-text"><?= e(setting('about_intro')) ?></p>
            <p><?= e(setting('about_body')) ?></p>
            <a href="about.php" class="btn btn-primary">Learn More About Us</a>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <span class="why-num">01</span>
                <h3>Comprehensive Selection</h3>
                <p>Electrical, plumbing, builders hardware, home interiors, and tiles &amp; stones organized for easy browsing.</p>
            </div>
            <div class="why-card">
                <span class="why-num">02</span>
                <h3>Clear Specifications</h3>
                <p>Structured product details and photography help homeowners and contractors compare materials faster.</p>
            </div>
            <div class="why-card">
                <span class="why-num">03</span>
                <h3>Direct Store Assistance</h3>
                <p>Submit product inquiries directly to our team for verified stock status and project quotations.</p>
            </div>
            <div class="why-card">
                <span class="why-num">04</span>
                <h3>Modern Experience</h3>
                <p>Fast, responsive catalog browsing across desktop, tablet, and mobile devices.</p>
            </div>
        </div>
    </div>
</section>

<!-- 8. Contact CTA Strip -->
<section class="section">
    <div class="container">
        <div class="contact-cta-box">
            <div>
                <span class="section-kicker">Need Product Assistance?</span>
                <h2>Visit Our Store or Send an Inquiry</h2>
                <p><?= e(setting('contact_address')) ?> &bull; <?= e(setting('contact_phone')) ?></p>
            </div>
            <a href="contact.php" class="btn btn-primary btn-lg">Contact EHome</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>