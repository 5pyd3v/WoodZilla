<?php
// admin/controllers/AdminOrderController.php

class AdminOrderController {
    private PDO $pdo;
    private Order $model;

    public function __construct() {
        $this->pdo   = Database::getConnection();
        $this->model = new Order();
    }

    public function index(): void {
        $pageTitle   = 'Orders';
        $currentPage = 'orders';
        $status      = sanitize($_GET['status'] ?? '');
        $page        = max(1, (int)($_GET['page'] ?? 1));
        $orders      = $this->model->getAll($page, 20, $status);

        $statusCounts = $this->pdo->query("
            SELECT status, COUNT(*) AS cnt FROM orders GROUP BY status
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        require __DIR__ . '/../views/orders.php';
    }

    public function view(int $id): void {
        $pageTitle   = 'Order Detail';
        $currentPage = 'orders';
        $order       = $this->model->getById($id);
        if (!$order) { redirect(SITE_URL . '/admin/orders'); }
        require __DIR__ . '/../views/order-detail.php';
    }

    public function updateStatus(int $id): void {
        $status = $_POST['status'] ?? '';
        $valid  = ['pending','confirmed','processing','shipped','delivered','cancelled','refunded'];
        if (!in_array($status, $valid)) { redirect(SITE_URL . '/admin/orders/' . $id); }
        $this->model->updateStatus($id, $status);
        $_SESSION['admin_success'] = 'Order status updated.';
        redirect(SITE_URL . '/admin/orders/' . $id);
    }
}
