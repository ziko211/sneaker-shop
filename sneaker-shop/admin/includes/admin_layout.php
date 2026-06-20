<?php
// admin/includes/admin_layout.php
$adminPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($adminTitle) ? htmlspecialchars($adminTitle) . ' — ' : '' ?>Admin Panel | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/theme.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Prevent dark-mode flash -->
    <script>(function(){if(localStorage.getItem('ss_theme')==='dark')document.documentElement.classList.add('dark-mode');})()</script>
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <a href="<?= SITE_URL ?>" class="logo">
                <span class="logo-icon">&#9679;</span>
                SNEAKER<span>SHOP</span>
            </a>
            <div style="font-size:11px;color:rgba(255,255,255,0.3);margin-top:6px;letter-spacing:0.08em;text-transform:uppercase;">Admin Panel</div>
        </div>

        <nav class="admin-nav">
            <div class="admin-nav-section">Main</div>
            <a href="<?= SITE_URL ?>/admin/index.php" class="<?= $adminPage==='index.php'?'active':'' ?>">
                <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span> Dashboard
            </a>

            <div class="admin-nav-section">Catalog</div>
            <a href="<?= SITE_URL ?>/admin/products.php" class="<?= (strpos($adminPage,'product')!==false&&$adminPage!=='index.php')?'active':'' ?>">
                <span class="nav-icon"><i class="fa-solid fa-shoe-prints"></i></span> Products
            </a>
            <a href="<?= SITE_URL ?>/admin/add-product.php" class="<?= $adminPage==='add-product.php'?'active':'' ?>">
                <span class="nav-icon"><i class="fa-solid fa-plus"></i></span> Add Product
            </a>

            <div class="admin-nav-section">Sales</div>
            <a href="<?= SITE_URL ?>/admin/orders.php" class="<?= strpos($adminPage,'order')!==false?'active':'' ?>">
                <span class="nav-icon"><i class="fa-solid fa-box-open"></i></span> Orders
            </a>

            <div class="admin-nav-section">Account</div>
            <a href="<?= SITE_URL ?>" target="_blank">
                <span class="nav-icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span> View Store
            </a>
            <a href="<?= SITE_URL ?>/admin/logout.php">
                <span class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></span> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="admin-topbar-title"><?= isset($adminTitle) ? htmlspecialchars($adminTitle) : 'Dashboard' ?></div>
            <div style="display:flex;align-items:center;gap:16px;">
                <!-- Dark Mode Toggle -->
                <button
                    class="theme-toggle-btn"
                    id="themeToggleBtn"
                    aria-label="Toggle dark mode"
                    title="Toggle dark / light mode"
                    style="color:var(--dark);"
                >
                    <span class="icon-moon" aria-hidden="true"><i class="fa-solid fa-moon"></i></span>
                    <span class="icon-sun"  aria-hidden="true"><i class="fa-solid fa-sun"></i></span>
                </button>
                <div class="admin-user">
                    <div class="admin-user-avatar">A</div>
                    <div>
                        <div class="admin-user-name"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></div>
                        <a href="<?= SITE_URL ?>/admin/logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="admin-content">
