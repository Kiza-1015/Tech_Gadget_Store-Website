<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Cart count
$cart_count = 0;
if (is_logged_in()) {
    $uid = $_SESSION['user_id'];
    $res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id=$uid");
    $row = $res->fetch_assoc();
    $cart_count = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'TechZone - Premium Gadgets' ?></title>
    <link rel="stylesheet" href="/tech-gadget-store/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <a href="/tech-gadget-store/index.php" class="logo">
                <i class="fas fa-microchip"></i> TechZone
            </a>
            <nav class="main-nav">
                <a href="/tech-gadget-store/index.php">Home</a>
                <a href="/tech-gadget-store/products.php">Products</a>
                <a href="/tech-gadget-store/contact.php">Contact</a>
                <?php if (is_admin()): ?>
                <a href="/tech-gadget-store/admin/dashboard.php" class="admin-link">Admin</a>
                <?php endif; ?>
            </nav>
            <div class="header-actions">
                <form action="/tech-gadget-store/products.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search gadgets..." value="<?= sanitize($_GET['search'] ?? '') ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                <a href="/tech-gadget-store/cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
                <?php if (is_logged_in()): ?>
                <div class="user-menu">
                    <span><i class="fas fa-user"></i> <?= sanitize($_SESSION['name']) ?></span>
                    <div class="dropdown">
                        <a href="/tech-gadget-store/order-history.php">My Orders</a>
                        <a href="/tech-gadget-store/logout.php">Logout</a>
                    </div>
                </div>
                <?php else: ?>
                <a href="/tech-gadget-store/login.php" class="btn btn-outline">Login</a>
                <a href="/tech-gadget-store/register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
            <button class="hamburger" id="hamburger"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</header>
<main class="site-main">
