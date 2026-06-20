<?php
require_once 'includes/config.php';
$pageTitle = 'Home';
$featured = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC LIMIT 8");
include 'includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <span class="hero-badge" data-i18n="hero.badge">New Arrivals 2025</span>
                <h1 class="hero-title">
                    <span data-i18n="hero.title1">Step Into</span><br>
                    <em data-i18n="hero.title2">Your</em><br>
                    <span data-i18n="hero.title3">Game</span>
                </h1>
                <p class="hero-subtitle" data-i18n="hero.subtitle">
                    Premium sneakers for every lifestyle. From track to street, find your perfect pair from our curated
                    collection of elite footwear.
                </p>
                <div class="hero-cta">
                    <a href="shop.php" class="btn-primary">
                        <span data-i18n="hero.cta.shop">Shop Now</span>
                        <i class="fa-solid fa-arrow-right" style="margin-left:8px;font-size:13px;"></i>
                    </a>
                    <a href="#featured" class="btn-secondary" data-i18n="hero.cta.view">View Collection</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-num">500+</div>
                        <div class="hero-stat-label" data-i18n="hero.stat1">Styles</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">50K+</div>
                        <div class="hero-stat-label" data-i18n="hero.stat2">Customers</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">4.9</div>
                        <div class="hero-stat-label" data-i18n="hero.stat3">
                            <i class="fa-solid fa-star"
                                style="color:var(--primary);font-size:11px;margin-right:2px;"></i>Rating
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=85" alt="Featured Sneaker"
                    class="hero-shoe-img" loading="eager">
            </div>
        </div>
    </div>
</section>

<!-- ============ FEATURES BAR ============ -->
<section class="features-bar">
    <div class="container">
        <div class="features-grid">

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div class="feature-text">
                    <h4 data-i18n="feat.shipping.title">Free Shipping</h4>
                    <p data-i18n="feat.shipping.desc">On all orders over DH 100</p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fa-solid fa-rotate-left"></i>
                </div>
                <div class="feature-text">
                    <h4 data-i18n="feat.returns.title">Easy Returns</h4>
                    <p data-i18n="feat.returns.desc">30-day return policy</p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div class="feature-text">
                    <h4 data-i18n="feat.secure.title">Secure Payment</h4>
                    <p data-i18n="feat.secure.desc">100% secure checkout</p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div class="feature-text">
                    <h4 data-i18n="feat.support.title">24/7 Support</h4>
                    <p data-i18n="feat.support.desc">Always here to help</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============ CATEGORIES ============ -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label" data-i18n="cat.label">Browse By</span>
            <h2 class="section-title" data-i18n="cat.title">Shop Categories</h2>
        </div>
        <div class="categories-grid">

            <a href="shop.php?category=Running" class="category-card">
                <div class="category-icon">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <div class="category-name" data-i18n="cat.running">Running</div>
                <div class="category-count" data-i18n="cat.perf-gear">Performance gear</div>
            </a>

            <a href="shop.php?category=Lifestyle" class="category-card">
                <div class="category-icon">
                    <i class="fa-solid fa-shoe-prints"></i>
                </div>
                <div class="category-name" data-i18n="cat.lifestyle">Lifestyle</div>
                <div class="category-count" data-i18n="cat.everyday">Everyday style</div>
            </a>

            <a href="shop.php?category=Basketball" class="category-card">
                <div class="category-icon">
                    <i class="fa-solid fa-basketball"></i>
                </div>
                <div class="category-name" data-i18n="cat.basketball">Basketball</div>
                <div class="category-count" data-i18n="cat.court">Court ready</div>
            </a>

            <a href="shop.php?category=Retro" class="category-card">
                <div class="category-icon">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="category-name" data-i18n="cat.retro">Retro</div>
                <div class="category-count" data-i18n="cat.classic">Classic styles</div>
            </a>

        </div>
    </div>
</section>

<!-- ============ FEATURED PRODUCTS ============ -->
<section class="section section-alt" id="featured">
    <div class="container">
        <div class="section-header">
            <span class="section-label" data-i18n="feat-prod.label">Hand Picked</span>
            <h2 class="section-title" data-i18n="feat-prod.title">Featured Products</h2>
            <p class="section-subtitle" data-i18n="feat-prod.subtitle">Discover our most popular and newest sneakers,
                curated for you.</p>
        </div>
        <div class="products-grid">
            <?php while ($p = $featured->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                            loading="lazy">
                        <span class="product-badge" style="font-size:10px;">New</span>
                        <div class="product-actions">
                            <a href="product.php?id=<?= $p['id'] ?>" class="product-action-btn" title="Quick view">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category"><?= htmlspecialchars($p['category']) ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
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
        <div style="text-align:center;margin-top:40px;">
            <a href="shop.php" class="btn-primary">
                <span data-i18n="feat-prod.btn">View All Products</span>
                <i class="fa-solid fa-arrow-right" style="margin-left:8px;font-size:13px;"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============ PROMO BANNER ============ -->
<section class="promo-banner">
    <div class="container">
        <div class="promo-content">
            <h2 class="promo-title" data-i18n="promo.title">Season Sale — Up to 40% Off</h2>
            <p class="promo-sub" data-i18n="promo.sub">Limited time offer on select styles. Don't miss out.</p>
            <a href="shop.php" class="btn-white" data-i18n="promo.btn">Shop the Sale</a>
        </div>
    </div>
</section>

<!-- ============ LATEST ARRIVALS ============ -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label" data-i18n="latest.label">Just Dropped</span>
            <h2 class="section-title" data-i18n="latest.title">Latest Arrivals</h2>
        </div>
        <div class="products-grid">
            <?php
            $latest = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY id DESC LIMIT 4");
            while ($p = $latest->fetch_assoc()):
                ?>
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                            loading="lazy">
                        <span class="product-badge" style="background:#111">Fresh</span>
                        <div class="product-actions">
                            <a href="product.php?id=<?= $p['id'] ?>" class="product-action-btn" title="Quick view">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-category"><?= htmlspecialchars($p['category']) ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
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
    </div>
</section>

<?php include 'includes/footer.php'; ?>