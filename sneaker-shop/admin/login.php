<?php
require_once '../includes/config.php';

if (isAdminLoggedIn()) {
    redirect(SITE_URL . '/admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            redirect(SITE_URL . '/admin/index.php');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/theme.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>(function(){if(localStorage.getItem('ss_theme')==='dark')document.documentElement.classList.add('dark-mode');})()</script>
</head>
<body class="admin-body">

<div class="admin-login-page">
    <!-- Theme toggle pinned top-right -->
    <div style="position:fixed;top:20px;right:24px;z-index:200;">
        <button
            class="theme-toggle-btn"
            id="themeToggleBtn"
            aria-label="Toggle dark mode"
            title="Toggle dark / light mode"
            style="width:44px;height:44px;background:rgba(255,255,255,0.12);border:1.5px solid rgba(255,255,255,0.2);color:white;"
        >
            <span class="icon-moon" aria-hidden="true"><i class="fa-solid fa-moon"></i></span>
            <span class="icon-sun"  aria-hidden="true"><i class="fa-solid fa-sun"></i></span>
        </button>
    </div>
    <div class="admin-login-card">
        <div style="text-align:center;margin-bottom:36px;">
            <a href="<?= SITE_URL ?>" class="logo" style="justify-content:center;margin-bottom:8px;display:flex;">
                <span class="logo-icon">&#9679;</span>
                SNEAKER<span>SHOP</span>
            </a>
            <div style="font-size:12px;color:var(--mid);letter-spacing:0.12em;text-transform:uppercase;margin-top:6px;">Admin Panel</div>
        </div>

        <h2 style="font-family:var(--font-head);font-size:30px;font-weight:900;text-transform:uppercase;margin-bottom:6px;">Sign In</h2>
        <p style="font-size:14px;color:var(--mid);margin-bottom:28px;">Access your store dashboard</p>

        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       placeholder="admin"
                       required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-form" style="margin-top:4px;"><i class="fa-solid fa-arrow-right" style="margin-right:8px;font-size:13px;"></i>Sign In to Dashboard</button>
        </form>

        <div style="text-align:center;margin-top:24px;">
            <a href="<?= SITE_URL ?>" style="font-size:13px;color:var(--mid);"><i class="fa-solid fa-arrow-left" style="margin-right:6px;font-size:11px;"></i>Return to Store</a>
        </div>

        <div style="margin-top:24px;padding:14px;background:var(--off-white);border-radius:var(--radius);font-size:12px;color:var(--mid);text-align:center;">
            Default credentials: <strong>zakaria@gmail.com</strong> / <strong>12345</strong>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/theme-lang.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
