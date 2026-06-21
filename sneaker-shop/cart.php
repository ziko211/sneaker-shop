<?php
require_once 'includes/config.php';
$pageTitle = 'Cart';

$action = $_GET['action'] ?? '';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($action === 'remove') {
    $cartKey = $_GET['key'] ?? '';
    if ($cartKey !== '' && isset($_SESSION['cart'][$cartKey])) {
        unset($_SESSION['cart'][$cartKey]);
        $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Item removed from cart.'];
    }
    redirect(SITE_URL . '/cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $cartKey => $qty) {
            $qty = (int)$qty;
            if (!isset($_SESSION['cart'][$cartKey])) continue;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$cartKey]);
            } else {
                $entry = $_SESSION['cart'][$cartKey];
                $pid   = is_array($entry) ? $entry['pid'] : (int)$cartKey;
                $stockStmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
                $stockStmt->bind_param("i", $pid);
                $stockStmt->execute();
                $stockRow = $stockStmt->get_result()->fetch_assoc();
                $maxStock = $stockRow ? (int)$stockRow['stock'] : 0;
                if ($maxStock > 0) {
                    if (is_array($entry)) {
                        $_SESSION['cart'][$cartKey]['qty'] = min($qty, $maxStock);
                    } else {
                        $_SESSION['cart'][$cartKey] = min($qty, $maxStock);
                    }
                } else {
                    unset($_SESSION['cart'][$cartKey]);
                }
            }
        }
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Cart updated!'];
    redirect(SITE_URL . '/cart.php');
}

$cartItems = []; $cartTotal = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cartKey => $entry) {
        // Support both new array format and legacy int format
        if (is_array($entry)) {
            $pid   = $entry['pid'];
            $qty   = $entry['qty'];
            $size  = $entry['size']  ?? '';
            $color = $entry['color'] ?? '';
        } else {
            $pid   = (int)$cartKey;
            $qty   = (int)$entry;
            $size  = '';
            $color = '';
        }
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $pid); $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if ($product) {
            $product['cart_key']   = $cartKey;
            $product['cart_qty']   = $qty;
            $product['cart_size']  = $size;
            $product['cart_color'] = $color;
            $product['line_total'] = $product['price'] * $qty;
            $cartItems[] = $product;
            $cartTotal  += $product['line_total'];
        }
    }
}
$shipping   = $cartTotal >= 300 ? 0 : 30;
$orderTotal = $cartTotal + $shipping;

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-header-title">
            <span data-i18n="nav.cart">Your</span> <span style="color:var(--primary)">Cart</span>
        </h1>
        <div class="page-header-bread">
            <a href="<?= SITE_URL ?>" data-i18n="nav.home">Home</a> &rsaquo;
            <span data-i18n="nav.cart">Cart</span>
        </div>
    </div>
</div>

