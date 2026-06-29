<?php
// Global configuration
define('SITE_NAME', 'Golden Eggs & Chicks Farm');
define('SITE_URL', 'http://localhost/E-commerce');
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('PRIMARY_COLOR', '#2E7D32');
define('SECONDARY_COLOR', '#F9A825');
define('ACCENT_COLOR', '#FF9800');
define('BG_COLOR', '#F8F9FA');
define('TEXT_COLOR', '#333333');

session_start();

function asset($path) {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

function url($path) {
    return SITE_URL . '/' . ltrim($path, '/');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
