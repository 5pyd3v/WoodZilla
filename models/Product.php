<?php
// models/Product.php

class Product {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function getAll(array $filters = [], int $page = 1, int $perPage = 12): array {
        $where = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'c.slug = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['material'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_materials pm2 JOIN materials m2 ON pm2.material_id = m2.id WHERE pm2.product_id = p.id AND m2.name = ?)';
            $params[] = $filters['material'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'p.base_price >= ?';
            $params[] = (float)$filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'p.base_price <= ?';
            $params[] = (float)$filters['max_price'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            $params[] = $term; $params[] = $term; $params[] = $term;
        }

        $orderBy = match($filters['sort'] ?? 'latest') {
            'price_asc'  => 'p.base_price ASC',
            'price_desc' => 'p.base_price DESC',
            'popular'    => 'p.views DESC',
            default      => 'p.created_at DESC',
        };

        $offset = ($page - 1) * $perPage;
        $whereStr = implode(' AND ', $where);

        $sql = "
            SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   pi.image_url AS primary_image,
                   AVG(r.rating) AS avg_rating,
                   COUNT(DISTINCT r.id) AS review_count
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            LEFT JOIN reviews r ON r.product_id = p.id AND r.is_approved = 1
            WHERE {$whereStr}
            GROUP BY p.id
            ORDER BY {$orderBy}
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // Count total
        $countSql = "SELECT COUNT(DISTINCT p.id) FROM products p JOIN categories c ON p.category_id = c.id WHERE {$whereStr}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        return ['products' => $products, 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public function getBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p JOIN categories c ON p.category_id = c.id
            WHERE p.slug = ? AND p.is_active = 1
        ");
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
        if (!$product) return null;

        // Increment views
        $this->pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?")->execute([$product['id']]);

        $product['images']    = $this->getImages($product['id']);
        $product['materials'] = $this->getMaterials($product['id']);
        $product['reviews']   = $this->getReviews($product['id']);
        $product['avg_rating'] = $this->getAverageRating($product['id']);
        $product['related']   = $this->getRelated($product['id'], $product['category_id']);

        return $product;
    }

    public function getById(int $id): ?array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.name AS category_name,
                   pi.image_url AS primary_image
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if ($product) {
            $product['materials'] = $this->getMaterials($id);
        }
        return $product ?: null;
    }

    public function getFeatured(int $limit = 8): array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.name AS category_name,
                   pi.image_url AS primary_image,
                   AVG(r.rating) AS avg_rating,
                   COUNT(DISTINCT r.id) AS review_count
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            LEFT JOIN reviews r ON r.product_id = p.id AND r.is_approved = 1
            WHERE p.featured = 1 AND p.is_active = 1
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getTrending(int $limit = 6): array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.name AS category_name,
                   pi.image_url AS primary_image,
                   AVG(r.rating) AS avg_rating
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            LEFT JOIN reviews r ON r.product_id = p.id AND r.is_approved = 1
            WHERE p.trending = 1 AND p.is_active = 1
            GROUP BY p.id
            ORDER BY p.views DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function search(string $query, int $limit = 10): array {
        $term = '%' . $query . '%';
        $stmt = $this->pdo->prepare("
            SELECT p.id, p.name, p.slug, p.base_price,
                   c.name AS category_name,
                   pi.image_url AS primary_image
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE p.is_active = 1 AND (p.name LIKE ? OR p.short_description LIKE ? OR c.name LIKE ?)
            GROUP BY p.id
            LIMIT ?
        ");
        $stmt->execute([$term, $term, $term, $limit]);
        return $stmt->fetchAll();
    }

    public function getMaterials(int $productId): array {
        $stmt = $this->pdo->prepare("
            SELECT pm.*, m.name AS material_name, m.description AS material_desc, m.hardness
            FROM product_materials pm
            JOIN materials m ON pm.material_id = m.id
            WHERE pm.product_id = ?
            ORDER BY pm.price_modifier ASC
        ");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getMaterialDetails(int $productId, int $materialId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT pm.*, m.name AS material_name, p.base_price
            FROM product_materials pm
            JOIN materials m ON pm.material_id = m.id
            JOIN products p ON pm.product_id = p.id
            WHERE pm.product_id = ? AND pm.material_id = ?
        ");
        $stmt->execute([$productId, $materialId]);
        $row = $stmt->fetch();
        if ($row) {
            $row['final_price'] = $row['base_price'] + $row['price_modifier'];
        }
        return $row ?: null;
    }

    private function getImages(int $productId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getReviews(int $productId): array {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.name AS user_name, u.avatar
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ? AND r.is_approved = 1
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating(int $productId): array {
        $stmt = $this->pdo->prepare("
            SELECT AVG(rating) AS avg, COUNT(*) AS count FROM reviews
            WHERE product_id = ? AND is_approved = 1
        ");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    }

    private function getRelated(int $productId, int $categoryId, int $limit = 4): array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, pi.image_url AS primary_image
            FROM products p
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
            LIMIT ?
        ");
        $stmt->execute([$categoryId, $productId, $limit]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO products (category_id, name, slug, description, short_description, base_price, sku, dimensions, featured, trending)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['category_id'], $data['name'], slugify($data['name']),
            $data['description'], $data['short_description'], $data['base_price'],
            $data['sku'], $data['dimensions'],
            $data['featured'] ?? 0, $data['trending'] ?? 0
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE products SET category_id=?, name=?, description=?, short_description=?,
            base_price=?, sku=?, dimensions=?, featured=?, trending=?, is_active=?
            WHERE id=?
        ");
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['description'],
            $data['short_description'], $data['base_price'], $data['sku'],
            $data['dimensions'], $data['featured'] ?? 0, $data['trending'] ?? 0,
            $data['is_active'] ?? 1, $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function addImage(int $productId, string $imageUrl, bool $isPrimary = false): void {
        if ($isPrimary) {
            $this->pdo->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?")->execute([$productId]);
        }
        $stmt = $this->pdo->prepare("INSERT INTO product_images (product_id, image_url, is_primary) VALUES (?, ?, ?)");
        $stmt->execute([$productId, $imageUrl, $isPrimary ? 1 : 0]);
    }

    public function saveMaterials(int $productId, array $materials): void {
        $this->pdo->prepare("DELETE FROM product_materials WHERE product_id = ?")->execute([$productId]);
        $stmt = $this->pdo->prepare("INSERT INTO product_materials (product_id, material_id, price_modifier, stock) VALUES (?, ?, ?, ?)");
        foreach ($materials as $m) {
            $stmt->execute([$productId, $m['material_id'], $m['price_modifier'], $m['stock']]);
        }
    }
}
