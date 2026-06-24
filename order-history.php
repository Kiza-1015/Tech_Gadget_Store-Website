<?php
$page_title = 'My Orders - TechZone';
require_once 'includes/header.php';
require_login();

$uid = $_SESSION['user_id'];

$orders = $conn->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY order_date DESC");
$placed_id = (int)($_GET['placed'] ?? 0);
?>

<div class="page-hero">
    <div class="container"><h1><i class="fas fa-box"></i> My Orders</h1><p>Track and review your purchases</p></div>
</div>

<section class="orders-section">
    <div class="container">
        <?php if ($placed_id): ?>
        <div class="alert alert-success" style="font-size:1rem;">
            <i class="fas fa-check-circle"></i> Order #<?= $placed_id ?> placed successfully! We'll process it shortly.
        </div>
        <?php endif; ?>

        <?php if ($orders->num_rows === 0): ?>
        <div style="text-align:center;padding:60px 20px;">
            <i class="fas fa-box-open" style="font-size:4rem;color:#cbd5e1;"></i>
            <h3 style="margin-top:16px;color:#64748b;">No orders yet</h3>
            <a href="products.php" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-shopping-bag"></i> Start Shopping</a>
        </div>
        <?php else: ?>
        <?php while ($order = $orders->fetch_assoc()):
            $items = $conn->query("
                SELECT oi.quantity, oi.price, p.name, p.image
                FROM order_items oi JOIN products p ON oi.product_id = p.product_id
                WHERE oi.order_id = {$order['order_id']}
            ");
        ?>
        <div class="order-card">
            <div class="order-header">
                <div>
                    <strong>Order #<?= $order['order_id'] ?></strong>
                    <div style="font-size:.8rem;color:#64748b;margin-top:4px;">
                        <i class="fas fa-calendar"></i> <?= date('d M Y, h:i A', strtotime($order['order_date'])) ?>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:16px;">
                    <strong style="font-size:1.1rem;color:#2563eb;">$<?= number_format($order['total_price'], 2) ?></strong>
                    <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                </div>
            </div>
            <div class="order-items-list">
                <?php while ($item = $items->fetch_assoc()): ?>
                <div class="order-item-row">
                    <span><i class="fas fa-box" style="color:#64748b;margin-right:8px;"></i><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
                <?php endwhile; ?>
                <?php if ($order['shipping_address']): ?>
                <div style="margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0;font-size:.85rem;color:#64748b;">
                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($order['shipping_address']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
