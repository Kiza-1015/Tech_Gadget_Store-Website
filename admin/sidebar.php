<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
    <div class="brand">
        <h3><i class="fas fa-microchip"></i> TechZone Admin</h3>
        <div style="font-size:.8rem;color:#64748b;margin-top:4px;"><?= htmlspecialchars($_SESSION['name']) ?></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="products.php" class="<?= $current==='products.php'?'active':'' ?>"><i class="fas fa-box"></i> Products</a>
        <a href="add-product.php" class="<?= $current==='add-product.php'?'active':'' ?>"><i class="fas fa-plus-circle"></i> Add Product</a>
        <a href="orders.php" class="<?= $current==='orders.php'?'active':'' ?>"><i class="fas fa-shopping-bag"></i> Orders</a>
        <a href="users.php" class="<?= $current==='users.php'?'active':'' ?>"><i class="fas fa-users"></i> Users</a>
        <a href="messages.php" class="<?= $current==='messages.php'?'active':'' ?>"><i class="fas fa-envelope"></i> Messages</a>
        <a href="../index.php"><i class="fas fa-store"></i> View Store</a>
        <a href="../logout.php" style="margin-top:auto;color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
