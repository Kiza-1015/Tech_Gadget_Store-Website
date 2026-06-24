<?php
$page_title = 'TechZone - Premium Gadgets & Electronics';
require_once 'includes/header.php';

// Fetch featured products
$featured = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.product_id DESC LIMIT 8
");

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge"><i class="fas fa-bolt"></i> New Arrivals Available</span>
            <h1>Next-Gen <span>Gadgets</span> for Modern Life</h1>
            <p>Discover the latest laptops, headphones, gaming gear, and more. Premium quality, unbeatable prices.</p>
            <div class="hero-actions">
                <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-shopping-bag"></i> Shop Now</a>
                <a href="products.php?category=3" class="btn btn-outline btn-lg" style="color:#fff;border-color:#fff;"><i class="fas fa-gamepad"></i> Gaming Deals</a>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<div class="features-strip">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-shipping-fast"></i>
                <div><h4>Free Shipping</h4><p>On orders over $100</p></div>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <div><h4>2-Year Warranty</h4><p>On all products</p></div>
            </div>
            <div class="feature-item">
                <i class="fas fa-undo"></i>
                <div><h4>30-Day Returns</h4><p>Easy returns policy</p></div>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <div><h4>24/7 Support</h4><p>Always here to help</p></div>
            </div>
        </div>
    </div>
</div>

<!-- CATEGORIES -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Browse Categories</h2>
            <p>Find exactly what you're looking for</p>
            <div class="section-divider"></div>
        </div>
        <div class="category-grid">
            <?php
            $icons = ['fas fa-laptop','fas fa-headphones','fas fa-gamepad','fas fa-mobile-alt','fas fa-keyboard','fas fa-desktop','fas fa-tablet-alt','fas fa-camera'];
            $i = 0;
            $categories->data_seek(0);
            while ($cat = $categories->fetch_assoc()):
                $icon = $icons[$i % count($icons)]; $i++;
            ?>
            <a href="products.php?category=<?= $cat['category_id'] ?>" class="category-card">
                <i class="<?= $icon ?>"></i>
                <span><?= htmlspecialchars($cat['name']) ?></span>
            </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="products-section" style="background:#f8fafc;">
    <div class="container">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Handpicked tech for you</p>
            <div class="section-divider"></div>
        </div>
        <div class="product-grid">
            <?php while ($p = $featured->fetch_assoc()): ?>
            <div class="product-card">
                <a href="product-detail.php?id=<?= $p['product_id'] ?>">
                    <div class="product-img">
                        <?php if ($p['image'] && file_exists("uploads/{$p['image']}")): ?>
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                        <i class="fas fa-microchip no-img"></i>
                        <?php endif; ?>
                        <?php if ($p['stock'] <= 5 && $p['stock'] > 0): ?>
                        <span class="product-badge">Low Stock</span>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="product-body">
                    <div class="product-cat"><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></div>
                    <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                    <div class="stock-badge <?= $p['stock'] == 0 ? 'out' : ($p['stock'] <= 5 ? 'low' : '') ?>">
                        <?= $p['stock'] == 0 ? '<i class="fas fa-times-circle"></i> Out of Stock' : '<i class="fas fa-check-circle"></i> In Stock' ?>
                    </div>
                </div>
                <div class="product-footer">
                    <a href="product-detail.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View</a>
                    <?php if ($p['stock'] > 0): ?>
                    <a href="cart.php?action=add&id=<?= $p['product_id'] ?>&qty=1" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i> Add</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-th-large"></i> View All Products</a>
        </div>
    </div>
</section>

<!-- PROMO BANNER -->
<section style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;padding:50px 0;">
    <div class="container" style="text-align:center;">
        <h2 style="font-size:2rem;font-weight:800;margin-bottom:10px;">Limited Time Offer 🎉</h2>
        <p style="color:#93c5fd;margin-bottom:24px;">Get up to 30% off on selected gaming accessories this week only!</p>
        <a href="products.php?category=3" class="btn btn-primary btn-lg" style="background:#f59e0b;border-color:#f59e0b;color:#0f172a;">
            <i class="fas fa-fire"></i> Grab the Deal
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
