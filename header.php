<?php
$currentController = $_GET['controller'] ?? 'home';
$currentAction = $_GET['action'] ?? 'index';
function isActiveNav(string $controller, string $action = 'index'): bool {
    $cc = $_GET['controller'] ?? 'home';
    $ca = $_GET['action'] ?? 'index';
    return $cc === $controller && $ca === $action;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sa Pa Travel</title>
    <meta name="description" content="Website du lịch Sa Pa với giao diện hiện đại, hiệu ứng đẹp, khám phá địa điểm, tour, khách sạn và chia sẻ trải nghiệm.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body data-base-url="<?= htmlspecialchars($baseUrl) ?>">
<div class="site-bg"></div>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= $baseUrl ?>/index.php" class="logo">
            <span class="logo-mark">⛰</span>
            <span>
                <strong>Sa Pa Travel</strong>
                <small>Khám phá vẻ đẹp vùng cao</small>
            </span>
        </a>

        <button class="mobile-toggle" type="button" aria-label="Mở menu" data-menu-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" data-menu>
            <a class="<?= isActiveNav('home') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php">Trang chủ</a>
            <a class="<?= isActiveNav('location') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=location&action=index">Địa điểm</a>
            <a class="<?= isActiveNav('tour') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=tour&action=index">Tour</a>
            <a class="<?= isActiveNav('hotel') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=hotel&action=index">Khách sạn</a>
            <a class="<?= isActiveNav('blog') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=blog&action=index">Blog</a>

            <?php if (!empty($_SESSION['user'])): ?>
                <span class="nav-user">👋 <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                <a class="nav-outline" href="<?= $baseUrl ?>/index.php?controller=auth&action=logout">Đăng xuất</a>
            <?php else: ?>
                <a class="nav-outline <?= isActiveNav('auth', 'login') ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=auth&action=login">Đăng nhập</a>
                <a class="btn btn-nav <?= isActiveNav('auth', 'register') ? 'active-btn' : '' ?>" href="<?= $baseUrl ?>/index.php?controller=auth&action=register">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <div class="container flash-wrap">
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="flash success" data-auto-hide><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="flash error" data-auto-hide><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </div>
