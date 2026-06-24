<?php
$page_title = 'Checkout - TechZone';
require_once 'includes/header.php';
require_login();

$uid = $_SESSION['user_id'];

// Load cart
$cart_result = $conn->query("
    SELECT c.quantity, p.product_id, p.name, p.price, p.stock
    FROM cart c JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = $uid
");
$cart_items = [];
$subtotal = 0;
while ($row = $cart_result->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += $row['price'] * $row['quantity'];
}

if (empty($cart_items)) { header('Location: cart.php'); exit; }

$shipping = $subtotal > 100 ? 0 : 9.99;
$total = $subtotal + $shipping;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $address   = sanitize($_POST['address'] ?? '');
    $city      = sanitize($_POST['city'] ?? '');
    $phone     = sanitize($_POST['phone'] ?? '');
    $note      = sanitize($_POST['note'] ?? '');

    if (!$full_name || !$address || !$city || !$phone) {
        $error = 'Please fill in all required fields.';
    } else {
        $shipping_addr = "$full_name, $address, $city | Phone: $phone" . ($note ? " | Note: $note" : '');

        $conn->begin_transaction();
        try {
            $o_stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, shipping_address) VALUES (?,?,?)");
            $o_stmt->bind_param('ids', $uid, $total, $shipping_addr);
            $o_stmt->execute();
            $order_id = $conn->insert_id;

            foreach ($cart_items as $item) {
                $i_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
                $i_stmt->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $i_stmt->execute();
                $conn->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE product_id = {$item['product_id']}");
            }

            $conn->query("DELETE FROM cart WHERE user_id = $uid");
            $conn->commit();
            header("Location: order-history.php?placed=$order_id");
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Order failed. Please try again.';
        }
    }
}
?>

<div class="page-hero">
    <div class="container"><h1><i class="fas fa-lock"></i> Secure Checkout</h1></div>
</div>

<section class="checkout-section">
    <div class="container">
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <div class="checkout-layout">
            <form method="POST" id="checkoutForm">
                <div class="checkout-card">
                    <h3><i class="fas fa-map-marker-alt"></i> Shipping Information</h3>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" placeholder="John Doe" value="<?= sanitize($_SESSION['name']) ?>">
                        <small data-error="full_name" style="color:#ef4444"></small>
                    </div>
                    <div class="form-group">
                        <label>Shipping Address *</label>
                        <textarea name="address" placeholder="123 Main Street, Apartment 4B" rows="2"></textarea>
                        <small data-error="address" style="color:#ef4444"></small>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="city" placeholder="Colombo">
                            <small data-error="city" style="color:#ef4444"></small>
                        </div>
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="text" name="phone" placeholder="+94 77 123 4567">
                            <small data-error="phone" style="color:#ef4444"></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Order Note (optional)</label>
                        <textarea name="note" placeholder="Any special instructions..."></textarea>
                    </div>
                </div>
                <div class="checkout-card" style="margin-top:20px;">
                    <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <label style="display:flex;align-items:center;gap:10px;padding:14px;border:2px solid #2563eb;border-radius:8px;cursor:pointer;background:#eff6ff;">
                            <input type="radio" name="payment" value="cod" checked>
                            <i class="fas fa-money-bill-wave" style="color:#2563eb;font-size:1.2rem;"></i>
                            <div><strong>Cash on Delivery</strong><div style="font-size:.8rem;color:#64748b;">Pay when you receive your order</div></div>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;padding:14px;border:2px solid #e2e8f0;border-radius:8px;cursor:pointer;">
                            <input type="radio" name="payment" value="card">
                            <i class="fas fa-credit-card" style="color:#64748b;font-size:1.2rem;"></i>
                            <div><strong>Credit / Debit Card</strong><div style="font-size:.8rem;color:#64748b;">Secure card payment (demo)</div></div>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="margin-top:20px;width:100%;justify-content:center;">
                    <i class="fas fa-check-circle"></i> Place Order — $<?= number_format($total, 2) ?>
                </button>
            </form>

            <div>
                <div class="checkout-card">
                    <h3><i class="fas fa-receipt"></i> Order Summary</h3>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <span><?= htmlspecialchars($item['name']) ?> <small style="color:#64748b;">×<?= $item['quantity'] ?></small></span>
                        <strong>$<?= number_format($item['price'] * $item['quantity'], 2) ?></strong>
                    </div>
                    <?php endforeach; ?>
                    <div class="summary-row" style="padding:8px 0;"><span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
                    <div class="summary-row" style="padding:8px 0;"><span>Shipping</span><span><?= $shipping == 0 ? '<span style="color:#10b981;">FREE</span>' : '$' . number_format($shipping, 2) ?></span></div>
                    <div class="summary-row total" style="padding:12px 0;border-top:2px solid #e2e8f0;margin-top:8px;font-size:1.1rem;font-weight:800;color:#2563eb;">
                        <span>Total</span><span>$<?= number_format($total, 2) ?></span>
                    </div>
                </div>
                <div style="margin-top:16px;padding:14px;background:#f8fafc;border-radius:8px;font-size:.85rem;color:#64748b;">
                    <i class="fas fa-shield-alt" style="color:#10b981;"></i> Your payment info is secure and encrypted.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
