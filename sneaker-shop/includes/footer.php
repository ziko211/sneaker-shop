<?php // includes/footer.php ?>
</div><!-- end .page-content -->

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand -->
            <div class="footer-brand">
                <a href="<?= SITE_URL ?>" class="logo footer-logo">
                    <span class="logo-icon">&#9679;</span>
                    SNEAKER<span>SHOP</span>
                </a>
                <p data-i18n="footer.desc">The ultimate destination for sneaker enthusiasts. Premium kicks, unbeatable style.</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4 data-i18n="footer.links">Quick Links</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php" data-i18n="nav.home">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php"  data-i18n="nav.shop">Shop</a></li>
                    <li><a href="<?= SITE_URL ?>/cart.php"  data-i18n="nav.cart">Cart</a></li>
                    <li><a href="<?= SITE_URL ?>/auth/login.php" data-i18n="nav.login">Login</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-col">
                <h4 data-i18n="footer.cats">Categories</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=Running"    data-i18n="cat.running">Running</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=Lifestyle"   data-i18n="cat.lifestyle">Lifestyle</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=Basketball"  data-i18n="cat.basketball">Basketball</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=Retro"       data-i18n="cat.retro">Retro</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col">
                <h4 data-i18n="footer.newsletter">Newsletter</h4>
                <p data-i18n="footer.news.desc">Get the latest drops &amp; exclusive offers.</p>
                <div class="newsletter-form">
                    <input type="email"
                        placeholder="Your email address">
                    <button type="button" data-i18n="btn.subscribe">Subscribe</button>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. <span data-i18n="footer.copy">All rights reserved.</span></p>
            <p>Built with PHP &amp; MySQL</p>
        </div>
    </div>
</footer>

<!-- Scripts: theme-lang first (translations), then main (interactions) -->
<script src="<?= SITE_URL ?>/assets/js/theme-lang.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
