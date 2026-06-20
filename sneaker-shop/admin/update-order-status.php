<?php
require_once 'includes/admin_auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status  = $_POST['status'] ?? '';
    $valid   = ['pending','processing','shipped','delivered','cancelled'];

    if ($orderId > 0 && in_array($status, $valid)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $orderId);
        $stmt->execute();
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Order #$orderId status updated to " . ucfirst($status) . "."];
    }

    $redirect = $_POST['redirect'] ?? 'orders.php';
    // Security: only allow redirects within admin
    if (!preg_match('/^[a-z0-9\-_.?=]+$/i', $redirect)) {
        $redirect = 'orders.php';
    }
    redirect(SITE_URL . '/admin/' . $redirect);
}

redirect(SITE_URL . '/admin/orders.php');
