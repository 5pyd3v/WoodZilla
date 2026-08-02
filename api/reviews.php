<?php
// api/reviews.php — Reviews API

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Product.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please log in to submit a review.'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid method.'], 405);
}

$productId = (int)($_POST['product_id'] ?? 0);
$rating    = (int)($_POST['rating'] ?? 0);
$title     = sanitize($_POST['title'] ?? '');
$body      = sanitize($_POST['body'] ?? '');

if (!$productId || $rating < 1 || $rating > 5 || empty($body)) {
    jsonResponse(['success' => false, 'message' => 'Please provide a rating and review text.'], 400);
}

try {
    $pdo = Database::getConnection();

    // Check if already reviewed
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$productId, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        jsonResponse(['success' => false, 'message' => 'You have already reviewed this product.'], 400);
    }

    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, title, body) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$productId, $_SESSION['user_id'], $rating, $title, $body]);

    jsonResponse(['success' => true, 'message' => 'Thank you for your review!', 'user_name' => $_SESSION['user_name']]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'An error occurred.'], 500);
}
