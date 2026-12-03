<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$prefillProduct = trim((string)($_GET['product'] ?? ''));
$flash          = get_flash();
$pageTitle      = 'Contact Us';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Contact Us</span></nav>
        <h1>Contact Us</h1>
        <p>Have a question about product availability, specifications, or store visits? Reach out to our team.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info-card">
            <span class="section-kicker">Store Details</span>
            <h2>Get in Touch</h2>
            <div class="contact-item">
                <strong>Business Address</strong>
                <p><?= nl2br(e(setting('contact_address'))) ?></p>
            </div>
            <div class="contact-item">
                <strong>Contact Numbers</strong>
                <p><?= nl2br(e(setting('contact_phone'))) ?></p>
            </div>
            <div class="contact-item">
                <strong>Email Address</strong>
                <p><?= e(setting('contact_email')) ?></p>
            </div>
            <div class="contact-item">
                <strong>Business Hours</strong>
                <p><?= nl2br(e(setting('contact_hours'))) ?></p>
            </div>

            <?php $mapUrl = trim(setting('contact_map_embed')); ?>
            <?php if ($mapUrl !== '' && str_starts_with($mapUrl, 'https://')): ?>
                <div class="map-wrap">
                    <iframe src="<?= e($mapUrl) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Store Location Map"></iframe>
                </div>
            <?php endif; ?>
        </div>

        <div class="contact-form-card">
            <h2>Send an Inquiry</h2>
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
            <div id="contactFormStatus" class="alert" hidden></div>

            <form action="actions/contact.php" method="post" id="contactForm" class="styled-form">
                <?= csrf_field() ?>
                <!-- Spam honeypot -->
                <input type="text" name="website_url" tabindex="-1" autocomplete="off" style="display:none;">

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required maxlength="140" placeholder="Juan Dela Cruz">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required maxlength="160" placeholder="you@example.com">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="phone">Phone / Mobile Number</label>
                        <input type="tel" id="phone" name="phone" maxlength="40" placeholder="09XX-XXX-XXXX">
                    </div>
                    <div class="form-group">
                        <label for="product_reference">Product of Interest (Optional)</label>
                        <input type="text" id="product_reference" name="product_reference" maxlength="200" value="<?= e($prefillProduct) ?>" placeholder="Product name or SKU">
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required maxlength="200"
                           value="<?= $prefillProduct !== '' ? e('Product Inquiry: ' . $prefillProduct) : '' ?>"
                           placeholder="Stock availability, quotation, store inquiry...">
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required maxlength="3000" placeholder="Tell us how we can assist you..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>