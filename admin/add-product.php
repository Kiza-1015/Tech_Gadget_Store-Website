<?php
$page_title = 'Add Product - TechZone Admin';
require_once '../includes/header.php';
require_admin();

$categories = $conn->query("SELECT * FROM categories");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = sanitize($_POST['name'] ?? '');
    $desc   = sanitize($_POST['description'] ?? '');
    $price  = (float)($_POST['price'] ?? 0);
    $cat_id = (int)($_POST['category_id'] ?? 0);
    $stock  = (int)($_POST['stock'] ?? 0);
    $image  = '';

    if (!$name || $price <= 0) { $error = 'Name and a valid price are required.'; }
    else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) { $error = 'Image must be JPG, PNG, or WEBP.'; }
            else {
                $image = uniqid('prod_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$image");
            }
        }
        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category_id, stock) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssdsii', $name, $desc, $price, $image, $cat_id, $stock);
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
            <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
            <a href="products.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 4px 6px -1px rgba(0,0,0,.1);">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" placeholder="e.g. MacBook Pro 14" value="<?= sanitize($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">-- Select Category --</option>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" placeholder="Product description..."><?= sanitize($_POST['description'] ?? '') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" name="price" step="0.01" min="0" placeholder="0.00" value="<?= $_POST['price'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity *</label>
                        <input type="number" name="stock" min="0" placeholder="0" value="<?= $_POST['stock'] ?? '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" accept="image/*">
                    <small style="color:#64748b;">JPG, PNG or WEBP. Max 5MB.</small>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save Product</button>
                    <a href="products.php" class="btn btn-outline btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
