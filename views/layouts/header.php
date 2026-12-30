<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isAdminLayout = $auth->check() && strpos((string) ($activePage ?? ''), 'admin-') === 0 && ($activePage ?? '') !== 'admin-login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'Toko Tani Subur') ?></title>
    <link rel="icon" type="image/jpeg" href="assets/images/logo.jpg">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php?page=home" class="brand">
            <img src="assets/images/logo.jpg" alt="Logo Toko Tani Subur" class="brand-logo">
            <span class="brand-text">
                <strong>Toko Tani Subur</strong>
                <small>Sarana Pertanian Pak Hasan</small>
            </span>
        </a>

        <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Buka menu navigasi">
            ☰
        </button>

        <nav id="main-nav" class="main-nav" aria-label="Navigasi utama">
            <ul class="nav-list">
                <li><a href="index.php?page=home" class="nav-link <?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="index.php?page=tentang" class="nav-link <?= ($activePage ?? '') === 'tentang' ? 'active' : '' ?>">Tentang</a></li>
                <?php if ($auth->check()): ?>
                    <li><a href="index.php?page=admin-dashboard" class="nav-link <?= ($activePage ?? '') === 'admin-dashboard' ? 'active' : '' ?>">Dashboard</a></li>
                    <li><a href="index.php?page=admin-barang" class="nav-link <?= ($activePage ?? '') === 'admin-barang' ? 'active' : '' ?>">Kelola Barang</a></li>
                    <li>
                        <form action="index.php?page=admin-logout" method="POST" class="nav-logout-form">
                            <?= Csrf::input() ?>
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout (<?= $e($auth->username()) ?>)</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="index.php?page=admin-login" class="nav-link btn-nav-login <?= ($activePage ?? '') === 'admin-login' ? 'active' : '' ?>">Login Admin</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible" role="alert">
                <span><?= $e($flash['message']) ?></span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi">&times;</button>
            </div>
        <?php endif; ?>

        <?php if ($isAdminLayout): ?>
        <div class="admin-shell">
            <aside class="admin-sidebar" aria-label="Menu samping admin">
                <div class="sidebar-header">
                    <span class="sidebar-role">Panel Admin</span>
                    <strong><?= $e($auth->username()) ?></strong>
                </div>
                <ul class="sidebar-menu">
                    <li><a href="index.php?page=admin-dashboard" class="sidebar-link <?= ($activePage ?? '') === 'admin-dashboard' ? 'active' : '' ?>">Dashboard Ringkasan</a></li>
                    <li><a href="index.php?page=admin-barang" class="sidebar-link <?= ($activePage ?? '') === 'admin-barang' ? 'active' : '' ?>">Daftar Barang</a></li>
                    <li><a href="index.php?page=admin-barang-tambah" class="sidebar-link">+ Tambah Barang</a></li>
                    <li><a href="index.php?page=home" class="sidebar-link">Lihat Katalog Publik</a></li>
                </ul>
            </aside>
            <div class="admin-content">
        <?php endif; ?>
