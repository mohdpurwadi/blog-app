<?php
require_once __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    session_unset();
    session_destroy();
    session_start();
    set_flash('success', 'Anda telah berhasil logout');
}

redirect('/blog-app/index.php');