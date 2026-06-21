<?php
// includes/header.php
$cartCount   = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/theme.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Inline IIFE: apply saved theme BEFORE first paint to prevent dark-mode flash -->
    <script>
        (function(){
            if(localStorage.getItem('ss_theme')==='dark'){
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <span data-i18n="topbar.shipping">Free shipping on orders over DH 300</span>
        </div>
        <div class="top-bar-right">
            <?php if (isLoggedIn()): ?>
                <span>
                    <span data-i18n="topbar.welcome">Welcome</span>,
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                </span>
                <a href="<?= SITE_URL ?>/auth/logout.php" data-i18n="topbar.logout">Logout</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/auth/login.php"    data-i18n="topbar.login">Login</a>
                <a href="<?= SITE_URL ?>/auth/register.php" data-i18n="topbar.register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<header class="main-header">
    <div class="container">
        <div class="header-inner">

            <!-- Logo -->
            <a href="<?= SITE_URL ?>" class="logo">
                <span class="logo-icon">&#9679;</span>
                SNEAKER<span>SHOP</span>
            </a>

            <!-- Controls row (always visible, even on mobile) -->
            <div class="header-controls-row" style="display:flex;align-items:center;gap:8px;margin-left:auto;">

                <!-- ══ DARK MODE TOGGLE ══ -->
                <button
                    class="theme-toggle-btn"
                    id="themeToggleBtn"
                    aria-label="Toggle dark mode"
                    title="Toggle dark / light mode"
                >
                    <span class="icon-moon" aria-hidden="true"><i class="fa-solid fa-moon"></i></span>
                    <span class="icon-sun"  aria-hidden="true"><i class="fa-solid fa-sun"></i></span>
                </button>

                <!-- ══ LANGUAGE SWITCHER ══ -->
                <div class="lang-switcher" id="langSwitcher">
                    <button class="lang-switcher-btn" id="langToggleBtn" aria-haspopup="listbox" aria-label="Select language">
                        <span class="lang-flag" id="langCurrentFlag">us</span>
                        <span id="langCurrentLabel">EN</span>
                        <span class="lang-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-down" style="font-size:9px;"></i></span>
                    </button>
                    <div class="lang-dropdown" id="langDropdown" role="listbox">
                        <button class="lang-option active" data-lang="en" role="option">
                            <span class="lang-option-flag">us</span>
                            English
                            <span class="lang-option-check"><i class="fa-solid fa-check"></i></span>
                        </button>
                        <button class="lang-option" data-lang="fr" role="option">
                            <span class="lang-option-flag">🇫🇷</span>
                            Français
                            <span class="lang-option-check"><i class="fa-solid fa-check"></i></span>
                        </button>
                        <button class="lang-option" data-lang="es" role="option">
                            <span class="lang-option-flag">🇪🇸</span>
                            Español
                            <span class="lang-option-check"><i class="fa-solid fa-check"></i></span>
                        </button>
                    </div>
                </div>

                <!-- Hamburger (mobile) -->
                <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
            </div>

            <!-- Main Nav links -->
            <nav class="main-nav" id="mainNav">
                <a href="<?= SITE_URL ?>/index.php"
                   class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"
                   data-i18n="nav.home">Home</a>

                <a href="<?= SITE_URL ?>/shop.php"
                   class="<?= $currentPage === 'shop.php' ? 'active' : '' ?>"
                   data-i18n="nav.shop">Shop</a>

                <a href="<?= SITE_URL ?>/cart.php"
                   class="nav-cart <?= $currentPage === 'cart.php' ? 'active' : '' ?>">
                    <span data-i18n="nav.cart">Cart</span>
                    <span class="cart-badge" id="cartBadge"><?= $cartCount ?></span>
                </a>

                <?php if (isLoggedIn()): ?>
                    <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-btn" data-i18n="nav.logout">Logout</a>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/auth/login.php"  class="nav-btn" data-i18n="nav.login">Login</a>
                <?php endif; ?>
            </nav>

        </div>
    </div>
</header>

<div class="page-content">
