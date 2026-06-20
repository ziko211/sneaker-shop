<?php
// admin/includes/admin_auth.php
require_once dirname(__DIR__, 2) . '/includes/config.php';

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}
