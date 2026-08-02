<?php
// index.php — Woodzilla Main Router

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/Cart.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Order.php';

// Simple URL routing
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip the base path — handles both /woodzilla/ and root installs
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
$uri = '/' . ltrim(rtrim($uri, '/'), '/');
if ($uri === '//') $uri = '/';

$method = $_SERVER['REQUEST_METHOD'];

// Route map
$routes = [
    'GET' => [
        '/'              => 'home',
        '/products'      => 'products',
        '/product'       => 'productDetail',
        '/cart'          => 'cart',
        '/checkout'      => 'checkout',
        '/login'         => 'login',
        '/register'      => 'register',
        '/logout'        => 'logout',
        '/profile'       => 'profile',
        '/orders'        => 'orders',
        '/wishlist'      => 'wishlist',
        '/order-success' => 'orderSuccess',
    ],
    'POST' => [
        '/login'         => 'loginPost',
        '/register'      => 'registerPost',
        '/checkout'      => 'checkoutPost',
        '/profile'       => 'profilePost',
    ],
];

// Match route
$action = $routes[$method][$uri] ?? null;
if (!$action) {
    // Check for dynamic routes
    if (str_starts_with($uri, '/product/')) {
        $action = 'productDetail';
    } elseif ($uri === '/404') {
        $action = 'notFound';
    } else {
        $action = 'notFound';
    }
}

// Execute action
switch ($action) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case 'products':
        require_once __DIR__ . '/controllers/ProductController.php';
        (new ProductController())->index();
        break;

    case 'productDetail':
        $slug = basename($uri);
        require_once __DIR__ . '/controllers/ProductController.php';
        (new ProductController())->detail($slug);
        break;

    case 'cart':
        require_once __DIR__ . '/controllers/CartController.php';
        (new CartController())->index();
        break;

    case 'checkout':
        requireLogin();
        require_once __DIR__ . '/controllers/CheckoutController.php';
        (new CheckoutController())->index();
        break;

    case 'checkoutPost':
        requireLogin();
        require_once __DIR__ . '/controllers/CheckoutController.php';
        (new CheckoutController())->process();
        break;

    case 'orderSuccess':
        requireLogin();
        require_once __DIR__ . '/controllers/CheckoutController.php';
        (new CheckoutController())->success();
        break;

    case 'login':
        if (isLoggedIn()) redirect(SITE_URL . '/profile');
        require_once __DIR__ . '/views/auth/login.php';
        break;

    case 'loginPost':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'register':
        if (isLoggedIn()) redirect(SITE_URL . '/profile');
        require_once __DIR__ . '/views/auth/register.php';
        break;

    case 'registerPost':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->register();
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'profile':
        requireLogin();
        require_once __DIR__ . '/controllers/ProfileController.php';
        (new ProfileController())->index();
        break;

    case 'profilePost':
        requireLogin();
        require_once __DIR__ . '/controllers/ProfileController.php';
        (new ProfileController())->update();
        break;

    case 'orders':
        requireLogin();
        require_once __DIR__ . '/controllers/ProfileController.php';
        (new ProfileController())->orders();
        break;

    case 'wishlist':
        requireLogin();
        require_once __DIR__ . '/controllers/ProfileController.php';
        (new ProfileController())->wishlist();
        break;

    default:
        http_response_code(404);
        include __DIR__ . '/views/404.php';
}
