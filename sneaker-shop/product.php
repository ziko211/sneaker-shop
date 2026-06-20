<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { redirect(SITE_URL . '/shop.php'); }

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect(SITE_URL . '/shop.php');
}

$pageTitle = $product['name'];

$sizes  = array_values(array_filter(array_map('trim', explode(',', $product['sizes']  ?? ''))));
$colors = array_values(array_filter(array_map('trim', explode(',', $product['colors'] ?? ''))));

function colorToCSS($name) {
    $map = [
        'black'  => '#111111', 'white'  => '#f0f0f0', 'gray'   => '#888888',
        'grey'   => '#888888', 'red'    => '#e74c3c', 'blue'   => '#2980b9',
        'navy'   => '#001a5c', 'green'  => '#27ae60', 'yellow' => '#f1c40f',
        'orange' => '#e67e22', 'purple' => '#8e44ad', 'pink'   => '#e91e63',
        'brown'  => '#795548', 'beige'  => '#f5f0e8', 'tan'    => '#d2b48c',
        'gold'   => '#ffd700', 'silver' => '#c0c0c0',
    ];
    return $map[strtolower(trim($name))] ?? '#aaaaaa';
}

// Handle add to cart from this page
if (isset($_POST['add_to_cart'])) {
    if ($product['stock'] <= 0) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'This product is currently out of stock.'];
        redirect(SITE_URL . '/product.php?id=' . $id);
    }
    $size  = trim($_POST['size']  ?? '');
    $color = trim($_POST['color'] ?? '');
    if (!empty($sizes) && empty($size)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please select a size.'];
        redirect(SITE_URL . '/product.php?id=' . $id);
    }
    if (!empty($colors) && empty($color)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please select a color.'];
        redirect(SITE_URL . '/product.php?id=' . $id);
    }
    $qty     = max(1, min(99, (int)($_POST['quantity'] ?? 1)));
    $cartKey = $id . '|' . $size . '|' . $color;
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$cartKey] = ['pid' => $id, 'qty' => $qty, 'size' => $size, 'color' => $color];
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => htmlspecialchars($product['name']) . ' added to cart!'];
    redirect(SITE_URL . '/product.php?id=' . $id);
}

// Related products
$relStmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND stock > 0 LIMIT 4");
$relStmt->bind_param("si", $product['category'], $id);
$relStmt->execute();
$related = $relStmt->get_result();

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-header-title"><?= htmlspecialchars($product['name']) ?></h1>
        <div class="page-header-bread">
            <a href="<?= SITE_URL ?>">Home</a> &rsaquo;
            <a href="<?= SITE_URL ?>/shop.php">Shop</a> &rsaquo;
            <?= htmlspecialchars($product['name']) ?>
        </div>
    </div>
</div>

