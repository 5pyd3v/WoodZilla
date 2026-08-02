<?php
// models/Order.php

class Order {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function create(array $data, array $cartItems, array $summary): int {
        $this->pdo->beginTransaction();
        try {
            $orderNumber = generateOrderNumber();

            $stmt = $this->pdo->prepare("
                INSERT INTO orders (user_id, order_number, status, subtotal, discount_amount, shipping_cost, total,
                    coupon_id, payment_method, shipping_name, shipping_email, shipping_phone,
                    shipping_address, shipping_city, shipping_state, shipping_zip, shipping_country, notes)
                VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['user_id'] ?? null, $orderNumber,
                $summary['subtotal'], $summary['discount_total'],
                $summary['shipping'], $summary['total'],
                $data['coupon_id'] ?? null, $data['payment_method'],
                sanitize($data['name']), sanitize($data['email']),
                sanitize($data['phone']), sanitize($data['address']),
                sanitize($data['city']), sanitize($data['state'] ?? ''),
                sanitize($data['zip'] ?? ''), sanitize($data['country'] ?? 'Pakistan'),
                sanitize($data['notes'] ?? '')
            ]);
            $orderId = (int)$this->pdo->lastInsertId();

            // Insert order items
            $itemStmt = $this->pdo->prepare("
                INSERT INTO order_items (order_id, product_id, material_id, product_name, material_name, quantity, unit_price, discount_percent, subtotal)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $orderId, $item['product_id'], $item['material_id'],
                    $item['product_name'], $item['material_name'] ?? null,
                    $item['quantity'], $item['unit_price'],
                    $item['discount_percent'], $item['line_total']
                ]);

                // Reduce stock
                if ($item['material_id']) {
                    $this->pdo->prepare("UPDATE product_materials SET stock = stock - ? WHERE product_id = ? AND material_id = ?")
                        ->execute([$item['quantity'], $item['product_id'], $item['material_id']]);
                }
            }

            // Update coupon usage
            if (!empty($data['coupon_id'])) {
                $this->pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?")->execute([$data['coupon_id']]);
            }

            $this->pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function getById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) return null;
        $order['items'] = $this->getItems($id);
        return $order;
    }

    public function getByOrderNumber(string $number): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
        $stmt->execute([$number]);
        $order = $stmt->fetch();
        if (!$order) return null;
        $order['items'] = $this->getItems($order['id']);
        return $order;
    }

    public function getItems(int $orderId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getAll(int $page = 1, int $perPage = 20, string $status = ''): array {
        $where = $status ? "WHERE o.status = ?" : '';
        $params = $status ? [$status] : [];
        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare("
            SELECT o.*, u.name AS customer_name, u.email AS customer_email,
                   COUNT(oi.id) AS item_count
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN order_items oi ON oi.order_id = o.id
            {$where}
            GROUP BY o.id
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $params[] = $perPage;
        $params[] = $offset;
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getStats(): array {
        $stats = $this->pdo->query("
            SELECT
                COUNT(*) AS total_orders,
                SUM(total) AS total_revenue,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS delivered,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) AS today_orders,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN total ELSE 0 END) AS today_revenue
            FROM orders
        ")->fetch();
        return $stats;
    }
}
