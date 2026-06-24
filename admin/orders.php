<?php
$page_title = 'Manage Orders - TechZone Admin';
require_once '../includes/header.php';
require_admin();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (in_array($status, $allowed)) {
        $conn->query("UPDATE orders SET status='$status' WHERE order_id=$oid");
    }
    header('Location: orders.php?updated=1'); exit;
}

$edit_id = (int)($_GET['edit'] ?? 0);
$orders  = $conn->query("SELECT o.*, u.name AS customer FROM orders o JOIN users u ON o.user_id=u.user_id ORDER BY o.order_date DESC");
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-shopping-bag"></i> Orders</h2>
        </div>
        <?php if (!empty($_GET['updated'])): ?><div class="alert alert-success">Order status updated.</div><?php endif; ?>

        <table class="data-table">
            <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Shipping</th><th>Update</th></tr></thead>
            <tbody>
                <?php while ($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $o['order_id'] ?></strong></td>
                    <td><?= htmlspecialchars($o['customer']) ?></td>
                    <td><strong>$<?= number_format($o['total_price'], 2) ?></strong></td>
                    <td><span class="order-status status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
                    <td style="font-size:.8rem;color:#64748b;max-width:180px;"><?= htmlspecialchars(substr($o['shipping_address'] ?? '', 0, 60)) ?>...</td>
                    <td>
                        <form method="POST" style="display:flex;gap:6px;align-items:center;">
                            <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                            <select name="status" style="padding:5px 8px;border:2px solid #e2e8f0;border-radius:6px;font-size:.8rem;">
                                <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
