<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$q          = trim((string)($_GET['q'] ?? ''));
$catSlug    = trim((string)($_GET['category'] ?? ''));
$categories = get_active_categories();
$products   = [];

if ($q !== '' || $catSlug !== '') {
    $where  = ["p.status = 'active'", "c.status = 'active'"];
    $params = [];
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = '(p.name LIKE ? OR p.short_description LIKE ? OR p.description LIKE ? OR p.specifications LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)';
        array_push($params, $like, $like, $like, $like, $like, $like);
    }
    if ($catSlug !== '') {
        $where[]  = 'c.slug = ?';
        $params[] = $catSlug;
    }
    $stmt = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE " . implode(' AND ', $where) . "
         ORDER BY p.is_featured DESC, p.created_at DESC
         LIMIT 48"
    );
    $stmt->execute($params);
    $products = $stmt->fetchAll();
}

$pageTitle = $q !== '' ? 'Search: ' . $q : 'Search Products';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Search</span></nav>
        <h1>Search Catalog</h1>
        <form action="search.php" method="get" class="inline-search-bar">
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search by product name, keyword, or category..." required>
            <select name="category" aria-label="Filter by category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['slug']) ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($q === '' && $catSlug === ''): ?>
            <div class="empty-state">
                <h3>Start Your Product Search</h3>
                <p>Enter a keyword such as <em>LED</em>, <em>faucet</em>, <em>tile</em>, or <em>lockset</em> to explore available items.</p>
            </div>
        <?php elseif (empty($products)): ?>
            <div class="empty-state">
                <h3>No Results Found for &ldquo;<?= e($q) ?>&rdquo;</h3>
                <p>Check your spelling, try simpler keywords, or browse by category below.</p>
                <a href="products.php" class="btn btn-primary">Browse Full Catalog</a>
            </div>
        <?php else: ?>
            <p class="results-count" style="margin-bottom:1.5rem;">
                Found <strong><?= count($products) ?></strong> matching product(s)<?= $q !== '' ? ' for &ldquo;' . e($q) . '&rdquo;' : '' ?>.
            </p>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>