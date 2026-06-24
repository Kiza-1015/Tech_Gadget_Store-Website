<?php
$page_title = 'Admin Dashboard - TechZone';
require_once '../includes/header.php';
require_admin();

$total_users    = $conn->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetch_row()[0];
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$total_orders   = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
$total_revenue  = $conn->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status != 'cancelled'")->fetch_row()[0];
$recent_orders  = $conn->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id=u.user_id ORDER BY o.order_date DESC LIMIT 10");
$low_stock      = $conn->query("SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5");
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
            <span style="color:#64748b;font-size:.9rem;"><?= date('l, d F Y') ?></span>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                <div class="stat-info"><h3><?= $total_users ?></h3><p>Customers</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-box"></i></div>
                <div class="stat-info"><h3><?= $total_products ?></h3><p>Products</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fas fa-shopping-bag"></i></div>
                <div class="stat-info"><h3><?= $total_orders ?></h3><p>Total Orders</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info"><h3>$<?= number_format($total_revenue, 0) ?></h3><p>Revenue</p></div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start;">
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="font-weight:700;">Recent Orders</h3>
                    <a href="orders.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <table class="data-table">
                    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php while ($o = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $o['order_id'] ?></td>
                            <td><?= htmlspecialchars($o['name']) ?></td>
                            <td><strong>$<?= number_format($o['total_price'], 2) ?></strong></td>
                            <td><span class="order-status status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                            <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
                            <td><a href="orders.php?edit=<?= $o['order_id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="font-weight:700;">Low Stock Alert</h3>
                    <a href="products.php" class="btn btn-outline btn-sm">Products</a>
                </div>
                <div style="background:#fff;border-radius:12px;box-shadow:0 4px 6px -1px rgba(0,0,0,.1);overflow:hidden;">
                    <?php while ($lp = $low_stock->fetch_assoc()): ?>
                    <div style="padding:12px 16px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:.9rem;font-weight:600;"><?= htmlspecialchars($lp['name']) ?></span>
                        <span style="padding:3px 10px;background:<?= $lp['stock']==0?'#fee2e2':'#fef3c7' ?>;color:<?= $lp['stock']==0?'#991b1b':'#92400e' ?>;border-radius:20px;font-size:.75rem;font-weight:700;">
                            <?= $lp['stock'] ?> left
                        </span>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
