<?php
require_once 'includes/admin_auth.php';
requireAdmin();
$adminTitle = 'Add Product';

$errors = [];
$success = false;
$uploadsDir = dirname(__DIR__) . '/uploads/products/';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $stock       = (int)($_POST['stock'] ?? 0);
    $sizes       = trim($_POST['sizes']  ?? 'US 6,US 7,US 8,US 9,US 10,US 11,US 12');

    if (empty($name))        $errors[] = 'Product name is required.';
    if ($price <= 0)         $errors[] = 'Valid price is required.';
    if (empty($category))    $errors[] = 'Category is required.';

    $images = [];
    $views = ['front', 'side', 'back'];
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($views as $view) {
        // PHP groups nested file inputs by property: $_FILES['product_images']['tmp_name']['front'].
        $file = isset($_FILES['product_images']['name'][$view]) ? [
            'name' => $_FILES['product_images']['name'][$view],
            'type' => $_FILES['product_images']['type'][$view],
            'tmp_name' => $_FILES['product_images']['tmp_name'][$view],
            'error' => $_FILES['product_images']['error'][$view],
            'size' => $_FILES['product_images']['size'][$view],
        ] : null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = ucfirst($view) . ' view image is required.';
            continue;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            $errors[] = ucfirst($view) . ' image could not be uploaded (maximum 5 MB).';
            continue;
        }
        $mime = $finfo->file($file['tmp_name']);
        if (!isset($allowed[$mime])) { $errors[] = ucfirst($view) . ' view must be JPG, PNG, or WEBP.'; continue; }
        $filename = 'product-' . $view . '-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        if (move_uploaded_file($file['tmp_name'], $uploadsDir . $filename)) {
            $images[] = SITE_URL . '/uploads/products/' . $filename;
        } else {
            $errors[] = 'Failed to save the ' . $view . ' image.';
        }
    }
    $image = implode(',', $images);

    if (empty($errors) && count($images) === 3) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image, description, category, stock, sizes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsssis", $name, $price, $image, $description, $category, $stock, $sizes);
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
            <form method="POST" action="add-product.php" class="admin-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="e.g. Air Velocity Pro" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label>Price (DH) *</label>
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
                        $cats = ['Running','Lifestyle','Basketball','Football','Performance'];
                        foreach($cats as $cat):
                            $sel = (($_POST['category'] ?? '') === $cat) ? 'selected' : '';
                        ?>
                        <option value="<?= $cat ?>" <?= $sel ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Product photos *</label>
                    <div style="font-size:12px;color:var(--mid);margin-bottom:12px;">Upload one clear sneaker photo for each view. Use JPG, PNG, or WEBP files up to 5 MB.</div>
                    <div class="product-view-slots">
                        <?php foreach (['front' => 'Front view', 'side' => 'Side view', 'back' => 'Back view'] as $view => $label): ?>
                        <label class="product-view-slot" for="image-<?= $view ?>">
                            <span class="view-preview" id="preview-<?= $view ?>"><i class="fa-regular fa-image"></i></span>
                            <strong><?= $label ?></strong><small>Click to choose a file</small>
                            <input type="file" id="image-<?= $view ?>" name="product_images[<?= $view ?>]" accept="image/jpeg,image/png,image/webp" required>
                        </label>
                        <?php endforeach; ?>
                    </div>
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
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn-admin-primary" style="padding:12px 32px;font-size:15px;">Save Product</button>
                    <a href="products.php" style="padding:12px 24px;background:var(--off-white);color:var(--dark);border-radius:var(--radius);font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Upload guide -->
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Photo Guide</span></div>
        <div class="admin-card-body">
            <ol style="padding-left:18px;margin:0;color:var(--mid);font-size:13px;line-height:1.8;"><li>Take or select three well-lit photos of the same sneaker.</li><li>Place each image in its matching Front, Side, or Back slot.</li><li>Check the previews, then click <strong>Save Product</strong>.</li></ol>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.product-view-slot input').forEach(function (input) {
    input.addEventListener('change', function () {
        const preview = document.getElementById('preview-' + this.id.replace('image-', ''));
        if (this.files[0]) preview.innerHTML = '<img src="' + URL.createObjectURL(this.files[0]) + '" alt="Selected view">';
    });
});
</script>

<?php include 'includes/admin_layout_end.php'; ?>