<section class="cart-page">
    <div class="container">

        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['msg'] ?></div>
        <?php unset($_SESSION['flash']); endif; ?>

        <?php if (empty($cartItems)): ?>
        <div class="cart-empty">
            <div class="empty-state-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h2 data-i18n="cart.empty.title">Your Cart is Empty</h2>
            <p  data-i18n="cart.empty.desc">Looks like you haven't added anything yet. Start shopping!</p>
            <a href="shop.php" class="btn-primary" data-i18n="btn.shop.now">Shop Now</a>
        </div>

        <?php else: ?>
        <div class="cart-grid">
            <div>
                <form method="POST" action="cart.php" id="cartUpdateForm">
                    <div class="cart-table-wrapper">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th data-i18n="cart.product">Product</th>
                                    <th data-i18n="cart.price">Price</th>
                                    <th data-i18n="cart.qty">Quantity</th>
                                    <th data-i18n="cart.total">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cartItems as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:16px;">
                                            <img src="<?= htmlspecialchars(getPrimaryImage($item['image'])) ?>" alt="" class="cart-item-img">
                                            <div>
                                                <div class="cart-item-name">
                                                    <a href="product.php?id=<?= $item['id'] ?>" style="color:inherit;"><?= htmlspecialchars($item['name']) ?></a>
                                                </div>
                                                <div class="cart-item-cat"><?= htmlspecialchars($item['category']) ?></div>
                                                <?php if (!empty($item['cart_size']) || !empty($item['cart_color'])): ?>
                                                <div style="font-size:12px;color:var(--mid);margin-top:3px;">
                                                    <?php if (!empty($item['cart_size'])): ?><span>Size: <?= htmlspecialchars($item['cart_size']) ?></span><?php endif; ?>
                                                    <?php if (!empty($item['cart_size']) && !empty($item['cart_color'])): ?> &nbsp;&bull;&nbsp; <?php endif; ?>
                                                    <?php if (!empty($item['cart_color'])): ?><span>Color: <?= htmlspecialchars($item['cart_color']) ?></span><?php endif; ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= formatPrice($item['price']) ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?= htmlspecialchars($item['cart_key']) ?>]"
                                            value="<?= $item['cart_qty'] ?>" min="0" max="<?= $item['stock'] ?>" class="cart-qty-input">
                                        <?php if ($item['cart_qty'] > $item['stock']): ?>
                                        <div style="font-size:12px;color:#e74c3c;margin-top:4px;">Only <?= $item['stock'] ?> available</div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-family:var(--font-head);font-size:18px;font-weight:700;color:var(--primary);"><?= formatPrice($item['line_total']) ?></td>
                                    <td>
                                        <a href="cart.php?action=remove&key=<?= urlencode($item['cart_key']) ?>" class="btn-remove" title="Remove">
                                            <i class="fa-solid fa-xmark"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;">
                        <a href="shop.php" style="font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--mid);">
                            &larr; <span data-i18n="btn.continue">Continue Shopping</span>
                        </a>
                        <button type="submit" name="update_cart" class="cart-update-btn" data-i18n="btn.update">Update Cart</button>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div class="cart-summary">
                <div class="cart-summary-title" data-i18n="cart.summary">Order Summary</div>
                <div class="summary-row">
                    <span data-i18n="cart.subtotal">Subtotal</span>
                    <span><?= formatPrice($cartTotal) ?></span>
                </div>
                <div class="summary-row">
                    <span data-i18n="cart.shipping">Shipping</span>
                    <span><?= $shipping == 0
                        ? '<span style="color:#4ade80;" data-i18n="cart.free">Free</span>'
                        : formatPrice($shipping) ?></span>
                </div>
                <?php if ($cartTotal < 300): ?>
                <div style="font-size:12px;color:rgba(255,255,255,0.5);padding:8px 0;">
                    <?= formatPrice(300 - $cartTotal) ?> <span data-i18n="cart.free-ship-hint">more for free shipping!</span>
                </div>
                <?php endif; ?>
                <div class="summary-row total">
                    <span data-i18n="cart.order-total">Total</span>
                    <span><?= formatPrice($orderTotal) ?></span>
                </div>
                <?php if (isLoggedIn()): ?>
                <a href="checkout.php" class="btn-checkout" data-i18n="btn.checkout">
                    Proceed to Checkout <i class="fa-solid fa-arrow-right" style="margin-left:6px;font-size:12px;"></i>
                </a>
                <?php else: ?>
                <button type="button" class="btn-checkout" onclick="document.getElementById('authModal').style.display='flex'">
                    Proceed to Checkout <i class="fa-solid fa-arrow-right" style="margin-left:6px;font-size:12px;"></i>
                </button>
                <?php endif; ?>
                <div style="margin-top:20px;text-align:center;">
                    <div style="font-size:12px;color:rgba(255,255,255,0.4);margin-bottom:10px;" data-i18n="cart.secure">Secure Payment</div>
                    <div class="payment-icons">
                        <i class="fa-brands fa-cc-visa"       title="Visa"></i>
                        <i class="fa-brands fa-cc-mastercard" title="Mastercard"></i>
                        <i class="fa-brands fa-cc-paypal"     title="PayPal"></i>
                        <i class="fa-solid fa-lock"           title="SSL Secure"></i>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('cartUpdateForm');
    if (!form) return;
    const submitButton = form.querySelector('button[name="update_cart"]');
    let timer;
    const updateCart = function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            // requestSubmit keeps the update_cart button name in the POST data.
            form.requestSubmit(submitButton);
        }, 450);
    };
    form.querySelectorAll('.cart-qty-input').forEach(function (input) {
        input.addEventListener('input', updateCart);
        input.addEventListener('change', updateCart);
    });
});
</script>

<?php if (!isLoggedIn()): ?>

