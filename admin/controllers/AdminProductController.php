<?php
// admin/controllers/AdminProductController.php

class AdminProductController {
    private PDO $pdo;
    private Product $model;

    public function __construct() {
        $this->pdo   = Database::getConnection();
        $this->model = new Product();
    }

    public function index(): void {
        $pageTitle   = 'Products';
        $currentPage = 'products';

        $search = sanitize($_GET['q'] ?? '');
        $catFilter = (int)($_GET['cat'] ?? 0);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $where  = ['p.id > 0'];
        $params = [];
        if ($search) {
            $where[] = '(p.name LIKE ? OR p.sku LIKE ?)';
            $term = "%$search%";
            $params[] = $term; $params[] = $term;
        }
        if ($catFilter) {
            $where[] = 'p.category_id = ?';
            $params[] = $catFilter;
        }
        $whereStr = implode(' AND ', $where);
        $params[] = $perPage; $params[] = $offset;

        $stmt = $this->pdo->prepare("
            SELECT p.*, c.name AS cat_name,
                   (SELECT image_url FROM product_images WHERE product_id=p.id AND is_primary=1 LIMIT 1) AS thumb
            FROM products p JOIN categories c ON p.category_id = c.id
            WHERE $whereStr ORDER BY p.created_at DESC LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        $countParams = array_slice($params, 0, -2);
        $total = (int)$this->pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id=c.id WHERE $whereStr")->execute($countParams) ? $this->pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id=c.id WHERE $whereStr")->execute($countParams) : 0;
        // Simpler total
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id=c.id WHERE $whereStr");
        $countStmt->execute($countParams);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = ceil($total / $perPage);

        $categories = $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        require __DIR__ . '/../views/products.php';
    }

    public function create(): void {
        $pageTitle   = 'Add Product';
        $currentPage = 'products';
        $categories  = $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        $materials   = $this->pdo->query("SELECT * FROM materials ORDER BY name")->fetchAll();
        $product     = null;
        $productMats = [];
        require __DIR__ . '/../views/product-form.php';
    }

    public function store(): void {
        $productId = $this->model->create([
            'category_id'       => (int)$_POST['category_id'],
            'name'              => sanitize($_POST['name'] ?? ''),
            'description'       => sanitize($_POST['description'] ?? ''),
            'short_description' => sanitize($_POST['short_description'] ?? ''),
            'base_price'        => (float)($_POST['base_price'] ?? 0),
            'sku'               => sanitize($_POST['sku'] ?? ''),
            'dimensions'        => sanitize($_POST['dimensions'] ?? ''),
            'featured'          => isset($_POST['featured']) ? 1 : 0,
            'trending'          => isset($_POST['trending']) ? 1 : 0,
        ]);

        // Handle images
        $this->saveImages($productId);

        // Handle materials
        $this->saveMaterials($productId);

        $_SESSION['admin_success'] = 'Product created successfully.';
        redirect(SITE_URL . '/admin/products');
    }

    public function edit(int $id): void {
        $pageTitle   = 'Edit Product';
        $currentPage = 'products';
        $product     = $this->model->getById($id);
        if (!$product) { redirect(SITE_URL . '/admin/products'); }

        $product['images'] = $this->pdo->prepare("SELECT * FROM product_images WHERE product_id=? ORDER BY sort_order")->execute([$id]) ? [] : [];
        $imgStmt = $this->pdo->prepare("SELECT * FROM product_images WHERE product_id=? ORDER BY sort_order");
        $imgStmt->execute([$id]);
        $product['images'] = $imgStmt->fetchAll();

        $categories  = $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        $materials   = $this->pdo->query("SELECT * FROM materials ORDER BY name")->fetchAll();
        $productMats = $this->model->getMaterials($id);
        require __DIR__ . '/../views/product-form.php';
    }

    public function update(int $id): void {
        $this->model->update($id, [
            'category_id'       => (int)$_POST['category_id'],
            'name'              => sanitize($_POST['name'] ?? ''),
            'description'       => sanitize($_POST['description'] ?? ''),
            'short_description' => sanitize($_POST['short_description'] ?? ''),
            'base_price'        => (float)($_POST['base_price'] ?? 0),
            'sku'               => sanitize($_POST['sku'] ?? ''),
            'dimensions'        => sanitize($_POST['dimensions'] ?? ''),
            'featured'          => isset($_POST['featured']) ? 1 : 0,
            'trending'          => isset($_POST['trending']) ? 1 : 0,
            'is_active'         => isset($_POST['is_active']) ? 1 : 0,
        ]);

        $this->saveImages($id);
        $this->saveMaterials($id);

        $_SESSION['admin_success'] = 'Product updated successfully.';
        redirect(SITE_URL . '/admin/products/' . $id . '/edit');
    }

    public function delete(int $id): void {
        $this->model->delete($id);
        $_SESSION['admin_success'] = 'Product deleted.';
        redirect(SITE_URL . '/admin/products');
    }

    private function saveImages(int $productId): void {
        // URL-based images from form
        $imageUrls = $_POST['image_urls'] ?? [];
        $primaryIdx = (int)($_POST['primary_image'] ?? 0);

        if (!empty($imageUrls)) {
            $this->pdo->prepare("DELETE FROM product_images WHERE product_id = ?")->execute([$productId]);
            $stmt = $this->pdo->prepare("INSERT INTO product_images (product_id,image_url,is_primary,sort_order) VALUES (?,?,?,?)");
            foreach ($imageUrls as $i => $url) {
                $url = trim($url);
                if ($url) $stmt->execute([$productId, sanitize($url), $i === $primaryIdx ? 1 : 0, $i]);
            }
        }

        // File uploads
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = UPLOAD_PATH . 'products/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $stmt = $this->pdo->prepare("INSERT INTO product_images (product_id,image_url,is_primary,sort_order) VALUES (?,?,0,99)");
            foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['images']['error'][$i] !== 0) continue;
                $ext  = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                $name = uniqid('prod_') . '.' . strtolower($ext);
                if (move_uploaded_file($tmp, $uploadDir . $name)) {
                    $stmt->execute([$productId, UPLOAD_URL . 'products/' . $name]);
                }
            }
        }
    }

    private function saveMaterials(int $productId): void {
        $matIds    = $_POST['mat_id']    ?? [];
        $modifiers = $_POST['mat_price'] ?? [];
        $stocks    = $_POST['mat_stock'] ?? [];

        if (empty($matIds)) return;

        $this->pdo->prepare("DELETE FROM product_materials WHERE product_id = ?")->execute([$productId]);
        $stmt = $this->pdo->prepare("INSERT INTO product_materials (product_id,material_id,price_modifier,stock) VALUES (?,?,?,?)");
        foreach ($matIds as $i => $matId) {
            if (!$matId) continue;
            $stmt->execute([$productId, (int)$matId, (float)($modifiers[$i] ?? 0), (int)($stocks[$i] ?? 0)]);
        }
    }
}
