<?php
require_once '../includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$loginError     = '';
$registerErrors = [];
$activePanel    = $_GET['mode'] ?? 'signin';

// Safe redirect validation
$redirectTo = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
if (!empty($redirectTo) && strpos($redirectTo, SITE_URL) !== 0 && $redirectTo[0] !== '/') {
    $redirectTo = '';
}

// ── Handle Login ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $redirectTo = $_POST['redirect'] ?? '';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $activePanel = 'signin';

    if (empty($email) || empty($password)) {
        $loginError = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            redirect(!empty($redirectTo) ? $redirectTo : SITE_URL . '/index.php');
        } else {
            $loginError = 'Invalid email or password.';
        }
    }
}

// ── Handle Register ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'register') {
    $redirectTo = $_POST['redirect'] ?? '';
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $activePanel = 'signup';

    if (empty($name))                               $registerErrors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $registerErrors[] = 'Valid email is required.';
    if (strlen($password) < 6)                      $registerErrors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                     $registerErrors[] = 'Passwords do not match.';

    if (empty($registerErrors)) {
        $chk = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $chk->bind_param("s", $email); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $registerErrors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $name, $email, $hash); $ins->execute();
            $_SESSION['user_id']    = $ins->insert_id;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            redirect(!empty($redirectTo) ? $redirectTo : SITE_URL . '/index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $activePanel === 'signup' ? 'Create Account' : 'Sign In' ?> — <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>(function(){if(localStorage.getItem('ss_theme')==='dark')document.documentElement.classList.add('dark-mode');})()</script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:    #ff3c00;
            --primary-dk: #cc2e00;
            --dark:       #111111;
            --mid:        #666666;
            --bg:         #f0f2f5;
            --card:       #ffffff;
            --input-bg:   #eef0f3;
            --font-head:  'Barlow Condensed', sans-serif;
            --font-body:  'Barlow', sans-serif;
        }

        html.dark-mode {
            --bg:       #0a0a0a;
            --card:     #1a1a1a;
            --dark:     #f0f0f0;
            --mid:      #888888;
            --input-bg: #111111;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            transition: background 0.35s ease;
        }

        /* ── Back to store ── */
        .back-link {
            position: fixed;
            top: 20px;
            left: 24px;
            font-family: var(--font-head);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 7px;
            opacity: 0.55;
            transition: opacity 0.2s;
            z-index: 9999;
        }
        .back-link:hover { opacity: 1; }

        /* ── Main container ── */
        .container {
            background: var(--card);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.18), 0 6px 20px rgba(0,0,0,0.10);
            position: relative;
            overflow: hidden;
            width: 800px;
            max-width: 100%;
            min-height: 520px;
            transition: background 0.35s ease;
        }

        /* ── Form panels ── */
        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }
        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }
        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: show 0.6s;
        }
        @keyframes show {
            0%,  49.99% { opacity: 0; z-index: 1; }
            50%, 100%   { opacity: 1; z-index: 5; }
        }

        /* ── Form box ── */
        .form-box {
            background: var(--card);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 48px 40px;
            width: 100%;
            text-align: center;
            transition: background 0.35s ease;
        }

        .logo-link {
            font-family: var(--font-head);
            font-size: 22px;
            font-weight: 900;
            text-transform: uppercase;
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 18px;
            letter-spacing: -0.01em;
            transition: color 0.35s ease;
        }
        .logo-link span { color: var(--primary); }

        .form-box h1 {
            font-family: var(--font-head);
            font-size: 30px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -0.01em;
            color: var(--dark);
            margin-bottom: 6px;
            transition: color 0.35s ease;
        }
        .form-box p {
            font-size: 13px;
            color: var(--mid);
            margin-bottom: 20px;
            transition: color 0.35s ease;
        }

        /* ── Inputs ── */
        .form-box input {
            background: var(--input-bg);
            border: 1.5px solid transparent;
            padding: 11px 16px;
            margin: 5px 0;
            width: 100%;
            border-radius: 10px;
            font-family: var(--font-body);
            font-size: 14px;
            color: var(--dark);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.35s ease;
        }
        .form-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255,60,0,0.12);
            background: var(--card);
        }
        .form-box input::placeholder { color: #aaa; }

        /* ── Buttons ── */
        .btn {
            font-family: var(--font-head);
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 12px 44px;
            border-radius: 30px;
            border: 2px solid var(--primary);
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            margin-top: 18px;
            transition: all 0.2s;
        }
        .btn:hover {
            background: var(--primary-dk);
            border-color: var(--primary-dk);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,60,0,0.3);
        }
        .btn-ghost {
            background: transparent;
            border-color: rgba(255,255,255,0.8);
            color: #fff;
        }
        .btn-ghost:hover {
            background: rgba(255,255,255,0.15);
            border-color: #fff;
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        /* ── Error messages ── */
        .error-box {
            background: #fff3f3;
            border: 1px solid #ffcccc;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 12px;
            width: 100%;
            text-align: left;
            font-size: 13px;
            color: #cc2e00;
        }
        html.dark-mode .error-box {
            background: #2a1010;
            border-color: #5a2020;
            color: #ff6b6b;
        }
        .error-box i { margin-right: 6px; }

        /* ── Overlay ── */
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }
        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            background: linear-gradient(135deg, var(--primary-dk) 0%, var(--primary) 100%);
            color: #fff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }
        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 36px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transition: transform 0.6s ease-in-out;
        }
        .overlay-panel h1 {
            font-family: var(--font-head);
            font-size: 32px;
            font-weight: 900;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 10px;
        }
        .overlay-panel p {
            color: rgba(255,255,255,0.82);
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .overlay-left {
            transform: translateX(-20%);
        }
        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }
        .overlay-right {
            right: 0;
            transform: translateX(0);
        }
        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }

        /* Overlay logo */
        .overlay-logo {
            font-family: var(--font-head);
            font-size: 20px;
            font-weight: 900;
            text-transform: uppercase;
            color: rgba(255,255,255,0.9);
            margin-bottom: 36px;
            letter-spacing: 0.04em;
        }
        .overlay-logo span { opacity: 0.7; }

        /* ── Mobile: stack vertically ── */
        @media (max-width: 620px) {
            .container { min-height: auto; border-radius: 16px; }
            .overlay-container { display: none; }
            .form-container {
                position: relative !important;
                width: 100% !important;
                transform: none !important;
                opacity: 1 !important;
                z-index: auto !important;
            }
            .sign-up-container { display: none; }
            .container.right-panel-active .sign-in-container { display: none; transform: none; }
            .container.right-panel-active .sign-up-container { display: flex; transform: none; animation: none; }
            .form-box { padding: 36px 24px; }

            /* Mobile tab strip */
            .mobile-tabs {
                display: flex;
                border-bottom: 2px solid #eee;
                margin-bottom: 4px;
            }
        }
        @media (min-width: 621px) {
            .mobile-tabs { display: none; }
        }
    </style>
