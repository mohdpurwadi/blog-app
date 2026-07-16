<?php

function current_user() {
    if (!isset($_SESSION['user_id'])) return null;
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('error', 'Anda harus login terlebih dahulu');
        redirect('/blog-app/auth/login.php');
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        set_flash('error', 'Akses ditolak. Khusus admin');
        redirect('/blog-app/index.php');
    }
}

function login_user($user) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
}