<?php
function h($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($roles) {
    if (!isLoggedIn()) return false;
    if (is_array($roles)) {
        return in_array($_SESSION['role'], $roles);
    }
    return $_SESSION['role'] === $roles;
}

function checkAuth($roles = []) {
    if (!isLoggedIn()) {
        redirect(BASE_URL . '/login.php');
    }
    if (!empty($roles) && !hasRole($roles)) {
        die("Unauthorized access.");
    }
}

function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

// Compatibility with user snippet
if (isLoggedIn() && !isset($_SESSION['user'])) {
    $_SESSION['user'] = $_SESSION['username'];
}
?>
