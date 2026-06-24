<?php
$page_title = 'Contact Messages - TechZone Admin';
require_once '../includes/header.php';
require_admin();

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM contact_messages WHERE message_id=" . (int)$_GET['delete']);
    header('Location: messages.php'); exit;
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY sent_at DESC");
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-envelope"></i> Contact Messages</h2>
        </div>
        <table class="data-table">
            <thead><tr><th>From</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th></th></tr></thead>
            <tbody>
                <?php while ($m = $messages->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['subject'] ?: '-') ?></td>
                    <td style="max-width:250px;font-size:.85rem;"><?= htmlspecialchars(substr($m['message'], 0, 80)) ?>...</td>
                    <td><?= date('d M Y', strtotime($m['sent_at'])) ?></td>
                    <td><a href="messages.php?delete=<?= $m['message_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
