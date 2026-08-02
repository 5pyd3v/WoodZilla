<?php
// api/cart.php — Cart AJAX API

session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/User.php';

$cart   = new Cart();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {

        case 'add':
            $productId  = (int)($_POST['product_id'] ?? 0);
            $materialId = !empty($_POST['material_id']) ? (int)$_POST['material_id'] : null;
            $qty        = max(1, (int)($_POST['quantity'] ?? 1));
            if (!$productId) jsonResponse(['success' => false, 'message' => 'Invalid product.'], 400);
            jsonResponse($cart->addItem($productId, $qty, $materialId));
            break;

        case 'update':
            $cartId = (int)($_POST['cart_id'] ?? 0);
            $qty    = (int)($_POST['quantity'] ?? 0);
            if (!$cartId) jsonResponse(['success' => false, 'message' => 'Invalid cart item.'], 400);
            jsonResponse($cart->updateItem($cartId, $qty));
            break;

        case 'remove':
            $cartId = (int)($_POST['cart_id'] ?? 0);
            if (!$cartId) jsonResponse(['success' => false, 'message' => 'Invalid cart item.'], 400);
            jsonResponse($cart->removeItem($cartId));
            break;

        case 'coupon':
            $code = trim($_POST['code'] ?? '');
            jsonResponse($cart->applyCoupon($code));
            break;

        case 'remove_coupon':
            jsonResponse($cart->removeCoupon());
            break;

        case 'summary':
            $s = $cart->getSummary();
            $response = $s;
            $response['subtotal_fmt']       = formatPrice($s['raw_subtotal']);
            $response['product_disc_fmt']   = $s['product_discount_total'] > 0
                                              ? '−' . formatPrice($s['product_discount_total']) : null;
            $response['coupon_fmt']         = $s['coupon_discount'] > 0
                                              ? '−' . formatPrice($s['coupon_discount']) : null;
            $response['total_discount_fmt'] = $s['total_discount'] > 0
                                              ? '−' . formatPrice($s['total_discount']) : null;
            $response['shipping_fmt']       = $s['shipping'] > 0 ? formatPrice($s['shipping']) : 'FREE';
            $response['total_fmt']          = formatPrice($s['total']);
            foreach ($response['items'] as &$item) {
                $item['line_total_fmt'] = formatPrice($item['line_total']);
                $item['unit_price_fmt'] = formatPrice($item['unit_price']);
                $item['raw_line_fmt']   = formatPrice($item['unit_price'] * $item['quantity']);
            }
            unset($item);
            jsonResponse($response);
            break;

        case 'count':
            jsonResponse(['count' => getCartCount()]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Unknown action.'], 400);
    }
} catch (Exception $e) {
    error_log('Cart API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
}
