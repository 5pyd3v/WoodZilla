<?php
// controllers/ProductController.php

class ProductController {
    private Product $model;
    private PDO $pdo;

    public function __construct() {
        $this->model = new Product();
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $filters = [
            'category'  => $_GET['category'] ?? '',
            'material'  => $_GET['material'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'search'    => $_GET['q'] ?? '',
            'sort'      => $_GET['sort'] ?? 'latest',
        ];
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $result = $this->model->getAll($filters, $page);

        $categories = $this->getCategories();
        $materials  = $this->getMaterials();
        $timedDiscount = getActiveTimedDiscount();

        $products   = $result['products'];
        $totalPages = $result['pages'];
        $totalItems = $result['total'];

        require_once __DIR__ . '/../views/products.php';
    }

    public function detail(string $slug): void {
        $product = $this->model->getBySlug($slug);
        if (!$product) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }
        $timedDiscount  = getActiveTimedDiscount();
        $qtyDiscounts   = getQuantityDiscounts();
        $whatsappNumber = getSetting('whatsapp_number', WHATSAPP_NUMBER);

        require_once __DIR__ . '/../views/product-detail.php';
    }

    private function getCategories(): array {
        return $this->pdo->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll();
    }

    private function getMaterials(): array {
        return $this->pdo->query("SELECT * FROM materials WHERE is_active = 1 ORDER BY name")->fetchAll();
    }
}
