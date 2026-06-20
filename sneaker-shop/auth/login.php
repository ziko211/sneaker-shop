<?php
require_once '../includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

// Safe redirect validation
$redirectTo = $_GET['redirect'] ?? '';
if (!empty($redirectTo) && strpos($redirectTo, SITE_URL) !== 0 && $redirectTo[0] !== '/') {
    $redirectTo = '';
}

$url = SITE_URL . '/auth/auth.php?mode=signin';
if (!empty($redirectTo)) $url .= '&redirect=' . urlencode($redirectTo);
redirect($url);
