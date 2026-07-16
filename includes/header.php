<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

 $database = new Database();
 $conn = $database->getConnection();

 $currentUser = current_user();
 $pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME;
 $baseUrl = '/blog-app';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?= $baseUrl ?>/index.php" class="nav-logo">
                <span class="logo-icon">✦</span>
                <span><?= APP_NAME ?></span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= $baseUrl ?>/index.php">Beranda</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?= $baseUrl ?>/admin/">Dashboard</a></li>
                    <li><a href="<?= $baseUrl ?>/admin/post-create.php" class="btn btn-primary btn-sm">+ Tulis Artikel</a></li>
                    <li class="nav-user">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <div class="user-dropdown">
                            <div class="user-info">
                                <strong><?= sanitize($_SESSION['user_name']) ?></strong>
                                <small><?= sanitize($_SESSION['user_email']) ?></small>
                            </div>
                            <a href="<?= $baseUrl ?>/admin/">Dashboard</a>
                            <a href="<?= $baseUrl ?>/auth/logout.php">Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="<?= $baseUrl ?>/auth/login.php">Login</a></li>
                    <li><a href="<?= $baseUrl ?>/auth/register.php" class="btn btn-primary btn-sm">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <?php $flash = get_flash(); ?>
    <?php if ($flash): ?>
        <div class="flash-message flash-<?= $flash['type'] ?>">
            <span><?= sanitize($flash['message']) ?></span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>

    <main class="main-content">