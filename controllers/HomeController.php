<?php
// controllers/HomeController.php

class HomeController {
    private Product $productModel;
    private PDO $pdo;

    public function __construct() {
        $this->productModel = new Product();
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $featured    = $this->productModel->getFeatured(8);
        $trending    = $this->productModel->getTrending(6);
        $categories  = $this->getCategories();
        $heroBanners = $this->getBanners('hero');
        $floatBanner = $this->getFloatingBanner();
        $timedDiscount = getActiveTimedDiscount();

        require_once __DIR__ . '/../views/home.php';
    }

    private function getCategories(): array {
        $stmt = $this->pdo->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order");
        return $stmt->fetchAll();
    }

    private function getBanners(string $type): array {
        $stmt = $this->pdo->prepare("
            SELECT * FROM banners WHERE type = ? AND is_active = 1
            AND (start_date IS NULL OR start_date <= NOW())
            AND (end_date IS NULL OR end_date >= NOW())
            ORDER BY sort_order
        ");
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }

    private function getFloatingBanner(): ?array {
        $stmt = $this->pdo->prepare("
            SELECT * FROM banners WHERE type = 'floating' AND is_active = 1
            AND (start_date IS NULL OR start_date <= NOW())
            AND (end_date IS NULL OR end_date >= NOW())
            ORDER BY sort_order LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }
}
