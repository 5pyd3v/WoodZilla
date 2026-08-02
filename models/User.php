<?php
// models/User.php

class User {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT id, name, email, phone, address, role, avatar, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            sanitize($data['name']),
            strtolower(trim($data['email'])),
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['phone'] ?? null
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [];
        $allowed = ['name', 'phone', 'address'];
        foreach ($allowed as $f) {
            if (isset($data[$f])) {
                $fields[] = "{$f} = ?";
                $params[]  = sanitize($data[$f]);
            }
        }
        if (empty($fields)) return false;
        $params[] = $id;
        return $this->pdo->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?")->execute($params);
    }

    public function changePassword(int $id, string $newPassword): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public function login(string $email, string $password): ?array {
        $user = $this->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) return null;
        if (!$user['is_active']) return null;
        return $user;
    }

    public function getOrders(int $userId): array {
        $stmt = $this->pdo->prepare("
            SELECT o.*, COUNT(oi.id) AS item_count
            FROM orders o
            LEFT JOIN order_items oi ON oi.order_id = o.id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getWishlist(int $userId): array {
        $stmt = $this->pdo->prepare("
            SELECT w.*, p.name, p.slug, p.base_price, pi.image_url AS primary_image
            FROM wishlist w
            JOIN products p ON w.product_id = p.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE w.user_id = ?
            ORDER BY w.added_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function toggleWishlist(int $userId, int $productId): array {
        $stmt = $this->pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $exists = $stmt->fetch();

        if ($exists) {
            $this->pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
            return ['action' => 'removed', 'message' => 'Removed from wishlist'];
        } else {
            $this->pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
            return ['action' => 'added', 'message' => 'Added to wishlist'];
        }
    }

    public function getAllUsers(int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.name, u.email, u.role, u.is_active, u.created_at,
                   COUNT(DISTINCT o.id) AS order_count
            FROM users u
            LEFT JOIN orders o ON o.user_id = u.id
            GROUP BY u.id
            ORDER BY u.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }
}
