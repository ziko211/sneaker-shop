<?php
require_once 'includes/config.php';
$pageTitle = 'Shop';

$category = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';
$sort     = isset($_GET['sort'])     ? $_GET['sort']                       : 'newest';
$search   = isset($_GET['search'])   ? sanitize($conn, $_GET['search'])    : '';
$maxPrice = isset($_GET['max_price']) ? max(50, min(500, (int)$_GET['max_price'])) : 500;

$where = ["stock > 0"]; $params = []; $types = '';
if ($category) { $where[] = "category = ?"; $params[] = $category; $types .= 's'; }
if ($search)   { $where[] = "(name LIKE ? OR description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $types .= 'ss'; }
$where[] = "price <= ?"; $params[] = $maxPrice; $types .= 'i';

$orderBy = match($sort) {
    'price_low'  => 'price ASC',
    'price_high' => 'price DESC',
    'name_az'    => 'name ASC',
    default      => 'created_at DESC',
};

$sql = "SELECT * FROM products";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY $orderBy";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
$total    = $products->num_rows;

$cats = $conn->query("SELECT DISTINCT category FROM products WHERE stock > 0 ORDER BY category");
include 'includes/header.php';
?>

<!-- Shop Header -->
<div class="shop-header">
    <div class="container">
        <div class="shop-header-inner">
            <div>
                <h1 class="shop-page-title" data-i18n="shop.title">Our <span>Store</span></h1>
                <div class="breadcrumb">
                    <a href="index.php" data-i18n="nav.home">Home</a> &rsaquo;
                    <span data-i18n="nav.shop">Shop</span>
                </div>
            </div>
            <form method="GET" action="shop.php" style="display:flex;gap:10px;align-items:center;">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    data-i18n-placeholder="shop.search"
                    placeholder="Search sneakers..."
                    style="padding:10px 18px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);color:white;border-radius:4px;font-size:14px;outline:none;width:240px;">
                <button type="submit" data-i18n="shop.search.btn"
                    style="background:var(--primary);color:white;border:none;padding:10px 22px;border-radius:4px;font-family:var(--font-head);font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:0.05em;cursor:pointer;">Search</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <div class="shop-layout">

        <!-- Sidebar -->
        <aside class="shop-sidebar">
            <form method="GET" action="shop.php">
                <?php if($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>

                <div class="filter-block">
                    <div class="filter-title" data-i18n="cat.title">Categories</div>
                    <div class="filter-list">
                        <div class="filter-item">
                            <input type="radio" name="category" id="cat_all" value="" <?= !$category?'checked':'' ?> onchange="this.form.submit()">
                            <label for="cat_all" data-i18n="shop.all-cats">All Categories</label>
                        </div>
                        <?php while($cat = $cats->fetch_assoc()): ?>
                        <div class="filter-item">
                            <input type="radio" name="category" id="cat_<?= $cat['category'] ?>"
                                value="<?= htmlspecialchars($cat['category']) ?>"
                                <?= $category===$cat['category']?'checked':'' ?>
                                onchange="this.form.submit()">
                            <label for="cat_<?= $cat['category'] ?>"><?= htmlspecialchars($cat['category']) ?></label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="filter-block">
                    <div class="filter-title" data-i18n="shop.max-price">Max Price</div>
                    <div class="filter-price">
                        <input type="range" id="priceRange" name="max_price" min="50" max="500" step="10"
                            value="<?= $maxPrice ?>"
                            oninput="document.getElementById('priceDisplay').textContent='DH 0 - DH '+this.value">
                        <div class="price-display" id="priceDisplay">DH 0 - DH <?= $maxPrice ?></div>
                    </div>
                    <button type="submit" data-i18n="shop.apply"
                        style="margin-top:12px;width:100%;background:var(--dark);color:white;border:none;font-family:var(--font-head);font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;padding:9px;border-radius:4px;cursor:pointer;">Apply Filter</button>
                </div>

                <div class="filter-block">
                    <div class="filter-title" data-i18n="shop.sort">Sort By</div>
                    <select name="sort" onchange="this.form.submit()" class="sort-select" style="width:100%;">
                        <option value="newest"     <?= $sort==='newest'?'selected':''?>>Newest First</option>
                        <option value="price_low"  <?= $sort==='price_low'?'selected':''?>>Price: Low to High</option>
                        <option value="price_high" <?= $sort==='price_high'?'selected':''?>>Price: High to Low</option>
                        <option value="name_az"    <?= $sort==='name_az'?'selected':''?>>Name: A to Z</option>
                    </select>
                </div>
            </form>
        </aside>

        <!-- Products -->
        <main class="shop-main">
            <div class="shop-toolbar">
                <span class="product-count">
                    <?= $total ?> <span data-i18n="shop.found">products found</span>
                    <?php if($category): ?>
                        <span data-i18n="shop.in">in</span> <strong><?= htmlspecialchars($category) ?></strong>
                    <?php endif; ?>
                    <?php if($search): ?>
                        <span data-i18n="shop.for">for</span> "<strong><?= htmlspecialchars($search) ?></strong>"
                    <?php endif; ?>
                </span>
                <?php if($category || $search): ?>
                <a href="shop.php" style="font-size:13px;color:var(--primary);font-weight:600;display:flex;align-items:center;gap:5px;text-decoration:none;" data-i18n="shop.clear">
                    <i class="fa-solid fa-xmark"></i> Clear Filters
                </a>
                <?php endif; ?>
            </div>

            <?php if ($total === 0): ?>
            <div class="cart-empty">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h2 data-i18n="shop.no-result">No Products Found</h2>
                <p  data-i18n="shop.no-desc">Try adjusting your filters or search terms.</p>
                <a href="shop.php" class="btn-primary" data-i18n="shop.browse">Browse All</a>
            </div>
            <?php else: ?>
            <div class="products-grid three-col">
                <?php while($p = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="<?= htmlspecialchars(getPrimaryImage($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                        <span class="product-badge"><?= htmlspecialchars($p['category']) ?></span>
                        <div class="product-actions">
                            <a href="product.php?id=<?= $p['id'] ?>" class="product-action-btn" title="Quick view">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <h3 class="product-name"><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                        <div class="product-footer">
                            <div class="product-price"><?= formatPrice($p['price']) ?></div>
                            <a href="product.php?id=<?= $p['id'] ?>" class="btn-add-cart">
                                <span class="atc-icons">
                                    <svg class="atc-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    <svg class="atc-item" viewBox="0 0 26 17" fill="currentColor" width="18" height="12"><path d="M2 14Q2 11.5 4.5 10.5L8.5 9 10.5 5Q12 2.5 14.5 2.5L19 2.5Q23 2.5 23.5 6.5L24 10Q24 13 21 14Z"/><rect x="1" y="14.5" width="24" height="3" rx="1.5"/></svg>
                                </span>
                                <span data-i18n="btn.add">Add to Cart</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
