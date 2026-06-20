<?php
require_once 'includes/admin_auth.php';
requireAdmin();
$adminTitle = 'Add Product';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $image       = trim($_POST['image'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $stock       = (int)($_POST['stock'] ?? 0);
    $sizes       = trim($_POST['sizes']  ?? 'US 6,US 7,US 8,US 9,US 10,US 11,US 12');
    $colors      = trim($_POST['colors'] ?? 'Black,White,Gray');

    if (empty($name))        $errors[] = 'Product name is required.';
    if ($price <= 0)         $errors[] = 'Valid price is required.';
    if (empty($image))       $errors[] = 'Image URL is required.';
    if (empty($category))    $errors[] = 'Category is required.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image, description, category, stock, sizes, colors) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsssiss", $name, $price, $image, $description, $category, $stock, $sizes, $colors);
        $stmt->execute();
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Product '$name' added successfully!"];
        redirect(SITE_URL . '/admin/products.php');
    }
}

include 'includes/admin_layout.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div></div>
    <a href="products.php" style="font-size:13px;color:var(--mid);"><i class="fa-solid fa-arrow-left" style="margin-right:6px;font-size:11px;"></i> Back to Products</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error" style="margin-bottom:20px;">
    <?php foreach($errors as $e): ?><div><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Product Details</span></div>
        <div class="admin-card-body">
            <form method="POST" action="add-product.php" class="admin-form">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="e.g. Air Velocity Pro" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" step="0.01" min="0.01" placeholder="129.99" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock" value="<?= htmlspecialchars($_POST['stock'] ?? '50') ?>" min="0" placeholder="50">
                    </div>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select a category</option>
                        <?php
                        $cats = ['Running','Lifestyle','Basketball','Retro','Trail','Performance'];
                        foreach($cats as $cat):
                            $sel = (($_POST['category'] ?? '') === $cat) ? 'selected' : '';
                        ?>
                        <option value="<?= $cat ?>" <?= $sel ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Image URL *</label>
                    <input type="url" name="image" id="productImage"
                        value="<?= htmlspecialchars($_POST['image'] ?? '') ?>"
                        placeholder="https://images.unsplash.com/..." required>
                    <div style="font-size:12px;color:var(--mid);margin-top:6px;">Paste a direct image URL (Unsplash, etc.)</div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" placeholder="Full product description..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Available Sizes</label>
                    <input type="text" name="sizes" value="<?= htmlspecialchars($_POST['sizes'] ?? 'US 6,US 7,US 8,US 9,US 10,US 11,US 12') ?>" placeholder="US 6,US 7,US 8,US 9,US 10,US 11,US 12">
                    <div style="font-size:12px;color:var(--mid);margin-top:6px;">Comma-separated list of sizes shown on the product page</div>
                </div>
                <div class="form-group">
                    <label>Available Colors</label>
                    <input type="text" name="colors" value="<?= htmlspecialchars($_POST['colors'] ?? 'Black,White,Gray') ?>" placeholder="Black,White,Gray,Red,Blue">
                    <div style="font-size:12px;color:var(--mid);margin-top:6px;">Comma-separated list of colors (Black, White, Gray, Red, Blue, etc.)</div>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn-admin-primary" style="padding:12px 32px;font-size:15px;">Save Product</button>
                    <a href="products.php" style="padding:12px 24px;background:var(--off-white);color:var(--dark);border-radius:var(--radius);font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Preview Panel -->
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Preview</span></div>
        <div class="admin-card-body">
            <div style="background:var(--off-white);border-radius:var(--radius);overflow:hidden;aspect-ratio:1;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <img id="imagePreview"
                    src="<?= htmlspecialchars($_POST['image'] ?? '') ?>"
                    alt="Preview"
                    style="width:100%;height:100%;object-fit:cover;<?= empty($_POST['image']) ? 'display:none;' : '' ?>">
                <div id="previewPlaceholder" style="<?= !empty($_POST['image']) ? 'display:none;' : '' ?>;text-align:center;color:var(--mid);">
                        <i class="fa-regular fa-image" style="font-size:40px;margin-bottom:10px;display:block;opacity:0.4;"></i>
                    <div style="font-size:13px;">Image preview will<br>appear here</div>
                </div>
            </div>
            <div style="font-size:12px;color:var(--mid);">
                <i class="fa-solid fa-circle-info" style="color:var(--primary);margin-right:4px;"></i> <strong>Tip:</strong> Use Unsplash for free high-quality sneaker images.<br>
                Go to <a href="https://unsplash.com/s/photos/sneakers" target="_blank" style="color:var(--primary);">unsplash.com</a>, find an image, right-click &rarr; Copy Image Address.
            </div>
        </div>
    </div>
</div>

<script>
const imgInput = document.getElementById('productImage');
const imgPreview = document.getElementById('imagePreview');
const placeholder = document.getElementById('previewPlaceholder');
if (imgInput) {
    imgInput.addEventListener('input', function() {
        if (this.value) {
            imgPreview.src = this.value;
            imgPreview.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            imgPreview.style.display = 'none';
            placeholder.style.display = 'block';
        }
    });
}
</script>

<?php include 'includes/admin_layout_end.php'; ?>