<style>
/* ── Auth Modal Sliding Panel ── */
#authModal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.78);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.am-wrap {
    position: relative;
    width: 740px;
    max-width: 100%;
    min-height: 480px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 24px 80px rgba(0,0,0,0.4);
    overflow: hidden;
}
html.dark-mode .am-wrap { background: #1a1a1a; }

/* close btn */
.am-close {
    position: absolute;
    top: 14px; right: 16px;
    background: none; border: none;
    font-size: 20px; cursor: pointer;
    color: #aaa; z-index: 300;
    line-height: 1; transition: color .2s;
}
.am-close:hover { color: var(--primary); }

/* form panels */
.am-form-container {
    position: absolute;
    top: 0; height: 100%;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.6s ease-in-out;
}
.am-signin { left: 0; width: 50%; z-index: 2; }
.am-signup { left: 0; width: 50%; opacity: 0; z-index: 1; }

.am-wrap.rpa .am-signin { transform: translateX(100%); }
.am-wrap.rpa .am-signup {
    transform: translateX(100%);
    opacity: 1; z-index: 5;
    animation: amShow 0.6s;
}
@keyframes amShow {
    0%,49.99% { opacity:0; z-index:1; }
    50%,100%  { opacity:1; z-index:5; }
}

/* form box */
.am-box {
    background: #fff;
    display: flex; flex-direction: column; align-items: center;
    padding: 44px 36px; width: 100%; text-align: center;
}
html.dark-mode .am-box { background: #1a1a1a; }

.am-logo {
    font-family: var(--font-head);
    font-size: 20px; font-weight: 900;
    text-transform: uppercase; color: var(--dark);
    text-decoration: none;
    display: flex; align-items: center; gap: 5px;
    margin-bottom: 16px;
}
.am-logo span { color: var(--primary); }

.am-box h2 {
    font-family: var(--font-head);
    font-size: 26px; font-weight: 900;
    text-transform: uppercase; color: var(--dark);
    margin-bottom: 4px;
}
.am-box p { font-size: 13px; color: var(--mid); margin-bottom: 18px; }

.am-box input {
    background: var(--off-white);
    border: 1.5px solid transparent;
    padding: 11px 15px; margin: 5px 0; width: 100%;
    border-radius: 10px;
    font-family: var(--font-body); font-size: 14px;
    color: var(--dark); outline: none;
    transition: border-color .2s, box-shadow .2s;
}
html.dark-mode .am-box input { background: #111; color: #f0f0f0; }
html.dark-mode .am-box input::placeholder { color: #555; }
.am-box input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(255,60,0,0.12);
}
.am-box input::placeholder { color: #aaa; }

.am-btn {
    font-family: var(--font-head);
    font-size: 15px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .08em;
    padding: 12px 36px; border-radius: 30px;
    border: 2px solid var(--primary);
    background: var(--primary); color: #fff;
    cursor: pointer; margin-top: 16px; width: 100%;
    transition: all .2s;
}
.am-btn:hover {
    background: var(--primary-dk);
    border-color: var(--primary-dk);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,60,0,0.3);
}

.am-error {
    background: #fff3f3; border: 1px solid #ffcccc;
    border-radius: 8px; padding: 9px 13px;
    margin-bottom: 10px; width: 100%;
    text-align: left; font-size: 13px; color: #cc2e00;
}
html.dark-mode .am-error { background:#2a1010; border-color:#5a2020; color:#ff6b6b; }

/* overlay */
.am-overlay-wrap {
    position: absolute; top: 0; left: 50%;
    width: 50%; height: 100%;
    overflow: hidden;
    transition: transform 0.6s ease-in-out;
    z-index: 100;
}
.am-wrap.rpa .am-overlay-wrap { transform: translateX(-100%); }

.am-overlay {
    background: linear-gradient(135deg, #cc2e00, var(--primary));
    color: #fff;
    position: relative; left: -100%;
    height: 100%; width: 200%;
    transform: translateX(0);
    transition: transform 0.6s ease-in-out;
}
.am-wrap.rpa .am-overlay { transform: translateX(50%); }

.am-ov-panel {
    position: absolute;
    display: flex; align-items: center; justify-content: center;
    flex-direction: column;
    padding: 0 30px; text-align: center;
    top: 0; height: 100%; width: 50%;
    transition: transform 0.6s ease-in-out;
}
.am-ov-panel h3 {
    font-family: var(--font-head);
    font-size: 26px; font-weight: 900;
    text-transform: uppercase; color: #fff; margin-bottom: 10px;
}
.am-ov-panel p { color: rgba(255,255,255,.82); font-size: 13px; margin-bottom: 22px; line-height: 1.6; }

.am-ov-logo {
    font-family: var(--font-head); font-size: 18px;
    font-weight: 900; text-transform: uppercase;
    color: rgba(255,255,255,.85); margin-bottom: 28px; letter-spacing: .04em;
}

.am-ov-left  { transform: translateX(-20%); }
.am-wrap.rpa .am-ov-left { transform: translateX(0); }
.am-ov-right { right: 0; transform: translateX(0); }
.am-wrap.rpa .am-ov-right { transform: translateX(20%); }

.am-ghost {
    font-family: var(--font-head);
    font-size: 14px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .08em;
    padding: 10px 32px; border-radius: 30px;
    border: 2px solid rgba(255,255,255,.8);
    background: transparent; color: #fff;
    cursor: pointer; transition: all .2s;
}
.am-ghost:hover { background: rgba(255,255,255,.15); border-color:#fff; }

/* mobile */
@media (max-width: 580px) {
    .am-overlay-wrap { display: none; }
    .am-form-container { position: relative !important; width: 100% !important; transform: none !important; opacity: 1 !important; z-index: auto !important; }
    .am-signup { display: none; }
    .am-wrap.rpa .am-signin { display: none; transform: none; }
    .am-wrap.rpa .am-signup { display: flex; transform: none; animation: none; }
    .am-box { padding: 36px 20px; }
}
</style>

<!-- Auth Modal -->
<div id="authModal">
    <div class="am-wrap" id="amContainer">

        <!-- Close -->
        <button class="am-close" onclick="closeAuthModal()">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Sign Up panel -->
        <div class="am-form-container am-signup">
            <div class="am-box">
                <a href="<?= SITE_URL ?>" class="am-logo">&#9679; SNEAKER<span>SHOP</span></a>
                <h2>Create Account</h2>
                <p>Join and proceed to checkout</p>

                <form method="POST" action="<?= SITE_URL ?>/auth/auth.php" style="width:100%;">
                    <input type="hidden" name="action"   value="register">
                    <input type="hidden" name="redirect" value="<?= SITE_URL ?>/checkout.php">
                    <input type="text"     name="name"             placeholder="Full Name"           required>
                    <input type="email"    name="email"            placeholder="Email Address"       required>
                    <input type="password" name="password"         placeholder="Password (min 6)"    required>
                    <input type="password" name="confirm_password" placeholder="Confirm Password"    required>
                    <button type="submit" class="am-btn">
                        Create Account &amp; Checkout
                    </button>
                </form>
            </div>
        </div>

        <!-- Sign In panel -->
        <div class="am-form-container am-signin">
            <div class="am-box">
                <a href="<?= SITE_URL ?>" class="am-logo">&#9679; SNEAKER<span>SHOP</span></a>
                <h2>Sign In to Continue</h2>
                <p>You need an account to proceed to checkout.</p>

                <form method="POST" action="<?= SITE_URL ?>/auth/auth.php" style="width:100%;">
                    <input type="hidden" name="action"   value="login">
                    <input type="hidden" name="redirect" value="<?= SITE_URL ?>/checkout.php">
                    <input type="email"    name="email"    placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password"      required>
                    <button type="submit" class="am-btn">
                        Sign In &amp; Checkout <i class="fa-solid fa-arrow-right" style="margin-left:6px;font-size:12px;"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Overlay -->
        <div class="am-overlay-wrap">
            <div class="am-overlay">
                <!-- Left: shown when signup active -->
                <div class="am-ov-panel am-ov-left">
                    <div class="am-ov-logo">&#9679; SNEAKERSHOP</div>
                    <h3>Welcome Back!</h3>
                    <p>Already have an account?<br>Sign in to checkout.</p>
                    <button class="am-ghost" id="amSignInBtn">Sign In</button>
                </div>
                <!-- Right: shown when signin active -->
                <div class="am-ov-panel am-ov-right">
                    <div class="am-ov-logo">&#9679; SNEAKERSHOP</div>
                    <h3>Hello, Friend!</h3>
                    <p>New here? Create a free account<br>and start shopping.</p>
                    <button class="am-ghost" id="amSignUpBtn">Sign Up</button>
                </div>
            </div>
        </div>

    </div><!-- /.am-wrap -->
</div><!-- /#authModal -->

<script>
function closeAuthModal() {
    document.getElementById('authModal').style.display = 'none';
}

document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target === this) closeAuthModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAuthModal();
});

document.getElementById('amSignUpBtn').addEventListener('click', function() {
    document.getElementById('amContainer').classList.add('rpa');
});
document.getElementById('amSignInBtn').addEventListener('click', function() {
    document.getElementById('amContainer').classList.remove('rpa');
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
