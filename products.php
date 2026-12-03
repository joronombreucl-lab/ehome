<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$categories  = get_active_categories();
$catSlug     = trim((string)($_GET['category'] ?? ''));
$q           = trim((string)($_GET['q'] ?? ''));
$offersOnly  = ($_GET['offers'] ?? '') === '1';
$availability = trim((string)($_GET['availability'] ?? ''));
$sort        = trim((string)($_GET['sort'] ?? 'latest'));
$page        = max(1, (int)($_GET['page'] ?? 1));
$perPage     = 12;

$where  = ["p.status = 'active'", "c.status = 'active'"];
$params = [];

if ($catSlug !== '') {
    $where[]  = 'c.slug = ?';
    $params[] = $catSlug;
}
if ($q !== '') {
    $where[] = '(p.name LIKE ? OR p.short_description LIKE ? OR p.description LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)';
    $like    = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like);
}
if ($offersOnly) {
    $where[] = '(p.price IS NOT NULL AND p.discount_price IS NOT NULL AND p.discount_price > 0 AND p.discount_price < p.price)';
}
if (in_array($availability, ['in_stock', 'limited_stock', 'out_of_stock', 'inquire'], true)) {
    $where[]  = 'p.availability = ?';
    $params[] = $availability;
}

$orderBy = match ($sort) {
    'featured'   => 'p.is_featured DESC, p.created_at DESC',
    'name_asc'   => 'p.name ASC',
    'name_desc'  => 'p.name DESC',
    'price_asc'  => 'COALESCE(p.discount_price, p.price, 999999999) ASC',
    'price_desc' => 'COALESCE(p.discount_price, p.price, 0) DESC',
    default      => 'p.created_at DESC',
};

$whereSql = implode(' AND ', $where);

$countStmt = db()->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE {$whereSql}");
$countStmt->execute($params);
$totalRows  = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$dataSql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE {$whereSql}
            ORDER BY {$orderBy}
            LIMIT {$perPage} OFFSET {$offset}";
$dataStmt = db()->prepare($dataSql);
$dataStmt->execute($params);
$products = $dataStmt->fetchAll();

$pageTitle = 'Product Catalog';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a> <span>/</span> <span>Product Catalog</span>
        </nav>
        <h1>Product Catalog</h1>
        <p>Browse our available home improvement supplies, hardware, and architectural finishes.</p>
    </div>
</section>

<section class="section">
    <div class="container catalog-layout">
        <aside class="catalog-sidebar">
            <form method="get" action="products.php" class="filter-panel">
                <h3>Filter Products</h3>

                <div class="form-group">
                    <label for="cat-q">Keyword</label>
                    <input type="search" id="cat-q" name="q" value="<?= e($q) ?>" placeholder="Search name, SKU...">
                </div>

                <div class="form-group">
                    <label for="cat-select">Category</label>
                    <select id="cat-select" name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat['slug']) ?>" <?= $catSlug === $cat['slug'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?> (<?= (int)$cat['product_count'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="avail-select">Availability</label>
                    <select id="avail-select" name="availability">
                        <option value="">Any Availability</option>
                        <option value="in_stock" <?= $availability === 'in_stock' ? 'selected' : '' ?>>Available In Store</option>
                        <option value="limited_stock" <?= $availability === 'limited_stock' ? 'selected' : '' ?>>Limited Stock</option>
                        <option value="inquire" <?= $availability === 'inquire' ? 'selected' : '' ?>>Check Availability</option>
                    </select>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="offers" value="1" <?= $offersOnly ? 'checked' : '' ?>>
                    <span>Special Offers Only</span>
                </label>

                <input type="hidden" name="sort" value="<?= e($sort) ?>">

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
                    <a href="products.php" class="btn btn-ghost btn-block">Reset</a>
                </div>
            </form>
        </aside>

        <div class="catalog-main">
            <div class="catalog-toolbar">
                <p class="results-count">Showing <strong><?= count($products) ?></strong> of <strong><?= $totalRows ?></strong> products</p>
                <form method="get" action="products.php" class="sort-form">
                    <?php if ($catSlug !== ''): ?><input type="hidden" name="category" value="<?= e($catSlug) ?>"><?php endif; ?>
                    <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                    <?php if ($offersOnly): ?><input type="hidden" name="offers" value="1"><?php endif; ?>
                    <?php if ($availability !== ''): ?><input type="hidden" name="availability" value="<?= e($availability) ?>"><?php endif; ?>
                    <label for="sortSelect">Sort by:</label>
                    <select id="sortSelect" name="sort" onchange="this.form.submit()">
                        <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest Added</option>
                        <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Featured</option>
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A–Z)</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z–A)</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <h3>No Matching Products Found</h3>
                    <p>Try clearing some filters or searching with broader keywords.</p>
                    <a href="products.php" class="btn btn-primary">View All Products</a>
                </div>
            <?php else: ?>
                <div class="product-grid product-grid-3">
                    <?php foreach ($products as $product): ?>
                        <?php require __DIR__ . '/includes/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" aria-label="Pagination">
                        <?php
                        $qsBase = $_GET;
                        for ($p = 1; $p <= $totalPages; $p++):
                            $qsBase['page'] = $p;
                            $url = 'products.php?' . http_build_query($qsBase);
                        ?>
                            <a href="<?= e($url) ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>