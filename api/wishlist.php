<?php
// api/wishlist.php

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/User.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please log in.'], 401);
}

$productId = (int)($_POST['product_id'] ?? 0);
if (!$productId) jsonResponse(['success' => false, 'message' => 'Invalid product.'], 400);

$result = (new User())->toggleWishlist($_SESSION['user_id'], $productId);
jsonResponse(array_merge(['success' => true], $result));
