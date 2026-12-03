<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$categories = get_active_categories();
$pageTitle  = 'About Us';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>About Us</span></nav>
        <h1>About <?= e(setting('site_name')) ?></h1>
        <p><?= e(setting('site_tagline')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container about-page-grid">
        <div>
            <span class="section-kicker">Company Profile</span>
            <h2><?= e(setting('about_headline')) ?></h2>
            <p class="lead-text"><?= e(setting('about_intro')) ?></p>
            <p><?= nl2br(e(setting('about_body'))) ?></p>
        </div>
        <div class="about-highlight-card">
            <h3>Core Product Lines</h3>
            <ul class="check-list">
                <?php foreach ($categories as $c): ?>
                    <li>
                        <a href="category.php?slug=<?= urlencode($c['slug']) ?>">
                            <strong><?= e($c['name']) ?></strong> — <?= e($c['description']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container mission-grid">
        <div class="mission-card">
            <span class="section-kicker">Our Mission</span>
            <h3>Serving Homeowners &amp; Builders</h3>
            <p><?= nl2br(e(setting('about_mission'))) ?></p>
        </div>
        <div class="mission-card">
            <span class="section-kicker">Our Vision</span>
            <h3>Modern Home Improvement Excellence</h3>
            <p><?= nl2br(e(setting('about_vision'))) ?></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>