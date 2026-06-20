<?php
require_once 'includes/admin_auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect(SITE_URL . '/admin/products.php');

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) redirect(SITE_URL . '/admin/products.php');

$adminTitle = 'Edit: ' . $product['name'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $image       = trim($_POST['image'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $stock       = (int)($_POST['stock'] ?? 0);
    $sizes       = trim($_POST['sizes']  ?? $product['sizes']  ?? '');
    $colors      = trim($_POST['colors'] ?? $product['colors'] ?? '');

    if (empty($name))     $errors[] = 'Product name is required.';
    if ($price <= 0)      $errors[] = 'Valid price is required.';
    if (empty($image))    $errors[] = 'Image URL is required.';
    if (empty($category)) $errors[] = 'Category is required.';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, image=?, description=?, category=?, stock=?, sizes=?, colors=? WHERE id=?");
        $stmt->bind_param("sdsssissi", $name, $price, $image, $description, $category, $stock, $sizes, $colors, $id);
        $stmt->execute();
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Product updated successfully!"];
        redirect(SITE_URL . '/admin/products.php');
    }

    // Update local var for display
    $product = [...$product, ...compact('name','price','image','description','category','stock','sizes','colors')];
}

include 'includes/admin_layout.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div style="font-size:14px;color:var(--mid);">Editing product #<?= $id ?></div>
    <a href="products.php" style="font-size:13px;color:var(--mid);"><i class="fa-solid fa-arrow-left" style="margin-right:6px;font-size:11px;"></i> Back to Products</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error" style="margin-bottom:20px;">
    <?php foreach($errors as $e): ?><div><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Edit Product</span></div>
        <div class="admin-card-body">
            <form method="POST" action="edit-product.php?id=<?= $id ?>" class="admin-form">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" name="price" value="<?= $product['price'] ?>" step="0.01" min="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <?php $cats = ['Running','Lifestyle','Basketball','Retro','Trail','Performance']; ?>
                        <?php foreach($cats as $cat): ?>
                        <option value="<?= $cat ?>" <?= $product['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Image URL *</label>
                    <input type="url" name="image" id="productImage" value="<?= htmlspecialchars($product['image']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Available Sizes</label>
                    <input type="text" name="sizes" value="<?= htmlspecialchars($product['sizes'] ?? '') ?>" placeholder="US 6,US 7,US 8,US 9,US 10,US 11,US 12">
                    <div style="font-size:12px;color:var(--mid);margin-top:6px;">Comma-separated list of sizes shown on the product page</div>
                </div>
                <div class="form-group">
                    <label>Available Colors</label>
                    <input type="text" name="colors" value="<?= htmlspecialchars($product['colors'] ?? '') ?>" placeholder="Black,White,Gray,Red,Blue">
                    <div style="font-size:12px;color:var(--mid);margin-top:6px;">Comma-separated list of colors (Black, White, Gray, Red, Blue, etc.)</div>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn-admin-primary" style="padding:12px 32px;font-size:15px;">Update Product</button>
                    <a href="products.php" style="padding:12px 24px;background:var(--off-white);color:var(--dark);border-radius:var(--radius);font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Panel -->
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Preview</span></div>
        <div class="admin-card-body">
            <div style="background:var(--off-white);border-radius:var(--radius);overflow:hidden;aspect-ratio:1;margin-bottom:16px;">
                <img id="imagePreview" src="<?= htmlspecialchars($product['image']) ?>" alt="Preview" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div style="font-family:var(--font-head);font-size:18px;font-weight:700;margin-bottom:4px;"><?= htmlspecialchars($product['name']) ?></div>
            <div style="color:var(--primary);font-family:var(--font-head);font-size:20px;font-weight:900;">DH <?= number_format($product['price'],2) ?></div>
            <div style="margin-top:16px;display:flex;gap:8px;">
                <a href="<?= SITE_URL ?>/product.php?id=<?= $id ?>" target="_blank" class="btn-sm btn-sm-view"><i class="fa-regular fa-eye"></i> View Live</a>
                <a href="products.php?delete=<?= $id ?>" class="btn-sm btn-sm-delete"
                   data-confirm="Delete this product? This cannot be undone."><i class="fa-solid fa-trash"></i> Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
const imgInput = document.getElementById('productImage');
const imgPreview = document.getElementById('imagePreview');
if (imgInput) {
    imgInput.addEventListener('input', function() {
        if (this.value) imgPreview.src = this.value;
    });
}
</script>

<?php include 'includes/admin_layout_end.php'; ?>
