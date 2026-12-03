<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.slug = ? AND p.status = 'active' LIMIT 1"
);
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product Not Found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state"><h2>Product Not Found</h2><p>This product may have been removed or updated.</p><a href="products.php" class="btn btn-primary">Return to Catalog</a></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

db()->prepare('UPDATE products SET views_count = views_count + 1 WHERE id = ?')->execute([$product['id']]);

$galleryStmt = db()->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
$galleryStmt->execute([$product['id']]);
$gallery = $galleryStmt->fetchAll();

$relatedStmt = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
     ORDER BY p.is_featured DESC, p.created_at DESC LIMIT 4"
);
$relatedStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();

$hasDisc = has_discount($product);
$discPct = discount_percentage($product);
$avail   = availability_meta((string)$product['availability']);
$specs   = parse_specifications($product['specifications'] ?? '');

$pageTitle = $product['name'];
$metaDescription = $product['short_description'] ?: $product['name'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner page-banner-compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a> <span>/</span>
            <a href="products.php">Catalog</a> <span>/</span>
            <a href="category.php?slug=<?= urlencode($product['category_slug']) ?>"><?= e($product['category_name']) ?></a>
            <span>/</span> <span><?= e($product['name']) ?></span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Product Gallery -->
            <div class="detail-gallery">
                <div class="detail-main-image">
                    <img id="mainProductImg" src="<?= e(image_url($product['main_image'])) ?>" alt="<?= e($product['name']) ?>">
                    <?php if ($hasDisc): ?>
                        <span class="badge badge-discount detail-discount-badge">-<?= $discPct ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($gallery)): ?>
                    <div class="detail-thumbs" id="detailThumbs">
                        <button type="button" class="thumb-btn active" data-src="<?= e(image_url($product['main_image'])) ?>">
                            <img src="<?= e(image_url($product['main_image'])) ?>" alt="Primary view">
                        </button>
                        <?php foreach ($gallery as $img): ?>
                            <button type="button" class="thumb-btn" data-src="<?= e(image_url($img['image_path'])) ?>">
                                <img src="<?= e(image_url($img['image_path'])) ?>" alt="<?= e($img['alt_text'] ?: $product['name']) ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Information -->
            <div class="detail-info">
                <div class="detail-meta-row">
                    <a href="category.php?slug=<?= urlencode($product['category_slug']) ?>" class="product-category-tag">
                        <?= e($product['category_name']) ?>
                    </a>
                    <span class="availability-pill <?= e($avail['class']) ?>"><?= e($avail['label']) ?></span>
                    <?php if (!empty($product['is_sample'])): ?>
                        <span class="badge badge-sample">Sample Catalog Item</span>
                    <?php endif; ?>
                </div>

                <h1><?= e($product['name']) ?></h1>

                <?php if (!empty($product['sku'])): ?>
                    <p class="detail-sku">Reference Code: <strong><?= e($product['sku']) ?></strong></p>
                <?php endif; ?>

                <div class="detail-price-box">
                    <?php if ($hasDisc): ?>
                        <span class="detail-price-current"><?= e(format_price((string)$product['discount_price'])) ?></span>
                        <span class="detail-price-original"><?= e(format_price((string)$product['price'])) ?></span>
                        <span class="detail-save-tag">Save <?= $discPct ?>%</span>
                    <?php else: ?>
                        <span class="detail-price-current">
                            <?= e(format_price($product['price'] !== null ? (string)$product['price'] : null)) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['short_description'])): ?>
                    <p class="detail-lead"><?= e($product['short_description']) ?></p>
                <?php endif; ?>

                <?php if (!empty($product['description'])): ?>
                    <div class="detail-description">
                        <h3>Product Overview</h3>
                        <p><?= nl2br(e($product['description'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($specs)): ?>
                    <div class="detail-specs">
                        <h3>Specifications</h3>
                        <table class="specs-table">
                            <tbody>
                                <?php foreach ($specs as $spec): ?>
                                    <tr>
                                        <th><?= e($spec['label']) ?></th>
                                        <td><?= e($spec['value']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="detail-inquiry-panel">
                    <p><strong>Interested in this product?</strong> Visit our showroom or send an inquiry for current branch stock and quotation assistance.</p>
                    <div class="detail-actions">
                        <a href="contact.php?product=<?= urlencode($product['name']) ?>" class="btn btn-primary btn-lg">
                            Inquire About This Product
                        </a>
                        <a href="category.php?slug=<?= urlencode($product['category_slug']) ?>" class="btn btn-outline">
                            More in <?= e($product['category_name']) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($relatedProducts)): ?>
            <div class="related-section">
                <div class="section-header">
                    <div>
                        <span class="section-kicker">Explore More</span>
                        <h2>Related Products</h2>
                    </div>
                </div>
                <div class="product-grid">
                    <?php foreach ($relatedProducts as $product): ?>
                        <?php require __DIR__ . '/includes/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>