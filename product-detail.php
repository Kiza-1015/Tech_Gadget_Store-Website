<?php
$page_title = 'Product Detail - TechZone';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.product_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    echo '<div class="container" style="padding:60px 20px;text-align:center;"><h2>Product not found.</h2><a href="products.php" class="btn btn-primary" style="margin-top:16px;">Back to Products</a></div>';
    require_once 'includes/footer.php';
    exit;
}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!is_logged_in()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $uid = $_SESSION['user_id'];
    $stmt2 = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity = quantity + ?");
    $stmt2->bind_param('iiii', $uid, $id, $qty, $qty);
    $stmt2->execute();
    $success = 'Added to cart!';
}
?>
<div class="container">
    <div class="breadcrumb">
        <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <?php if ($p['category_name']): ?>
            <li><a href="products.php?category=<?= $p['category_id'] ?>"><?= htmlspecialchars($p['category_name']) ?></a></li>
            <?php endif; ?>
            <li><?= htmlspecialchars($p['name']) ?></li>
        </ol>
    </div>

    <?php if ($success): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?>
        <a href="cart.php" style="margin-left:12px;font-weight:700;">View Cart &rarr;</a>
    </div>
    <?php endif; ?>

    <div class="detail-grid" style="padding-bottom:60px;">
        <div class="detail-image">
            <?php if ($p['image'] && file_exists("uploads/{$p['image']}")): ?>
            <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <?php else: ?>
            <i class="fas fa-microchip no-img" style="font-size:8rem;color:#cbd5e1;"></i>
            <?php endif; ?>
        </div>
        <div class="detail-info">
            <div style="color:#64748b;font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">
                <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
            </div>
            <h1><?= htmlspecialchars($p['name']) ?></h1>
            <div class="detail-price">$<?= number_format($p['price'], 2) ?></div>
            <p class="detail-desc"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
            <div class="detail-meta">
                <span><strong>Availability:</strong>
                    <?php if ($p['stock'] > 10): ?>
                    <span style="color:#10b981;"><i class="fas fa-check-circle"></i> In Stock (<?= $p['stock'] ?> available)</span>
                    <?php elseif ($p['stock'] > 0): ?>
                    <span style="color:#f59e0b;"><i class="fas fa-exclamation-circle"></i> Low Stock (<?= $p['stock'] ?> left)</span>
                    <?php else: ?>
                    <span style="color:#ef4444;"><i class="fas fa-times-circle"></i> Out of Stock</span>
                    <?php endif; ?>
                </span>
                <span><strong>Category:</strong> <?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></span>
                <span><strong>SKU:</strong> TZ-<?= str_pad($p['product_id'], 5, '0', STR_PAD_LEFT) ?></span>
            </div>

            <?php if ($p['stock'] > 0): ?>
            <form method="POST">
                <div class="qty-control">
                    <label style="font-weight:600;">Quantity:</label>
                    <button type="button" onclick="changeQty(-1)">-</button>
                    <input type="number" id="qty" name="qty" value="1" min="1" max="<?= $p['stock'] ?>">
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                    <a href="cart.php?action=add&id=<?= $p['product_id'] ?>&qty=1&buy=1" class="btn btn-outline btn-lg">
                        <i class="fas fa-bolt"></i> Buy Now
                    </a>
                </div>
            </form>
            <?php else: ?>
            <button class="btn btn-lg" style="background:#e2e8f0;color:#64748b;cursor:not-allowed;" disabled>Out of Stock</button>
            <?php endif; ?>

            <div style="margin-top:24px;padding:16px;background:#f8fafc;border-radius:8px;display:flex;gap:24px;flex-wrap:wrap;">
                <span style="font-size:.85rem;"><i class="fas fa-shipping-fast" style="color:#2563eb;"></i> Free shipping over $100</span>
                <span style="font-size:.85rem;"><i class="fas fa-shield-alt" style="color:#10b981;"></i> 2-year warranty</span>
                <span style="font-size:.85rem;"><i class="fas fa-undo" style="color:#f59e0b;"></i> 30-day returns</span>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
