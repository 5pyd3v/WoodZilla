<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>Woodzilla Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-body">

<aside class="admin-sidebar">
    <div class="admin-sidebar__brand">
        <svg width="22" height="22" viewBox="0 0 28 28" fill="none" style="color:var(--adm-gold)">
            <path d="M14 2L4 8V20L14 26L24 20V8L14 2Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
            <path d="M14 2V26M4 8L24 20M24 8L4 20" stroke="currentColor" stroke-width="1" opacity="0.4"/>
        </svg>
        <div>
            <div class="admin-sidebar__brand-name">Woodzilla</div>
            <div class="admin-sidebar__brand-badge">Admin</div>
        </div>
    </div>

    <nav class="admin-nav">
        <div class="admin-nav__section">Overview</div>
        <a href="<?= SITE_URL ?>/admin" class="admin-nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>
        <a href="<?= SITE_URL ?>/admin/orders" class="admin-nav-link <?= $currentPage === 'orders' ? 'active' : '' ?>">
            <i class="fa-regular fa-rectangle-list"></i> Orders
            <?php
            $pendingCount = Database::getConnection()->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
            if ($pendingCount > 0): ?>
            <span style="margin-left:auto;background:var(--adm-red);color:white;border-radius:10px;padding:1px 8px;font-size:10px;font-weight:700"><?= $pendingCount ?></span>
            <?php endif; ?>
        </a>

        <div class="admin-nav__section">Catalog</div>
        <a href="<?= SITE_URL ?>/admin/products" class="admin-nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">
            <i class="fa-solid fa-chair"></i> Products
        </a>
        <a href="<?= SITE_URL ?>/admin/categories" class="admin-nav-link <?= $currentPage === 'categories' ? 'active' : '' ?>">
            <i class="fa-solid fa-layer-group"></i> Categories
        </a>
        <a href="<?= SITE_URL ?>/admin/materials" class="admin-nav-link <?= $currentPage === 'materials' ? 'active' : '' ?>">
            <i class="fa-solid fa-tree"></i> Materials
        </a>

        <div class="admin-nav__section">Marketing</div>
        <a href="<?= SITE_URL ?>/admin/discounts" class="admin-nav-link <?= $currentPage === 'discounts' ? 'active' : '' ?>">
            <i class="fa-solid fa-tag"></i> Discounts
        </a>
        <a href="<?= SITE_URL ?>/admin/coupons" class="admin-nav-link <?= $currentPage === 'coupons' ? 'active' : '' ?>">
            <i class="fa-solid fa-ticket"></i> Coupons
        </a>
        <a href="<?= SITE_URL ?>/admin/banners" class="admin-nav-link <?= $currentPage === 'banners' ? 'active' : '' ?>">
            <i class="fa-regular fa-image"></i> Banners
        </a>

        <div class="admin-nav__section">Users</div>
        <a href="<?= SITE_URL ?>/admin/users" class="admin-nav-link <?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="fa-regular fa-user"></i> Users
        </a>
        <a href="<?= SITE_URL ?>/admin/reviews" class="admin-nav-link <?= $currentPage === 'reviews' ? 'active' : '' ?>">
            <i class="fa-regular fa-star"></i> Reviews
        </a>

        <div class="admin-nav__section">System</div>
        <a href="<?= SITE_URL ?>/admin/settings" class="admin-nav-link <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <i class="fa-solid fa-gear"></i> Settings
        </a>
    </nav>

    <div class="admin-sidebar__footer">
        <a href="<?= SITE_URL ?>/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Storefront</a>
        <a href="<?= SITE_URL ?>/logout" style="margin-top:8px"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>
</aside>

<main class="admin-main">
<div class="admin-topbar">
    <div class="admin-topbar__title">
        <button class="admin-mobile-toggle" id="admin-sidebar-toggle"
                style="display:none" aria-label="Toggle menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <?= $pageTitle ?? 'Dashboard' ?>
    </div>
    <div class="admin-topbar__actions">
        <span class="admin-topbar__user"><i class="fa-regular fa-user fa-sm"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></span>
    </div>
</div>
<!-- Sidebar overlay for mobile -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>
<div class="admin-content">

<?php if (!empty($_SESSION['admin_success'])): ?>
<div class="adm-alert adm-alert--success"><i class="fa-solid fa-circle-check"></i><?= htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['admin_error'])): ?>
<div class="adm-alert adm-alert--error"><i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?></div>
<?php endif; ?>
