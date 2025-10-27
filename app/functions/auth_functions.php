<?php
require_once __DIR__ . '/../../config/config.php';
// Include cart helper functions so pages that include auth functions
// can access cart utilities like getCartItemCount()
require_once __DIR__ . '/cart_functions.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function checkAuth() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu";
        redirect('../app/auth/login.php');
    }
}

function checkAdminAuth() {
    checkAuth();
    if (!isAdmin()) {
        $_SESSION['error'] = "Akses ditolak. Halaman untuk admin saja.";
        redirect('../public/index.php');
    }
}
?>