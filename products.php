<?php
$page_title = 'Products - TechZone';
require_once 'includes/header.php';

$search   = sanitize($_GET['search'] ?? '');
$cat_id   = (int)($_GET['category'] ?? 0);
$sort     = sanitize($_GET['sort'] ?? 'newest');
$page     = max(1, (int)($_GET['page'] ?? 1));
$per_page = 9;
$offset   = ($page - 1) * $per_page;

$where = "WHERE 1=1";
$params = [];
$types  = '';

if ($search) {
    $where  .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s;
    $types .= 'ss';
}
if ($cat_id) {
    $where  .= " AND p.category_id = ?";
    $params[] = $cat_id;
    $types .= 'i';
}

$order_map = ['newest' => 'p.product_id DESC', 'price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC', 'name' => 'p.name ASC'];
$order = $order_map[$sort] ?? 'p.product_id DESC';

// Count
$count_sql = "SELECT COUNT(*) as total FROM products p $where";
$count_stmt = $conn->prepare($count_sql);
if ($params) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $per_page);

// Products
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id $where ORDER BY $order LIMIT ? OFFSET ?";
$params[] = $per_page; $params[] = $offset;
$types .= 'ii';
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();

$categories = $conn->query("SELECT * FROM categories");
$cat_name = '';
if ($cat_id) {
    $cr = $conn->query("SELECT name FROM categories WHERE category_id = $cat_id");
    $cat_name = $cr->fetch_assoc()['name'] ?? '';
}
?>
<div class="page-hero">
    <div class="container">
        <h1><?= $search ? "Search: \"$search\"" : ($cat_name ?: 'All Products') ?></h1>
        <p><?= $total ?> product<?= $total !== 1 ? 's' : '' ?> found</p>
    </div>
</div>

<div class="container" style="padding:30px 20px;">
    <!-- Filter Bar -->
    <div class="filter-bar">
        <form method="GET" style="display:flex;gap:16px;flex-wrap:wrap;width:100%;align-items:flex-end;">
            <div class="filter-group">
                <label>Search</label>
                <input type="text" name="search" placeholder="Search products..." value="<?= $search ?>">
            </div>
            <div class="filter-group">
                <label>Category</label>
                <select name="category">
                    <option value="">All Categories</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['category_id'] ?>" <?= $cat_id == $cat['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Sort By</label>
                <select name="sort">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A-Z</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="products.php" class="btn btn-outline"><i class="fas fa-times"></i> Reset</a>
        </form>
    </div>

    <!-- Products -->
    <?php if ($products->num_rows === 0): ?>
    <div style="text-align:center;padding:60px 20px;">
        <i class="fas fa-box-open" style="font-size:4rem;color:#cbd5e1;"></i>
        <h3 style="margin-top:16px;color:#64748b;">No products found</h3>
        <a href="products.php" class="btn btn-primary" style="margin-top:16px;">View All Products</a>
    </div>
    <?php else: ?>
    <div class="product-grid">
        <?php while ($p = $products->fetch_assoc()): ?>
        <div class="product-card">
            <a href="product-detail.php?id=<?= $p['product_id'] ?>">
                <div class="product-img">
                    <?php if ($p['image'] && file_exists("uploads/{$p['image']}")): ?>
                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <?php else: ?>
                    <i class="fas fa-microchip no-img"></i>
                    <?php endif; ?>
                </div>
            </a>
            <div class="product-body">
                <div class="product-cat"><?= htmlspecialchars($p['category_name'] ?? '') ?></div>
                <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                <div class="stock-badge <?= $p['stock'] == 0 ? 'out' : ($p['stock'] <= 5 ? 'low' : '') ?>">
                    <?= $p['stock'] == 0 ? '<i class="fas fa-times-circle"></i> Out of Stock' : "<i class='fas fa-check-circle'></i> In Stock ({$p['stock']})" ?>
                </div>
            </div>
            <div class="product-footer">
                <a href="product-detail.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View</a>
                <?php if ($p['stock'] > 0): ?>
                <a href="cart.php?action=add&id=<?= $p['product_id'] ?>&qty=1" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i> Add</a>
                <?php else: ?>
                <button class="btn btn-sm" style="background:#e2e8f0;color:#64748b;cursor:not-allowed;" disabled>Out of Stock</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?search=<?= urlencode($search) ?>&category=<?= $cat_id ?>&sort=<?= $sort ?>&page=<?= $i ?>"
           class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
