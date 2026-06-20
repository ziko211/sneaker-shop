<?php
require_once '../includes/config.php';
unset($_SESSION['admin_id'], $_SESSION['admin_username']);
redirect(SITE_URL . '/admin/login.php');
