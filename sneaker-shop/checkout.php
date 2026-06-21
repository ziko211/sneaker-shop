<?php
require_once 'includes/config.php';
$pageTitle = 'Checkout';
if (empty($_SESSION['cart'])) redirect(SITE_URL . '/cart.php');

$cartItems = []; $cartTotal = 0;
foreach ($_SESSION['cart'] as $cartKey => $entry) {
    if (is_array($entry)) {
        $pid = $entry['pid']; $qty = $entry['qty'];
        $cartSize = $entry['size'] ?? ''; $cartColor = $entry['color'] ?? '';
    } else {
        $pid = (int)$cartKey; $qty = (int)$entry; $cartSize = ''; $cartColor = '';
    }
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $pid); $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if ($p) {
        $p['cart_qty'] = $qty; $p['cart_size'] = $cartSize; $p['cart_color'] = $cartColor;
        $p['line_total'] = $p['price'] * $qty;
        $cartItems[] = $p; $cartTotal += $p['line_total'];
    }
}
$shipping = $cartTotal >= 300 ? 0 : 30;
$orderTotal = $cartTotal + $shipping;

$errors = []; $success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name           = trim($_POST['name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $address        = trim($_POST['address'] ?? '');
    $paymentMethod  = in_array($_POST['payment_method'] ?? '', ['card', 'cod']) ? $_POST['payment_method'] : 'card';
    if (empty($name))                               $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (empty($address))                            $errors[] = 'Shipping address is required.';

    // Validate stock for each cart item before attempting order
    foreach ($cartItems as $item) {
        if ($item['stock'] <= 0) {
            $errors[] = '"' . htmlspecialchars($item['name']) . '" is out of stock. Please remove it from your cart.';
        } elseif ($item['cart_qty'] > $item['stock']) {
            $errors[] = '"' . htmlspecialchars($item['name']) . '" only has ' . $item['stock'] . ' unit(s) available. You requested ' . $item['cart_qty'] . '. Please update your cart.';
        }
    }

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            // Re-check live stock inside transaction to prevent race conditions
            foreach ($cartItems as $item) {
                $liveStmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
                $liveStmt->bind_param("i", $item['id']);
                $liveStmt->execute();
                $liveStock = $liveStmt->get_result()->fetch_assoc()['stock'] ?? 0;
                if ($liveStock < $item['cart_qty']) {
                    throw new Exception('"' . htmlspecialchars($item['name']) . '" only has ' . $liveStock . ' unit(s) left. Please update your cart.');
                }
            }

            $userId = $_SESSION['user_id'] ?? null;
            $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_email, customer_address, total_price, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssds", $userId, $name, $email, $address, $orderTotal, $paymentMethod);
            $stmt->execute();
            $orderId = $stmt->insert_id;

            foreach ($cartItems as $item) {
                $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size, color) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt2->bind_param("iiidss", $orderId, $item['id'], $item['cart_qty'], $item['price'], $item['cart_size'], $item['cart_color']);
                $stmt2->execute();

                // Deduct purchased quantity from stock
                $deductStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $deductStmt->bind_param("ii", $item['cart_qty'], $item['id']);
                $deductStmt->execute();
            }

            $conn->commit();
            $_SESSION['cart'] = [];
            $success = true; $successOrderId = $orderId;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-header-title">Check<span>out</span></h1>
        <div class="page-header-bread">
            <a href="<?= SITE_URL ?>" data-i18n="nav.home">Home</a> &rsaquo;
            <a href="<?= SITE_URL ?>/cart.php" data-i18n="nav.cart">Cart</a> &rsaquo;
            <span data-i18n="checkout.title">Checkout</span>
        </div>
    </div>
</div>

<section class="checkout-page">
    <div class="container">

        <?php if ($success): ?>
        <div style="text-align:center;padding:80px 24px;">
            <div class="empty-state-icon" style="background:rgba(26,124,64,0.1);width:96px;height:96px;margin:0 auto 28px;">
                <i class="fa-solid fa-circle-check" style="font-size:40px;color:#1a7c40;"></i>
            </div>
            <h2 style="font-family:var(--font-head);font-size:48px;font-weight:900;text-transform:uppercase;margin-bottom:12px;"
                data-i18n="checkout.success.title">Order Placed!</h2>
            <p style="color:var(--mid);font-size:17px;max-width:480px;margin:0 auto 32px;"
               data-i18n="checkout.success.desc">
                Thank you! Your order has been confirmed.
            </p>
            <a href="index.php" class="btn-primary" data-i18n="checkout.success.btn">
                Continue Shopping <i class="fa-solid fa-arrow-right" style="margin-left:8px;font-size:13px;"></i>
            </a>
        </div>

        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach($errors as $e): ?>
            <div><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="checkout-grid">
            <div>
                <form method="POST" action="checkout.php">
                    <div class="checkout-card">
                        <h3 data-i18n="checkout.ship">Shipping Details</h3>
                        <div class="form-group">
                            <label data-i18n="checkout.name">Full Name *</label>
                            <input type="text" name="name"
                                value="<?= htmlspecialchars($_POST['name'] ?? ($_SESSION['user_name'] ?? '')) ?>"
                                data-i18n-placeholder="checkout.name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label data-i18n="checkout.email">Email Address *</label>
                            <input type="email" name="email"
                                value="<?= htmlspecialchars($_POST['email'] ?? ($_SESSION['user_email'] ?? '')) ?>"
                                placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label data-i18n="checkout.address">Shipping Address *</label>
                            <textarea name="address" rows="3"
                                data-i18n-placeholder="checkout.address"
                                placeholder="123 Street, City, State, ZIP" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h3 data-i18n="checkout.payment">Payment Method</h3>

                        <!-- Payment method selector -->
                        <div class="payment-methods">
                            <label class="payment-option <?= ($paymentMethod ?? 'card') === 'card' ? 'selected' : '' ?>">
                                <input type="radio" name="payment_method" value="card"
                                    <?= ($paymentMethod ?? 'card') === 'card' ? 'checked' : '' ?>>
                                <span class="payment-option-icon"><i class="fa-solid fa-credit-card"></i></span>
                                <span class="payment-option-label">Credit / Debit Card</span>
                            </label>
                            <label class="payment-option <?= ($paymentMethod ?? '') === 'cod' ? 'selected' : '' ?>">
                                <input type="radio" name="payment_method" value="cod"
                                    <?= ($paymentMethod ?? '') === 'cod' ? 'checked' : '' ?>>
                                <span class="payment-option-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                                <span class="payment-option-label">Cash on Delivery</span>
                            </label>
                        </div>

                        <!-- Card fields (hidden when COD selected) -->
                        <div id="card-fields">
                            <div class="form-group" style="margin-top:20px;">
                                <label data-i18n="checkout.card">Card Number</label>
                                <input type="text" placeholder="•••• •••• •••• ••••" maxlength="19">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                <div class="form-group">
                                    <label data-i18n="checkout.expiry">Expiry Date</label>
                                    <input type="text" placeholder="MM / YY" maxlength="7">
                                </div>
                                <div class="form-group">
                                    <label data-i18n="checkout.cvv">CVV</label>
                                    <input type="text" placeholder="•••" maxlength="4">
                                </div>
                            </div>
                            <div class="demo-payment-note">
                                <i class="fa-solid fa-lock"></i>
                                Demo mode — no real payment processed.
                            </div>
                        </div>

                        <!-- COD notice (hidden when Card selected) -->
                        <div id="cod-notice" style="display:none;">
                            <div class="cod-info-box">
                                <i class="fa-solid fa-truck-fast"></i>
                                <div>
                                    <strong>Pay when your order arrives.</strong>
                                    <p>Have the exact amount ready for the delivery person.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:18px;font-size:18px;">
                        <span data-i18n="btn.place">Place Order</span> — <?= formatPrice($orderTotal) ?>
                        <i class="fa-solid fa-arrow-right" style="margin-left:10px;font-size:14px;"></i>
                    </button>
                </form>
            </div>

            <!-- Order Review -->
            <div>
                <div class="checkout-card">
                    <h3 data-i18n="checkout.review">Order Review</h3>
                    <div class="order-review-list">
                        <?php foreach($cartItems as $item): ?>
                        <div class="order-review-item">
                            <img src="<?= htmlspecialchars(getPrimaryImage($item['image'])) ?>" alt="" class="order-review-img">
                            <div>
                                <div class="order-review-name"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="order-review-qty">
                                    <span data-i18n="checkout.qty">Qty</span>: <?= $item['cart_qty'] ?>
                                </div>
                            </div>
                            <div class="order-review-price"><?= formatPrice($item['line_total']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:14px;">
                            <span data-i18n="cart.subtotal">Subtotal</span><span><?= formatPrice($cartTotal) ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:14px;">
                            <span data-i18n="cart.shipping">Shipping</span>
                            <span><?= $shipping == 0 ? '<span style="color:#1a7c40;font-weight:700;" data-i18n="cart.free">Free</span>' : formatPrice($shipping) ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:16px 0 0;border-top:2px solid var(--dark);margin-top:8px;">
                            <span style="font-family:var(--font-head);font-size:20px;font-weight:900;" data-i18n="cart.order-total">Total</span>
                            <span style="font-family:var(--font-head);font-size:24px;font-weight:900;color:var(--primary);"><?= formatPrice($orderTotal) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
(function () {
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const cardFields = document.getElementById('card-fields');
    const codNotice  = document.getElementById('cod-notice');
    const options    = document.querySelectorAll('.payment-option');

    function update(val) {
        const isCard = val === 'card';
        cardFields.style.display = isCard ? '' : 'none';
        codNotice.style.display  = isCard ? 'none' : '';
        options.forEach(o => o.classList.toggle('selected', o.querySelector('input').value === val));
    }

    radios.forEach(r => r.addEventListener('change', () => update(r.value)));
    // Set initial state in case PHP pre-selected COD on validation failure
    const checked = document.querySelector('input[name="payment_method"]:checked');
    if (checked) update(checked.value);
})();
</script>
<?php include 'includes/footer.php'; ?>
