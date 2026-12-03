<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = db()->prepare("SELECT * FROM categories WHERE slug = ? AND status = 'active' LIMIT 1");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    redirect('products.php');
}

$sort    = trim((string)($_GET['sort'] ?? 'latest'));
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

$orderBy = match ($sort) {
    'name_asc'   => 'p.name ASC',
    'name_desc'  => 'p.name DESC',
    'price_asc'  => 'COALESCE(p.discount_price, p.price, 999999999) ASC',
    'price_desc' => 'COALESCE(p.discount_price, p.price, 0) DESC',
    default      => 'p.is_featured DESC, p.created_at DESC',
};

$cntStmt = db()->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND status = 'active'");
$cntStmt->execute([$category['id']]);
$totalRows  = (int)$cntStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$prodStmt = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.category_id = ? AND p.status = 'active'
     ORDER BY {$orderBy}
     LIMIT {$perPage} OFFSET {$offset}"
);
$prodStmt->execute([$category['id']]);
$products = $prodStmt->fetchAll();

$allCategories = get_active_categories();
$pageTitle = $category['name'];
$metaDescription = $category['description'] ?: $category['name'] . ' products at EHome Improvement Center';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a> <span>/</span>
            <a href="products.php">Catalog</a> <span>/</span>
            <span><?= e($category['name']) ?></span>
        </nav>
        <h1><?= e($category['name']) ?></h1>
        <?php if (!empty($category['description'])): ?>
            <p><?= e($category['description']) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="category-tabs">
            <a href="products.php">All Products</a>
            <?php foreach ($allCategories as $c): ?>
                <a href="category.php?slug=<?= urlencode($c['slug']) ?>" class="<?= (int)$c['id'] === (int)$category['id'] ? 'active' : '' ?>">
                    <?= e($c['name']) ?> (<?= (int)$c['product_count'] ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <div class="catalog-toolbar">
            <p class="results-count"><strong><?= $totalRows ?></strong> products in <?= e($category['name']) ?></p>
            <form method="get" class="sort-form">
                <input type="hidden" name="slug" value="<?= e($category['slug']) ?>">
                <label for="catSort">Sort:</label>
                <select id="catSort" name="sort" onchange="this.form.submit()">
                    <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Featured &amp; Latest</option>
                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A–Z)</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <h3>No Products Listed Yet</h3>
                <p>Products for <?= e($category['name']) ?> can be added anytime from the Admin Dashboard.</p>
                <a href="products.php" class="btn btn-primary">Browse Other Categories</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>