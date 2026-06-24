<?php
$page_title = 'Manage Products - TechZone Admin';
require_once '../includes/header.php';
require_admin();

// Delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE product_id=$did");
    header('Location: products.php?deleted=1'); exit;
}

$search = sanitize($_GET['search'] ?? '');
$where  = $search ? "WHERE p.name LIKE '%$search%'" : '';
$products = $conn->query("SELECT p.*, c.name AS cat FROM products p LEFT JOIN categories c ON p.category_id=c.category_id $where ORDER BY p.product_id DESC");
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-box"></i> Products</h2>
            <a href="add-product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
        </div>

        <?php if (!empty($_GET['deleted'])): ?><div class="alert alert-success">Product deleted.</div><?php endif; ?>
        <?php if (!empty($_GET['saved'])): ?><div class="alert alert-success">Product saved successfully.</div><?php endif; ?>

        <div style="margin-bottom:16px;">
            <form method="GET" style="display:flex;gap:10px;">
                <input type="text" name="search" placeholder="Search products..." value="<?= $search ?>" style="padding:9px 14px;border:2px solid #e2e8f0;border-radius:8px;flex:1;">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($search): ?><a href="products.php" class="btn btn-outline">Clear</a><?php endif; ?>
            </form>
        </div>

        <table class="data-table">
            <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['product_id'] ?></td>
                    <td>
                        <?php if ($p['image'] && file_exists("../uploads/{$p['image']}")): ?>
                        <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                        <?php else: ?>
                        <div style="width:50px;height:50px;background:#f1f5f9;border-radius:6px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-microchip" style="color:#cbd5e1;"></i></div>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:600;"><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['cat'] ?? '-') ?></td>
                    <td><strong>$<?= number_format($p['price'], 2) ?></strong></td>
                    <td>
                        <span style="padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:700;background:<?= $p['stock']==0?'#fee2e2':($p['stock']<=5?'#fef3c7':'#d1fae5') ?>;color:<?= $p['stock']==0?'#991b1b':($p['stock']<=5?'#92400e':'#065f46') ?>;">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <a href="edit-product.php?id=<?= $p['product_id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                            <a href="products.php?delete=<?= $p['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
