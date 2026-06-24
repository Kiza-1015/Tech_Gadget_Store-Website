<?php
$page_title = 'Manage Users - TechZone Admin';
require_once '../includes/header.php';
require_admin();

if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    if ($did !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE user_id=$did AND role='customer'");
    }
    header('Location: users.php?deleted=1'); exit;
}

$users = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.user_id) AS order_count FROM users u ORDER BY u.created_at DESC");
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-users"></i> Users</h2>
        </div>
        <?php if (!empty($_GET['deleted'])): ?><div class="alert alert-success">User deleted.</div><?php endif; ?>

        <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($u = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span style="padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:700;background:<?= $u['role']==='admin'?'#dbeafe':'#f1f5f9' ?>;color:<?= $u['role']==='admin'?'#1e40af':'#475569' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td><?= $u['order_count'] ?></td>
                    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                        <a href="users.php?delete=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
                        <?php else: ?>
                        <span style="color:#64748b;font-size:.8rem;">Protected</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
