<?php
// Konfigurasi aplikasi
define('APP_NAME', 'Blog Modern');
define('APP_URL', 'http://localhost/blog');
define('UPLOAD_PATH', __DIR__ . '/../uploads');

// Error reporting (set ke 0 di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Start session dengan pengaturan aman
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}