<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bookstore');

// Konfigurasi aplikasi
define('APP_NAME', 'BookStore');
define('APP_URL', 'http://localhost/bookstore');
define('UPLOAD_PATH', __DIR__ . '/../app/uploads/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>