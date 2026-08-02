<?php
// api/search.php — Live Search API

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Product.php';

$query = trim($_GET['q'] ?? '');
if (strlen($query) < 2) {
    jsonResponse(['results' => []]);
}

$model   = new Product();
$results = $model->search($query, 8);

foreach ($results as &$r) {
    $r['price_fmt'] = formatPrice($r['base_price']);
    $r['url']       = SITE_URL . '/product/' . $r['slug'];
}

jsonResponse(['results' => $results]);
