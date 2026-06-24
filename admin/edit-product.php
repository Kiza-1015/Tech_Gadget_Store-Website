<?php
$page_title = 'Edit Product - TechZone Admin';
require_once '../includes/header.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$p  = $conn->query("SELECT * FROM products WHERE product_id=$id")->fetch_assoc();
if (!$p) { header('Location: products.php'); exit; }

$categories = $conn->query("SELECT * FROM categories");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = sanitize($_POST['name'] ?? '');
    $desc   = sanitize($_POST['description'] ?? '');
    $price  = (float)($_POST['price'] ?? 0);
    $cat_id = (int)($_POST['category_id'] ?? 0);
    $stock  = (int)($_POST['stock'] ?? 0);
    $image  = $p['image'];

    if (!$name || $price <= 0) { $error = 'Name and price are required.'; }
    else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) { $error = 'Image must be JPG, PNG, or WEBP.'; }
            else {
                if ($image && file_exists("../uploads/$image")) unlink("../uploads/$image");
                $image = uniqid('prod_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$image");
            }
        }
        if (!$error) {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category_id=?, stock=? WHERE product_id=?");
            $stmt->bind_param('ssdsiii', $name, $desc, $price, $image, $cat_id, $stock, $id);
            $stmt->execute();
            header('Location: products.php?saved=1'); exit;
        }
    }
}
?>
<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fas fa-edit"></i> Edit Product</h2>
            <a href="products.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 4px 6px -1px rgba(0,0,0,.1);">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">-- Select --</option>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= $p['category_id']==$cat['category_id']?'selected':'' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($p['description']) ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" name="price" step="0.01" value="<?= $p['price'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Stock *</label>
                        <input type="number" name="stock" value="<?= $p['stock'] ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <?php if ($p['image'] && file_exists("../uploads/{$p['image']}")): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" style="max-height:120px;border-radius:8px;">
                        <div style="font-size:.8rem;color:#64748b;margin-top:4px;">Current image. Upload new to replace.</div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Update Product</button>
                    <a href="products.php" class="btn btn-outline btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
