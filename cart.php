<?php
$page_title = 'Shopping Cart - TechZone';
require_once 'includes/header.php';

// Actions
$action = $_GET['action'] ?? '';

if ($action === 'add' && is_logged_in()) {
    $pid = (int)($_GET['id'] ?? 0);
    $qty = max(1, (int)($_GET['qty'] ?? 1));
    $uid = $_SESSION['user_id'];
    $check = $conn->query("SELECT stock FROM products WHERE product_id=$pid")->fetch_assoc();
    if ($check && $check['stock'] >= $qty) {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity = LEAST(quantity+?, ?)");
        $stmt->bind_param('iiiii', $uid, $pid, $qty, $qty, $check['stock']);
        $stmt->execute();
    }
    if (isset($_GET['buy'])) { header('Location: checkout.php'); exit; }
    header('Location: cart.php?added=1'); exit;
} elseif ($action === 'add' && !is_logged_in()) {
    header('Location: login.php?redirect=' . urlencode('cart.php?action=add&id=' . ($_GET['id'] ?? '') . '&qty=' . ($_GET['qty'] ?? 1)));
    exit;
}

if ($action === 'update' && is_logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qty'] ?? [] as $cart_id => $qty) {
        $cart_id = (int)$cart_id; $qty = (int)$qty;
        if ($qty < 1) {
            $conn->query("DELETE FROM cart WHERE cart_id=$cart_id AND user_id={$_SESSION['user_id']}");
        } else {
            $conn->query("UPDATE cart SET quantity=$qty WHERE cart_id=$cart_id AND user_id={$_SESSION['user_id']}");
        }
    }
    header('Location: cart.php?updated=1'); exit;
}

if ($action === 'remove' && is_logged_in()) {
    $cid = (int)($_GET['cid'] ?? 0);
    $conn->query("DELETE FROM cart WHERE cart_id=$cid AND user_id={$_SESSION['user_id']}");
    header('Location: cart.php'); exit;
}

// Load cart
$cart_items = [];
$subtotal = 0;
if (is_logged_in()) {
    $uid = $_SESSION['user_id'];
    $result = $conn->query("
        SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.image, p.stock
        FROM cart c JOIN products p ON c.product_id = p.product_id
        WHERE c.user_id = $uid
    ");
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $subtotal += $row['price'] * $row['quantity'];
    }
}
$shipping = $subtotal > 100 ? 0 : ($subtotal > 0 ? 9.99 : 0);
$total = $subtotal + $shipping;
?>

<div class="page-hero">
    <div class="container"><h1><i class="fas fa-shopping-cart"></i> Your Cart</h1></div>
</div>

<section class="cart-section">
    <div class="container">
        <?php if (!is_logged_in()): ?>
        <div class="alert alert-info" style="text-align:center;padding:30px;">
            <i class="fas fa-lock" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
            Please <a href="login.php" style="font-weight:700;">login</a> to view your cart.
        </div>
        <?php elseif (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty</h3>
            <p style="color:#64748b;margin:10px 0 24px;">Looks like you haven't added anything yet.</p>
            <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-shopping-bag"></i> Start Shopping</a>
        </div>
        <?php else: ?>
        <?php if (!empty($_GET['added'])): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Item added to cart!</div><?php endif; ?>
        <?php if (!empty($_GET['updated'])): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Cart updated!</div><?php endif; ?>

        <div class="cart-layout">
            <div>
                <form method="POST" action="cart.php?action=update">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        <?php if ($item['image'] && file_exists("uploads/{$item['image']}")): ?>
                                        <img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                        <?php else: ?>
                                        <div class="no-img"><i class="fas fa-microchip"></i></div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="product-detail.php?id=<?= $item['product_id'] ?>" style="font-weight:600;color:#0f172a;"><?= htmlspecialchars($item['name']) ?></a>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight:600;">$<?= number_format($item['price'], 2) ?></td>
                                <td class="cart-qty">
                                    <input type="number" name="qty[<?= $item['cart_id'] ?>]" value="<?= $item['quantity'] ?>" min="0" max="<?= $item['stock'] ?>">
                                </td>
                                <td style="font-weight:700;color:#2563eb;">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                <td><a href="cart.php?action=remove&cid=<?= $item['cart_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove this item?')"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="margin-top:12px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-outline"><i class="fas fa-sync"></i> Update Cart</button>
                        <a href="products.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
                    </div>
                </form>
            </div>

            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row"><span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
                <div class="summary-row"><span>Shipping</span><span><?= $shipping == 0 ? '<span style="color:#10b981;">FREE</span>' : '$' . number_format($shipping, 2) ?></span></div>
                <?php if ($shipping > 0): ?>
                <div style="font-size:.8rem;color:#64748b;margin-top:-6px;">Free shipping on orders over $100</div>
                <?php endif; ?>
                <div class="summary-row total"><span>Total</span><span>$<?= number_format($total, 2) ?></span></div>
                <a href="checkout.php" class="btn btn-primary btn-block btn-lg" style="margin-top:20px;">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </a>
                <div style="margin-top:14px;text-align:center;font-size:.8rem;color:#64748b;">
                    <i class="fas fa-shield-alt"></i> Secure, encrypted checkout
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
