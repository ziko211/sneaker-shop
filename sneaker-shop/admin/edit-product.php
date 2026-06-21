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
$uploadsDir = dirname(__DIR__) . '/uploads/products/';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $existingImages = array_values(array_filter(array_map('trim', explode(',', $product['image']))));
    $imageViews = [
        'front' => $existingImages[0] ?? '',
        'side' => $existingImages[1] ?? '',
        'back' => $existingImages[2] ?? '',
    ];
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $stock       = (int)($_POST['stock'] ?? 0);
    $sizes       = trim($_POST['sizes']  ?? $product['sizes']  ?? '');

    if (empty($name))     $errors[] = 'Product name is required.';
    if ($price <= 0)      $errors[] = 'Valid price is required.';
    if (empty($category)) $errors[] = 'Category is required.';

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($imageViews as $view => $currentImage) {
        $file = isset($_FILES['product_images']['name'][$view]) ? [
            'tmp_name' => $_FILES['product_images']['tmp_name'][$view],
            'error' => $_FILES['product_images']['error'][$view],
            'size' => $_FILES['product_images']['size'][$view],
        ] : null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) continue;
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) { $errors[] = ucfirst($view) . ' image could not be uploaded.'; continue; }
        $mime = $finfo->file($file['tmp_name']);
        if (!isset($allowed[$mime])) { $errors[] = ucfirst($view) . ' view must be JPG, PNG, or WEBP.'; continue; }
        $filename = 'product-' . $view . '-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        if (move_uploaded_file($file['tmp_name'], $uploadsDir . $filename)) $imageViews[$view] = SITE_URL . '/uploads/products/' . $filename;
        else $errors[] = 'Failed to save the ' . $view . ' image.';
    }
    $image = implode(',', array_filter($imageViews));
    if (!$image) $errors[] = 'Upload at least a front-view image.';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, image=?, description=?, category=?, stock=?, sizes=? WHERE id=?");
        $stmt->bind_param("sdsssisi", $name, $price, $image, $description, $category, $stock, $sizes, $id);
        $stmt->execute();
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Product updated successfully!"];
        redirect(SITE_URL . '/admin/products.php');
    }

    // Update local var for display
    $product = [...$product, ...compact('name','price','image','description','category','stock','sizes')];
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
            <form method="POST" action="edit-product.php?id=<?= $id ?>" class="admin-form" enctype="multipart/form-data">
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
                        <?php $cats = ['Running','Lifestyle','Basketball','Football','Performance']; ?>
                        <?php foreach($cats as $cat): ?>
                        <option value="<?= $cat ?>" <?= $product['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Product photos</label>
                    <?php $editImages = array_values(array_filter(array_map('trim', explode(',', $product['image'])))); ?>
                    <div class="product-view-slots">
                        <?php foreach (['front' => 'Front view', 'side' => 'Side view', 'back' => 'Back view'] as $index => $label): $imageIndex = array_search($index, ['front','side','back']); $currentImage = $editImages[$imageIndex] ?? ''; ?>
                        <label class="product-view-slot" for="image-<?= $index ?>">
                            <span class="view-preview" id="preview-<?= $index ?>"><?php if ($currentImage): ?><img src="<?= htmlspecialchars($currentImage) ?>" alt="<?= $label ?>"><?php else: ?><i class="fa-regular fa-image"></i><?php endif; ?></span>
                            <strong><?= $label ?></strong><small>Click to replace this image</small>
                            <input type="file" id="image-<?= $index ?>" name="product_images[<?= $index ?>]" accept="image/jpeg,image/png,image/webp">
                        </label>
                        <?php endforeach; ?>
                    </div>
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
                <img id="imagePreview" src="<?= htmlspecialchars(getPrimaryImage($product['image'])) ?>" alt="Preview" style="width:100%;height:100%;object-fit:cover;">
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
document.querySelectorAll('.product-view-slot input').forEach(function (input) {
    input.addEventListener('change', function () {
        const preview = document.getElementById('preview-' + this.id.replace('image-', ''));
        if (this.files[0]) preview.innerHTML = '<img src="' + URL.createObjectURL(this.files[0]) + '" alt="Selected view">';
    });
});
</script>

<?php include 'includes/admin_layout_end.php'; ?>