</head>
<body>

<a href="<?= SITE_URL ?>" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Store
</a>

<div class="container <?= $activePanel === 'signup' ? 'right-panel-active' : '' ?>" id="container">

    <!-- ── Sign Up Form ── -->
    <div class="form-container sign-up-container">
        <div class="form-box">
            <a href="<?= SITE_URL ?>" class="logo-link">&#9679; SNEAKER<span>SHOP</span></a>
            <h1>Create Account</h1>
            <p>Join the sneaker community today</p>

            <?php if (!empty($registerErrors)): ?>
            <div class="error-box">
                <?php foreach ($registerErrors as $e): ?>
                <div><i class="fa-solid fa-triangle-exclamation"></i><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="auth.php" style="width:100%;">
                <input type="hidden" name="action" value="register">
                <?php if (!empty($redirectTo)): ?>
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTo) ?>">
                <?php endif; ?>
                <input type="text"     name="name"             placeholder="Full Name"        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"  required>
                <input type="email"    name="email"            placeholder="Email Address"    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                <input type="password" name="password"         placeholder="Password (min 6 chars)"  required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" class="btn">Create Account</button>
            </form>
        </div>
    </div>

    <!-- ── Sign In Form ── -->
    <div class="form-container sign-in-container">
        <div class="form-box">
            <a href="<?= SITE_URL ?>" class="logo-link">&#9679; SNEAKER<span>SHOP</span></a>
            <h1>Welcome Back</h1>
            <p>Sign in to your account</p>

            <?php if ($loginError): ?>
            <div class="error-box">
                <i class="fa-solid fa-triangle-exclamation"></i><?= htmlspecialchars($loginError) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="auth.php" style="width:100%;">
                <input type="hidden" name="action" value="login">
                <?php if (!empty($redirectTo)): ?>
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTo) ?>">
                <?php endif; ?>
                <input type="email"    name="email"    placeholder="Email Address" required autofocus>
                <input type="password" name="password" placeholder="Password"      required>
                <button type="submit" class="btn">Sign In</button>
            </form>
        </div>
    </div>

    <!-- ── Overlay ── -->
    <div class="overlay-container">
        <div class="overlay">
            <!-- Left side (shown when signup is active) -->
            <div class="overlay-panel overlay-left">
                <div class="overlay-logo">&#9679; SNEAKERSHOP</div>
                <h1>Welcome Back!</h1>
                <p>Already have an account?<br>Sign in to continue your journey.</p>
                <button class="btn btn-ghost" id="signIn">Sign In</button>
            </div>
            <!-- Right side (shown when signin is active) -->
            <div class="overlay-panel overlay-right">
                <div class="overlay-logo">&#9679; SNEAKERSHOP</div>
                <h1>Hello, Friend!</h1>
                <p>New here? Create an account and start exploring the best sneakers.</p>
                <button class="btn btn-ghost" id="signUp">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<script>
const signUpBtn  = document.getElementById('signUp');
const signInBtn  = document.getElementById('signIn');
const container  = document.getElementById('container');

signUpBtn.addEventListener('click', () => {
    container.classList.add('right-panel-active');
});
signInBtn.addEventListener('click', () => {
    container.classList.remove('right-panel-active');
});
</script>

</body>
</html>
