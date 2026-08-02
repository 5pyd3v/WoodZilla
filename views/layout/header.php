<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>Woodzilla | Premium Handcrafted Furniture</title>
    <meta name="description" content="<?= getSetting('meta_description', 'Woodzilla — Premium handcrafted wooden furniture. Each piece is a work of art.') ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">

    <?= isset($extraHead) ? $extraHead : '' ?>
</head>
<body class="<?= isset($bodyClass) ? $bodyClass : '' ?>">

<!-- Floating Offer Banner -->
<?php if (!empty($floatBanner)): ?>
<div id="offer-banner" class="offer-banner" role="dialog" aria-label="Special offer">
    <div class="offer-banner__overlay" id="banner-overlay"></div>
    <div class="offer-banner__card">
        <button class="offer-banner__close" id="close-banner" aria-label="Close offer">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <?php if ($floatBanner['image_url']): ?>
        <div class="offer-banner__img-wrap">
            <img src="<?= htmlspecialchars($floatBanner['image_url']) ?>" alt="Special Offer" loading="lazy">
        </div>
        <?php endif; ?>
        <div class="offer-banner__content">
            <span class="offer-banner__tag">Limited Time Offer</span>
            <h3 class="offer-banner__title"><?= htmlspecialchars($floatBanner['title'] ?? '') ?></h3>
            <p class="offer-banner__sub"><?= htmlspecialchars($floatBanner['subtitle'] ?? '') ?></p>
            <?php if ($floatBanner['link_url']): ?>
            <a href="<?= htmlspecialchars($floatBanner['link_url']) ?>" class="offer-banner__btn">Shop the Sale</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Header -->
<header class="site-header" id="site-header">
    <div class="header-inner container">
        <!-- Logo -->
        <a href="<?= SITE_URL ?>/" class="logo" aria-label="Woodzilla Home">
    <span class="logo__icon">
        <img src="./assets/woodzilla.jpeg" alt="Woodzilla Logo">
    </span>
    <span class="logo__text">Woodzilla</span>
</a>

        <!-- Nav -->
        <nav class="main-nav" id="main-nav" aria-label="Primary navigation">
            <a href="<?= SITE_URL ?>/" class="nav-link">Home</a>
            <a href="<?= SITE_URL ?>/products" class="nav-link">Collection</a>
            <div class="nav-dropdown">
                <button class="nav-link nav-link--dropdown" aria-expanded="false">
                    Categories <i class="fa-solid fa-chevron-down fa-xs"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="<?= SITE_URL ?>/products?category=dining-tables" class="dropdown-item">Dining Tables</a>
                    <a href="<?= SITE_URL ?>/products?category=chairs-seating" class="dropdown-item">Chairs & Seating</a>
                    <a href="<?= SITE_URL ?>/products?category=bedroom-furniture" class="dropdown-item">Bedroom</a>
                    <a href="<?= SITE_URL ?>/products?category=storage-shelving" class="dropdown-item">Storage</a>
                    <a href="<?= SITE_URL ?>/products?category=coffee-tables" class="dropdown-item">Coffee Tables</a>
                    <a href="<?= SITE_URL ?>/products?category=outdoor-furniture" class="dropdown-item">Outdoor</a>
                </div>
            </div>
        </nav>

        <!-- Header Actions -->
        <div class="header-actions">
            <!-- Search -->
            <div class="search-wrap" id="search-wrap">
                <button class="header-icon-btn" id="search-toggle" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <div class="search-panel" id="search-panel" role="search">
                    <div class="search-panel__inner">
                        <input type="text" id="live-search-input" placeholder="Search furniture..." autocomplete="off" aria-label="Search products">
                        <button class="search-close" id="search-close" aria-label="Close search"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="search-results" id="search-results" aria-live="polite"></div>
                </div>
            </div>

            <!-- Cart -->
            <a href="<?= SITE_URL ?>/cart" class="header-icon-btn cart-btn" aria-label="Shopping cart">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-badge" id="cart-badge" <?= getCartCount() === 0 ? 'hidden' : '' ?>><?= getCartCount() ?></span>
            </a>

            <!-- User -->
            <?php if (isLoggedIn()): ?>
            <div class="nav-dropdown">
                <button class="header-icon-btn" aria-label="Account menu" aria-expanded="false">
                    <i class="fa-regular fa-user"></i>
                </button>
                <div class="dropdown-menu dropdown-menu--right">
                    <div class="dropdown-user-info">
                        <span class="dropdown-user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                    <a href="<?= SITE_URL ?>/profile" class="dropdown-item"><i class="fa-regular fa-user fa-sm"></i> Profile</a>
                    <a href="<?= SITE_URL ?>/orders" class="dropdown-item"><i class="fa-regular fa-rectangle-list fa-sm"></i> Orders</a>
                    <a href="<?= SITE_URL ?>/wishlist" class="dropdown-item"><i class="fa-regular fa-heart fa-sm"></i> Wishlist</a>
                    <?php if (isAdmin()): ?>
                    <div class="dropdown-divider"></div>
                    <a href="<?= SITE_URL ?>/admin" class="dropdown-item"><i class="fa-solid fa-gauge fa-sm"></i> Admin Panel</a>
                    <?php endif; ?>
                    <div class="dropdown-divider"></div>
                    <a href="<?= SITE_URL ?>/logout" class="dropdown-item dropdown-item--danger"><i class="fa-solid fa-arrow-right-from-bracket fa-sm"></i> Logout</a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?= SITE_URL ?>/login" class="header-icon-btn" aria-label="Login">
                <i class="fa-regular fa-user"></i>
            </a>
            <?php endif; ?>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu" aria-hidden="true">
    <div class="mobile-menu__inner">
        <a href="<?= SITE_URL ?>/" class="mobile-nav-link">Home</a>
        <a href="<?= SITE_URL ?>/products" class="mobile-nav-link">All Products</a>
        <a href="<?= SITE_URL ?>/products?category=dining-tables" class="mobile-nav-link">Dining Tables</a>
        <a href="<?= SITE_URL ?>/products?category=chairs-seating" class="mobile-nav-link">Chairs & Seating</a>
        <a href="<?= SITE_URL ?>/products?category=bedroom-furniture" class="mobile-nav-link">Bedroom</a>
        <a href="<?= SITE_URL ?>/products?category=coffee-tables" class="mobile-nav-link">Coffee Tables</a>
        <div class="mobile-menu__divider"></div>
        <a href="<?= SITE_URL ?>/cart" class="mobile-nav-link">Cart (<?= getCartCount() ?>)</a>
        <?php if (isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/profile" class="mobile-nav-link">Profile</a>
        <a href="<?= SITE_URL ?>/orders" class="mobile-nav-link">My Orders</a>
        <a href="<?= SITE_URL ?>/logout" class="mobile-nav-link">Logout</a>
        <?php else: ?>
        <a href="<?= SITE_URL ?>/login" class="mobile-nav-link">Login</a>
        <a href="<?= SITE_URL ?>/register" class="mobile-nav-link">Register</a>
        <?php endif; ?>
    </div>
</div>

<main id="main-content">
