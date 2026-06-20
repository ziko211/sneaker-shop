<?php
require_once 'includes/admin_auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect(SITE_URL . '/admin/orders.php');

// Fetch order
$stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) redirect(SITE_URL . '/admin/orders.php');

// Fetch order items
$itemStmt = $conn->prepare("
    SELECT oi.*, p.name as product_name, p.image as product_image, p.category
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$itemStmt->bind_param("i", $id);
$itemStmt->execute();
$items = $itemStmt->get_result();

$adminTitle = 'Order #' . $id;

include 'includes/admin_layout.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div>
        <span class="status-badge status-<?= $order['status'] ?>" style="font-size:13px;padding:5px 14px;"><?= ucfirst($order['status']) ?></span>
    </div>
    <a href="orders.php" style="font-size:13px;color:var(--mid);"><i class="fa-solid fa-arrow-left" style="margin-right:6px;font-size:11px;"></i> Back to Orders</a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">
    <!-- Left -->
    <div>
        <!-- Order Items -->
        <div class="admin-card" style="margin-bottom:24px;">
            <div class="admin-card-header"><span class="admin-card-title">Order Items</span></div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Size / Color</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <img src="<?= htmlspecialchars($item['product_image']) ?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:6px;">
                                    <div style="font-weight:600;"><?= htmlspecialchars($item['product_name']) ?></div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($item['category']) ?></td>
                            <td>
                                <?php if (!empty($item['size']) || !empty($item['color'])): ?>
                                <div style="font-size:13px;">
                                    <?= !empty($item['size'])  ? htmlspecialchars($item['size'])  : '—' ?>
                                    /
                                    <?= !empty($item['color']) ? htmlspecialchars($item['color']) : '—' ?>
                                </div>
                                <?php else: ?>
                                <span style="color:var(--mid);">—</span>
                                <?php endif; ?>
                            </td>
                            <td>DH <?= number_format($item['price'],2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td style="font-family:var(--font-head);font-size:16px;font-weight:700;color:var(--primary);">
                                DH <?= number_format($item['price'] * $item['quantity'],2) ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Customer Details</span></div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div>
                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:var(--mid);font-weight:700;margin-bottom:6px;">Full Name</div>
                        <div style="font-weight:600;"><?= htmlspecialchars($order['customer_name']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:var(--mid);font-weight:700;margin-bottom:6px;">Email</div>
                        <div><a href="mailto:<?= htmlspecialchars($order['customer_email']) ?>" style="color:var(--primary);"><?= htmlspecialchars($order['customer_email']) ?></a></div>
                    </div>
                    <div style="grid-column:1/-1;">
                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:var(--mid);font-weight:700;margin-bottom:6px;">Shipping Address</div>
                        <div style="line-height:1.6;"><?= nl2br(htmlspecialchars($order['customer_address'])) ?></div>
                    </div>
                    <?php if ($order['user_id']): ?>
                    <div>
                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:var(--mid);font-weight:700;margin-bottom:6px;">Account</div>
                        <div>Registered user #<?= $order['user_id'] ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Order Summary + Status -->
    <div>
        <!-- Order Summary -->
        <div class="admin-card" style="margin-bottom:24px;">
            <div class="admin-card-header"><span class="admin-card-title">Summary</span></div>
            <div class="admin-card-body">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--off-white);font-size:14px;">
                    <span>Order ID</span><span style="font-weight:700;">#<?= $order['id'] ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--off-white);font-size:14px;">
                    <span>Placed</span><span><?= date('M d, Y g:i A', strtotime($order['created_at'])) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:16px 0 0;margin-top:8px;border-top:2px solid var(--dark);">
                    <span style="font-family:var(--font-head);font-size:18px;font-weight:900;">Total</span>
                    <span style="font-family:var(--font-head);font-size:22px;font-weight:900;color:var(--primary);">DH <?= number_format($order['total_price'],2) ?></span>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Update Status</span></div>
            <div class="admin-card-body">
                <form method="POST" action="update-order-status.php">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <input type="hidden" name="redirect" value="order-detail.php?id=<?= $order['id'] ?>">
                    <div class="form-group">
                        <label>Order Status</label>
                        <select name="status" style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:var(--radius);font-size:14px;outline:none;">
                            <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-admin-primary" style="width:100%;justify-content:center;">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_layout_end.php'; ?>