<section class="product-detail">
    <div class="container">

        <!-- Flash message -->
        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <?= $_SESSION['flash']['msg'] ?>
        </div>
        <?php unset($_SESSION['flash']); endif; ?>

        <div class="product-detail-grid">
            <!-- Gallery -->
            <div class="product-detail-gallery">
                <img
                    src="<?= htmlspecialchars($product['image']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                    class="product-main-img"
                    id="mainImage"
                >
                <!-- Thumbnail strip -->
                <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;">
                    <?php for($i=0;$i<3;$i++): ?>
                    <img src="<?= htmlspecialchars($product['image']) ?>"
                        alt="Thumbnail"
                        style="width:80px;height:80px;object-fit:cover;border-radius:6px;cursor:pointer;opacity:<?= $i===0?1:0.6 ?>;border:<?= $i===0?'2px solid var(--primary)':'2px solid transparent' ?>;transition:all 0.2s;"
                        onclick="document.getElementById('mainImage').src=this.src; document.querySelectorAll('.thumb-btn').forEach(t=>t.style.opacity='0.6'); this.style.opacity='1';"
                        class="thumb-btn"
                    >
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Info -->
            <div class="product-info">
                <div class="product-detail-category"><?= htmlspecialchars($product['category']) ?></div>
                <h1 class="product-detail-name"><?= htmlspecialchars($product['name']) ?></h1>
                <div class="product-detail-price"><?= formatPrice($product['price']) ?></div>

                <p class="product-detail-desc"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

                <div class="product-detail-divider"></div>

                <!-- Stock -->
                <?php if ($product['stock'] > 0): ?>
                <p style="font-size:14px;color:var(--mid);margin-bottom:20px;">
                    <span style="color:#1a7c40;font-weight:600;">
                        <i class="fa-solid fa-circle-check" style="color:#1a7c40;margin-right:4px;"></i>In Stock
                    </span> —
                    <?= $product['stock'] ?> units available
                </p>

                <form method="POST" action="product.php?id=<?= $id ?>">

                    <?php if (!empty($sizes)): ?>
                    <div class="size-selector">
                        <span class="selector-label">Size: <span id="selectedSizeLabel">select one</span></span>
                        <input type="hidden" name="size" id="sizeInput" value="">
                        <div class="size-options">
                            <?php foreach($sizes as $s): ?>
                            <button type="button" class="size-btn" data-size="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($colors)): ?>
                    <div class="color-selector">
                        <span class="selector-label">Color: <span id="selectedColorLabel">select one</span></span>
                        <input type="hidden" name="color" id="colorInput" value="">
                        <div class="color-options">
                            <?php foreach($colors as $c): ?>
                            <div class="color-swatch" data-color="<?= htmlspecialchars($c) ?>"
                                 style="background:<?= colorToCSS($c) ?>;"
                                 title="<?= htmlspecialchars($c) ?>"></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="qty-selector">
                        <label>Qty:</label>
                        <button type="button" class="qty-btn" data-action="decrease">
                            <i class="fa-solid fa-minus" style="font-size:10px;"></i>
                        </button>
                        <input type="number" name="quantity" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" class="qty-btn" data-action="increase">
                            <i class="fa-solid fa-plus" style="font-size:10px;"></i>
                        </button>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn-add-cart-lg">
                        <span class="atc-icons">
                            <svg class="atc-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            <svg class="atc-item" viewBox="0 0 26 17" fill="currentColor" width="22" height="14"><path d="M2 14Q2 11.5 4.5 10.5L8.5 9 10.5 5Q12 2.5 14.5 2.5L19 2.5Q23 2.5 23.5 6.5L24 10Q24 13 21 14Z"/><rect x="1" y="14.5" width="24" height="3" rx="1.5"/></svg>
                        </span>
                        Add to Cart
                    </button>
                </form>
                <?php else: ?>
                <p style="font-size:14px;color:var(--mid);margin-bottom:20px;">
                    <span style="color:#c0392b;font-weight:600;">
                        <i class="fa-solid fa-circle-xmark" style="color:#c0392b;margin-right:4px;"></i>Out of Stock
                    </span>
                </p>
                <div class="alert alert-error" style="margin-bottom:16px;">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>
                    This product is currently out of stock.
                </div>
                <?php endif; ?>

                <div class="product-detail-divider"></div>

                <!-- Tags -->
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <span style="background:var(--off-white);padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;"><?= htmlspecialchars($product['category']) ?></span>
                    <span style="background:var(--off-white);padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Authentic</span>
                    <span style="background:var(--off-white);padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Premium</span>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if ($related->num_rows > 0): ?>
        <div style="margin-top:80px;">
            <div class="section-header" style="text-align:left;margin-bottom:32px;">
                <span class="section-label">You Might Also Like</span>
                <h2 class="section-title">Related Products</h2>
            </div>
            <div class="products-grid">
                <?php while($rp = $related->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="<?= htmlspecialchars($rp['image']) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" loading="lazy">
                        <span class="product-badge"><?= htmlspecialchars($rp['category']) ?></span>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category"><?= htmlspecialchars($rp['category']) ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($rp['name']) ?></h3>
                        <div class="product-footer">
                            <div class="product-price"><?= formatPrice($rp['price']) ?></div>
                            <a href="product.php?id=<?= $rp['id'] ?>" class="btn-add-cart">View</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
(function () {
    document.querySelectorAll('.size-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.size-btn').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            document.getElementById('sizeInput').value = this.dataset.size;
            document.getElementById('selectedSizeLabel').textContent = this.dataset.size;
        });
    });
    document.querySelectorAll('.color-swatch').forEach(function (sw) {
        sw.addEventListener('click', function () {
            document.querySelectorAll('.color-swatch').forEach(function (s) { s.classList.remove('active'); });
            this.classList.add('active');
            document.getElementById('colorInput').value = this.dataset.color;
            document.getElementById('selectedColorLabel').textContent = this.dataset.color;
        });
    });
})();
</script>
<?php include 'includes/footer.php'; ?>
