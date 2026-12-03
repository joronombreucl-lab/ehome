<?php
/** @var array $product */
$hasDisc = has_discount($product);
$discPct = discount_percentage($product);
$avail   = availability_meta((string)($product['availability'] ?? 'inquire'));
?>
<article class="product-card">
    <a href="product-details.php?slug=<?= urlencode($product['slug']) ?>" class="product-card-media">
        <img
            src="<?= e(image_url($product['main_image'] ?? null)) ?>"
            alt="<?= e($product['name']) ?>"
            loading="lazy"
            width="400"
            height="300"
        >
        <div class="product-badges">
            <?php if ($hasDisc): ?>
                <span class="badge badge-discount">-<?= $discPct ?>% OFF</span>
            <?php endif; ?>
            <?php if (!empty($product['is_sample'])): ?>
                <span class="badge badge-sample">Sample</span>
            <?php endif; ?>
        </div>
    </a>
    <div class="product-card-body">
        <div class="product-card-meta">
            <?php if (!empty($product['category_name'])): ?>
                <a href="category.php?slug=<?= urlencode((string)$product['category_slug']) ?>" class="product-category-tag">
                    <?= e($product['category_name']) ?>
                </a>
            <?php endif; ?>
            <span class="availability-pill <?= e($avail['class']) ?>"><?= e($avail['label']) ?></span>
        </div>

        <h3 class="product-card-title">
            <a href="product-details.php?slug=<?= urlencode($product['slug']) ?>"><?= e($product['name']) ?></a>
        </h3>

        <?php if (!empty($product['short_description'])): ?>
            <p class="product-card-desc"><?= e($product['short_description']) ?></p>
        <?php endif; ?>

        <div class="product-card-footer">
            <div class="product-price-wrap">
                <?php if ($hasDisc): ?>
                    <span class="price-current"><?= e(format_price((string)$product['discount_price'])) ?></span>
                    <span class="price-original"><?= e(format_price((string)$product['price'])) ?></span>
                <?php else: ?>
                    <span class="price-current <?= empty($product['price']) ? 'price-inquiry' : '' ?>">
                        <?= e(format_price($product['price'] !== null ? (string)$product['price'] : null)) ?>
                    </span>
                <?php endif; ?>
            </div>
            <a href="product-details.php?slug=<?= urlencode($product['slug']) ?>" class="card-details-link">
                View Details &rarr;
            </a>
        </div>
    </div>
</article>