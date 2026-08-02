<?php
// admin/index.php — Admin Panel Router

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';

requireAdmin();

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip base path dynamically
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
$uri = '/' . ltrim(rtrim($uri, '/'), '/');
if ($uri === '//') $uri = '/';
$method = $_SERVER['REQUEST_METHOD'];

require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/AdminProductController.php';
require_once __DIR__ . '/controllers/AdminOrderController.php';
require_once __DIR__ . '/controllers/AdminDiscountController.php';
require_once __DIR__ . '/controllers/AdminBannerController.php';
require_once __DIR__ . '/controllers/AdminUserController.php';
require_once __DIR__ . '/controllers/AdminSettingsController.php';

switch (true) {
    case $uri === '/' || $uri === '':
        (new AdminController())->dashboard(); break;

    // Products — POST variants first to avoid GET catch-all matching them
    case $uri === '/products/create' && $method === 'POST':
        (new AdminProductController())->store(); break;
    case $uri === '/products/create' && $method === 'GET':
        (new AdminProductController())->create(); break;
    case preg_match('#^/products/(\d+)/edit$#', $uri, $m) && $method === 'POST':
        (new AdminProductController())->update((int)$m[1]); break;
    case preg_match('#^/products/(\d+)/edit$#', $uri, $m):
        (new AdminProductController())->edit((int)$m[1]); break;
    case preg_match('#^/products/(\d+)/delete$#', $uri, $m):
        (new AdminProductController())->delete((int)$m[1]); break;
    case $uri === '/products':
        (new AdminProductController())->index(); break;

    // Categories
    case $uri === '/categories' && $method === 'POST':
        (new AdminController())->saveCategory(); break;
    case preg_match('#^/categories/(\d+)/delete$#', $uri, $m):
        (new AdminController())->deleteCategory((int)$m[1]); break;
    case $uri === '/categories':
        (new AdminController())->categories(); break;

    // Materials
    case $uri === '/materials' && $method === 'POST':
        (new AdminController())->saveMaterial(); break;
    case preg_match('#^/materials/(\d+)/delete$#', $uri, $m):
        (new AdminController())->deleteMaterial((int)$m[1]); break;
    case $uri === '/materials':
        (new AdminController())->materials(); break;

    // Orders
    case preg_match('#^/orders/(\d+)/status$#', $uri, $m) && $method === 'POST':
        (new AdminOrderController())->updateStatus((int)$m[1]); break;
    case preg_match('#^/orders/(\d+)$#', $uri, $m):
        (new AdminOrderController())->view((int)$m[1]); break;
    case $uri === '/orders':
        (new AdminOrderController())->index(); break;

    // Discounts
    case $uri === '/discounts' && $method === 'POST':
        (new AdminDiscountController())->save(); break;
    case preg_match('#^/discounts/(\d+)/delete$#', $uri, $m):
        (new AdminDiscountController())->delete((int)$m[1]); break;
    case preg_match('#^/discounts/(\d+)/toggle$#', $uri, $m):
        (new AdminDiscountController())->toggle((int)$m[1]); break;
    case $uri === '/discounts':
        (new AdminDiscountController())->index(); break;

    // Coupons
    case $uri === '/coupons' && $method === 'POST':
        (new AdminDiscountController())->saveCoupon(); break;
    case preg_match('#^/coupons/(\d+)/delete$#', $uri, $m):
        (new AdminDiscountController())->deleteCoupon((int)$m[1]); break;
    case $uri === '/coupons':
        (new AdminDiscountController())->coupons(); break;

    // Banners
    case $uri === '/banners' && $method === 'POST':
        (new AdminBannerController())->save(); break;
    case preg_match('#^/banners/(\d+)/delete$#', $uri, $m):
        (new AdminBannerController())->delete((int)$m[1]); break;
    case preg_match('#^/banners/(\d+)/toggle$#', $uri, $m):
        (new AdminBannerController())->toggle((int)$m[1]); break;
    case $uri === '/banners':
        (new AdminBannerController())->index(); break;

    // Users
    case preg_match('#^/users/(\d+)/toggle$#', $uri, $m):
        (new AdminUserController())->toggle((int)$m[1]); break;
    case $uri === '/users':
        (new AdminUserController())->index(); break;

    // Reviews
    case preg_match('#^/reviews/(\d+)/toggle$#', $uri, $m):
        (new AdminUserController())->toggleReview((int)$m[1]); break;
    case preg_match('#^/reviews/(\d+)/delete$#', $uri, $m):
        (new AdminUserController())->deleteReview((int)$m[1]); break;
    case $uri === '/reviews':
        (new AdminUserController())->reviews(); break;

    // Settings
    case $uri === '/settings' && $method === 'POST':
        (new AdminSettingsController())->save(); break;
    case $uri === '/settings':
        (new AdminSettingsController())->index(); break;

    default:
        http_response_code(404);
        echo '<div style="text-align:center;padding:80px;font-family:sans-serif"><h2>404 — Admin page not found</h2><a href="' . SITE_URL . '/admin">← Dashboard</a></div>';
}
