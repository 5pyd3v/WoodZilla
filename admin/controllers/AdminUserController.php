<?php
// admin/controllers/AdminUserController.php

class AdminUserController {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $pageTitle   = 'Users';
        $currentPage = 'users';
        $page        = max(1, (int)($_GET['page'] ?? 1));
        $perPage     = 25;
        $offset      = ($page - 1) * $perPage;
        $search      = sanitize($_GET['q'] ?? '');

        $where  = ['u.role = "customer"'];
        $params = [];
        if ($search) {
            $where[] = '(u.name LIKE ? OR u.email LIKE ?)';
            $term = "%$search%";
            $params[] = $term; $params[] = $term;
        }
        $whereStr = implode(' AND ', $where);
        $params[] = $perPage; $params[] = $offset;

        $stmt = $this->pdo->prepare("
            SELECT u.*, COUNT(DISTINCT o.id) AS order_count, SUM(o.total) AS total_spent
            FROM users u LEFT JOIN orders o ON o.user_id = u.id
            WHERE $whereStr GROUP BY u.id ORDER BY u.created_at DESC LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $users = $stmt->fetchAll();

        require __DIR__ . '/../views/users.php';
    }

    public function toggle(int $id): void {
        $this->pdo->prepare("UPDATE users SET is_active = !is_active WHERE id=? AND role='customer'")->execute([$id]);
        $_SESSION['admin_success'] = 'User status updated.';
        redirect(SITE_URL . '/admin/users');
    }

    public function reviews(): void {
        $pageTitle   = 'Reviews';
        $currentPage = 'reviews';

        $reviews = $this->pdo->query("
            SELECT r.*, u.name AS user_name, p.name AS product_name, p.slug AS product_slug
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            JOIN products p ON r.product_id = p.id
            ORDER BY r.created_at DESC
        ")->fetchAll();

        require __DIR__ . '/../views/reviews.php';
    }

    public function toggleReview(int $id): void {
        $this->pdo->prepare("UPDATE reviews SET is_approved = !is_approved WHERE id=?")->execute([$id]);
        redirect(SITE_URL . '/admin/reviews');
    }

    public function deleteReview(int $id): void {
        $this->pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([$id]);
        $_SESSION['admin_success'] = 'Review deleted.';
        redirect(SITE_URL . '/admin/reviews');
    }
}
