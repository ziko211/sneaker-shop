<?php
require_once 'includes/admin_auth.php';
requireAdmin();
$adminTitle = 'Products';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $delId);
    $stmt->execute();
    $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => 'Product deleted successfully.'];
    redirect(SITE_URL . '/admin/products.php');
}

// Search/filter
$search      = isset($_GET['search'])   ? sanitize($conn, $_GET['search'])   : '';
$category    = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';
$validFilters = ['low_stock', 'out_of_stock'];
$stockFilter  = (isset($_GET['filter']) && in_array($_GET['filter'], $validFilters)) ? $_GET['filter'] : '';

$sql = "SELECT * FROM products";
$params = [];
$types = '';
$where = [];

if ($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}
if ($category) {
    $where[] = "category = ?";
    $params[] = $category;
    $types .= 's';
}
if ($stockFilter === 'low_stock') {
    $where[] = "(stock > 0 AND stock <= 5)";
} elseif ($stockFilter === 'out_of_stock') {
    $where[] = "stock = 0";
}
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();

$categories    = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
$lowStockCount  = $conn->query("SELECT COUNT(*) as c FROM products WHERE stock > 0 AND stock <= 5")->fetch_assoc()['c'];
$outOfStockCount = $conn->query("SELECT COUNT(*) as c FROM products WHERE stock = 0")->fetch_assoc()['c'];

include 'includes/admin_layout.php';
?>

<!-- Flash message -->
<?php if (isset($_SESSION['admin_flash'])): ?>
<div class="alert alert-<?= $_SESSION['admin_flash']['type'] ?>" style="margin-bottom:20px;">
    <?= $_SESSION['admin_flash']['msg'] ?>
</div>
<?php unset($_SESSION['admin_flash']); endif; ?>

<!-- Low stock alert banner -->
<?php if ($outOfStockCount > 0 || $lowStockCount > 0): ?>
<div style="background:#fff8f0;border:1px solid #f59e0b;border-left:5px solid #f59e0b;border-radius:8px;padding:16px 20px;margin-bottom:20px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
        <i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;font-size:20px;"></i>
        <span style="font-weight:700;font-size:15px;color:#92400e;">Stock Alert</span>
    </div>
    <?php if ($outOfStockCount > 0): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px solid #fde68a;">
        <div style="font-size:14px;color:#7f1d1d;">
            <i class="fa-solid fa-circle-xmark" style="color:#ef4444;margin-right:6px;"></i>
            <strong><?= $outOfStockCount ?></strong> product(s) are completely <strong>out of stock</strong> and hidden from the public store.
        </div>
        <?php if ($stockFilter !== 'out_of_stock'): ?>
        <a href="products.php?filter=out_of_stock" style="background:#ef4444;color:#fff;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;flex-shrink:0;">
            <i class="fa-solid fa-arrow-right" style="margin-right:4px;"></i> View
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ($lowStockCount > 0): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px solid #fde68a;">
        <div style="font-size:14px;color:#78350f;">
            <i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;margin-right:6px;"></i>
            <strong><?= $lowStockCount ?></strong> product(s) have <strong>low stock</strong> (5 units or fewer). Restock soon.
        </div>
        <?php if ($stockFilter !== 'low_stock'): ?>
        <a href="products.php?filter=low_stock" style="background:#f59e0b;color:#fff;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;flex-shrink:0;">
            <i class="fa-solid fa-arrow-right" style="margin-right:4px;"></i> View
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <?php if ($stockFilter === 'low_stock'): ?>
            <span class="admin-card-title">&#x1F6A8; Low Stock Products (<?= $products->num_rows ?>)</span>
        <?php elseif ($stockFilter === 'out_of_stock'): ?>
            <span class="admin-card-title">&#x274C; Out of Stock Products (<?= $products->num_rows ?>)</span>
        <?php else: ?>
            <span class="admin-card-title">All Products (<?= $products->num_rows ?>)</span>
        <?php endif; ?>
        <div style="display:flex;gap:8px;align-items:center;">
            <?php if ($stockFilter === 'low_stock'): ?>
            <a href="products.php" style="background:var(--off-white);color:var(--dark);padding:8px 14px;border-radius:var(--radius);font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px;">
                <i class="fa-solid fa-xmark" style="font-size:11px;"></i> Show All Products
            </a>
            <?php endif; ?>
            <a href="add-product.php" class="btn-admin-primary">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div style="padding:16px 24px;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
        <form method="GET" action="products.php" style="display:flex;gap:10px;flex-wrap:wrap;flex:1;">
            <?php if ($stockFilter): ?><input type="hidden" name="filter" value="<?= htmlspecialchars($stockFilter) ?>"><?php endif; ?>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                placeholder="Search products..."
                style="padding:8px 14px;border:1px solid var(--border);border-radius:var(--radius);font-size:14px;outline:none;flex:1;min-width:180px;">
            <select name="category" onchange="this.form.submit()"
                style="padding:8px 14px;border:1px solid var(--border);border-radius:var(--radius);font-size:14px;outline:none;">
                <option value="">All Categories</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn-admin-primary" style="padding:8px 18px;">Search</button>
            <?php if ($search || $category): ?>
            <a href="products.php<?= $stockFilter ? '?filter=' . htmlspecialchars($stockFilter) : '' ?>" style="padding:8px 14px;font-size:13px;color:var(--mid);display:flex;align-items:center;gap:5px;text-decoration:none;">
                <i class="fa-solid fa-xmark" style="font-size:11px;"></i> Clear
            </a>
            <?php endif; ?>
        </form>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products->num_rows === 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--mid);">No products found.</td>
                </tr>
                <?php else: ?>
                <?php while($p = $products->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight:700;color:var(--mid);">#<?= $p['id'] ?></td>
                    <td><img src="<?= htmlspecialchars(getPrimaryImage($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></td>
                    <td>
                        <div style="font-weight:600;"><?= htmlspecialchars($p['name']) ?></div>
                        <div style="font-size:12px;color:var(--mid);max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($p['description']) ?></div>
                    </td>
                    <td><span class="status-badge status-processing"><?= htmlspecialchars($p['category']) ?></span></td>
                    <td style="font-family:var(--font-head);font-size:16px;font-weight:700;color:var(--primary);">DH <?= number_format($p['price'],2) ?></td>
                    <td>
                        <?php if ($p['stock'] <= 0): ?>
                            <span class="status-badge status-cancelled">Out of Stock</span>
                        <?php elseif ($p['stock'] <= 5): ?>
                            <span class="status-badge status-pending">&#x1F6A8; Low Stock (<?= $p['stock'] ?>)</span>
                        <?php else: ?>
                            <span class="status-badge status-delivered">In Stock (<?= $p['stock'] ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="<?= SITE_URL ?>/product.php?id=<?= $p['id'] ?>" target="_blank" class="btn-sm btn-sm-view">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn-sm btn-sm-edit">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <a href="products.php?delete=<?= $p['id'] ?>" class="btn-sm btn-sm-delete"
                               data-confirm="Delete '<?= htmlspecialchars(addslashes($p['name'])) ?>'? This cannot be undone.">
                               <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin_layout_end.php'; ?>
