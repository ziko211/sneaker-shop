<?php
// ============================================================
// DATABASE CONFIGURATION
// Edit these values to match your XAMPP/MySQL setup
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Default XAMPP user
define('DB_PASS', '');          // Default XAMPP password (empty)
define('DB_NAME', 'sneaker_shop');
define('SITE_URL', 'http://localhost/files/sneaker-shop');
define('SITE_NAME', 'Sneaker Shop');

// Create MySQLi connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#e74c3c;background:#fff3f3;border:1px solid #e74c3c;border-radius:8px;max-width:600px;margin:40px auto;">
        <h2>Database Connection Error</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Please check your database settings in <code>includes/config.php</code></p>
    </div>');
}

$conn->set_charset('utf8mb4');

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($conn, $str) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($str)));
}

function getCartCount() {
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        return array_sum(array_map(function ($item) {
            // Product pages store cart entries as arrays so size and color travel with the item.
            return is_array($item) ? (int)($item['qty'] ?? 0) : (int)$item;
        }, $_SESSION['cart']));
    }
    return 0;
}

function getCartTotal($conn) {
    $total = 0;
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $total += $row['price'] * $quantity;
            }
        }
    }
    return $total;
}

function formatPrice($price) {
    return 'DH ' . number_format($price, 2);
}

function getPrimaryImage($images) {
    return trim(explode(',', (string)$images)[0] ?? '');
}
?>
