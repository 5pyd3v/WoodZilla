<?php
// api/product.php — Product material/pricing API

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Product.php';

$action    = $_GET['action'] ?? '';
$productId = (int)($_GET['product_id'] ?? 0);

$model = new Product();

if ($action === 'material' && $productId) {
    $materialId = (int)($_GET['material_id'] ?? 0);
    $qty        = max(1, (int)($_GET['qty'] ?? 1));

    $details = $model->getMaterialDetails($productId, $materialId);
    if (!$details) {
        jsonResponse(['success' => false, 'message' => 'Material not found.'], 404);
    }

    $timedDiscount = getActiveTimedDiscount($productId);
    $qtyDiscounts  = getQuantityDiscounts();
    $calc = calculateDiscount((float)$details['final_price'], $qty, $timedDiscount, $qtyDiscounts);

    jsonResponse([
        'success'         => true,
        'final_price'     => $details['final_price'],
        'final_price_fmt' => formatPrice($details['final_price']),
        'stock'           => (int)$details['stock'],
        'in_stock'        => (int)$details['stock'] > 0,
        'discount_percent'=> $calc['discount_percent'],
        'line_total'      => $calc['total'],
        'line_total_fmt'  => formatPrice($calc['total']),
        'savings_fmt'     => $calc['discount_amount'] > 0 ? formatPrice($calc['discount_amount']) : null,
    ]);
}

jsonResponse(['success' => false, 'message' => 'Invalid request.'], 400);
