<?php
require_once 'includes/admin_auth.php';
requireAdmin();
$adminTitle = 'Orders';

// Status filter
$status = isset($_GET['status']) ? $_GET['status'] : '';
$validStatuses = ['pending','processing','shipped','delivered','cancelled'];

$sql = "SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id";
$params = [];
$types = '';

if ($status && in_array($status, $validStatuses)) {
    $sql .= " WHERE o.status = ?";
    $params[] = $status;
    $types .= 's';
}
$sql .= " ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$orders = $stmt->get_result();

// Counts per status
$statusCounts = [];
foreach($validStatuses as $s) {
    $r = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status = '$s'")->fetch_assoc();
    $statusCounts[$s] = $r['c'];
}
$totalOrders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];

include 'includes/admin_layout.php';
?>

<!-- Flash -->
<?php if (isset($_SESSION['admin_flash'])): ?>
<div class="alert alert-<?= $_SESSION['admin_flash']['type'] ?>" style="margin-bottom:20px;">
    <?= $_SESSION['admin_flash']['msg'] ?>
</div>
<?php unset($_SESSION['admin_flash']); endif; ?>

<!-- Status Filters -->
<div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;">
    <a href="orders.php"
       style="padding:8px 18px;border-radius:20px;font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-decoration:none;
       background:<?= !$status?'var(--dark)':'var(--off-white)' ?>;color:<?= !$status?'white':'var(--mid)' ?>;">
        All (<?= $totalOrders ?>)
    </a>
    <?php foreach($validStatuses as $s): ?>
    <a href="orders.php?status=<?= $s ?>"
       style="padding:8px 18px;border-radius:20px;font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-decoration:none;
       background:<?= $status===$s?'var(--primary)':'var(--off-white)' ?>;color:<?= $status===$s?'white':'var(--mid)' ?>;">
        <?= ucfirst($s) ?> (<?= $statusCounts[$s] ?>)
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <span class="admin-card-title">
            <?= $status ? ucfirst($status) . ' Orders' : 'All Orders' ?>
        </span>
        <span style="font-size:13px;color:var(--mid);"><?= $orders->num_rows ?> orders</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders->num_rows === 0): ?>
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--mid);">No orders found.</td></tr>
                <?php else: ?>
                <?php while($o = $orders->fetch_assoc()):
                    // Count items
                    $itemCount = $conn->query("SELECT SUM(quantity) as t FROM order_items WHERE order_id = {$o['id']}")->fetch_assoc()['t'] ?? 0;
                ?>
                <tr>
                    <td style="font-family:var(--font-head);font-size:16px;font-weight:800;color:var(--primary);">#<?= $o['id'] ?></td>
                    <td>
                        <div style="font-weight:600;"><?= htmlspecialchars($o['customer_name']) ?></div>
                        <div style="font-size:12px;color:var(--mid);"><?= htmlspecialchars($o['customer_email']) ?></div>
                    </td>
                    <td><?= $itemCount ?> item<?= $itemCount != 1 ? 's' : '' ?></td>
                    <td style="font-family:var(--font-head);font-size:16px;font-weight:700;color:var(--dark);">DH <?= number_format($o['total_price'],2) ?></td>
                    <td>
                        <?php if (($o['payment_method'] ?? 'card') === 'cod'): ?>
                        <span class="status-badge" style="background:#fff8e6;color:#b8860b;">
                            <i class="fa-solid fa-money-bill-wave" style="margin-right:4px;"></i>COD
                        </span>
                        <?php else: ?>
                        <span class="status-badge" style="background:#e6f0ff;color:#1a5c8a;">
                            <i class="fa-solid fa-credit-card" style="margin-right:4px;"></i>Card
                        </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" action="update-order-status.php" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" onchange="this.form.submit()"
                                style="padding:5px 10px;border:1px solid var(--border);border-radius:4px;font-size:12px;font-weight:600;
                                background:<?= match($o['status']) {
                                    'pending'=>'#fff8e6','processing'=>'#e6f0ff','shipped'=>'#e6ffe8',
                                    'delivered'=>'#e6ffe8','cancelled'=>'#fff3f3', default=>'white'
                                } ?>">
                                <?php foreach($validStatuses as $vs): ?>
                                <option value="<?= $vs ?>" <?= $o['status']===$vs?'selected':'' ?>><?= ucfirst($vs) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td style="font-size:13px;color:var(--mid);white-space:nowrap;"><?= date('M d, Y<br>g:i A', strtotime($o['created_at'])) ?></td>
                    <td>
                        <a href="order-detail.php?id=<?= $o['id'] ?>" class="btn-sm btn-sm-view">
                            <i class="fa-regular fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin_layout_end.php'; ?>
