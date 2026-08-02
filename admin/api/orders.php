<?php
// admin/api/orders.php — Admin Orders API

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';

if (!isAdmin()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$action = $_POST['action'] ?? '';

if ($action === 'update_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status  = $_POST['status'] ?? '';
    $valid   = ['pending','confirmed','processing','shipped','delivered','cancelled','refunded'];

    if (!$orderId || !in_array($status, $valid)) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $pdo = Database::getConnection();
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $orderId]);
    jsonResponse(['success' => true, 'new_status' => $status]);
}

jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
