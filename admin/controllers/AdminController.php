<?php
// admin/controllers/AdminController.php

class AdminController {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function dashboard(): void {
        $pageTitle  = 'Dashboard';
        $currentPage = 'dashboard';

        $orderModel = new Order();
        $stats = $orderModel->getStats();

        // Product count
        $productCount = $this->pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
        $userCount    = $this->pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
        $lowStock     = $this->pdo->query("SELECT COUNT(*) FROM product_materials WHERE stock > 0 AND stock <= 5")->fetchColumn();

        // Recent orders
        $recentOrders = $this->pdo->query("
            SELECT o.*, u.name AS customer_name
            FROM orders o LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC LIMIT 8
        ")->fetchAll();

        // Monthly revenue (last 6 months)
        $monthlyRevenue = $this->pdo->query("
            SELECT DATE_FORMAT(created_at,'%b %Y') AS month, SUM(total) AS revenue, COUNT(*) AS orders
            FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY created_at ASC
        ")->fetchAll();

        // Top products
        $topProducts = $this->pdo->query("
            SELECT p.name, SUM(oi.quantity) AS sold, SUM(oi.subtotal) AS revenue
            FROM order_items oi JOIN products p ON oi.product_id = p.id
            GROUP BY oi.product_id ORDER BY sold DESC LIMIT 5
        ")->fetchAll();

        require __DIR__ . '/../views/dashboard.php';
    }

    public function categories(): void {
        $pageTitle   = 'Categories';
        $currentPage = 'categories';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveCategory();
            return;
        }

        $categories = $this->pdo->query("
            SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id ORDER BY c.sort_order
        ")->fetchAll();

        $editing = null;
        if (!empty($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([(int)$_GET['edit']]);
            $editing = $stmt->fetch();
        }

        require __DIR__ . '/../views/categories.php';
    }

    public function saveCategory(): void {
        $id   = (int)($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $slug = slugify($name);

        if (empty($name)) {
            $_SESSION['admin_error'] = 'Category name is required.';
            redirect(SITE_URL . '/admin/categories');
        }

        $existingImage = '';
        if ($id) {
            $imgStmt = $this->pdo->prepare("SELECT image FROM categories WHERE id = ?");
            $imgStmt->execute([$id]);
            $existingImage = (string)($imgStmt->fetchColumn() ?: '');
        }

        $imageUrl = $existingImage;
        if (!empty($_FILES['image_file']['tmp_name'])) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $_SESSION['admin_error'] = 'Invalid image format. Allowed: jpg, jpeg, png, webp, gif.';
                redirect(SITE_URL . '/admin/categories');
            }

            $uploadDir = UPLOAD_PATH . 'categories/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = 'cat_' . uniqid('', true) . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $fileName)) {
                $imageUrl = UPLOAD_URL . 'categories/' . $fileName;
            }
        }

        if ($id) {
            $this->pdo->prepare("UPDATE categories SET name=?,slug=?,description=?,image=?,sort_order=? WHERE id=?")
                ->execute([$name, $slug, $desc, $imageUrl, $sort, $id]);
            $_SESSION['admin_success'] = 'Category updated.';
        } else {
            $this->pdo->prepare("INSERT INTO categories (name,slug,description,image,sort_order) VALUES (?,?,?,?,?)")
                ->execute([$name, $slug, $desc, $imageUrl, $sort]);
            $_SESSION['admin_success'] = 'Category created.';
        }
        redirect(SITE_URL . '/admin/categories');
    }

    public function deleteCategory(int $id): void {
        $this->pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
        $_SESSION['admin_success'] = 'Category deleted.';
        redirect(SITE_URL . '/admin/categories');
    }

    public function materials(): void {
        $pageTitle   = 'Materials';
        $currentPage = 'materials';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveMaterial();
            return;
        }

        $materials = $this->pdo->query("SELECT * FROM materials ORDER BY name")->fetchAll();

        $editing = null;
        if (!empty($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM materials WHERE id = ?");
            $stmt->execute([(int)$_GET['edit']]);
            $editing = $stmt->fetch();
        }

        require __DIR__ . '/../views/materials.php';
    }

    public function saveMaterial(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = sanitize($_POST['name'] ?? '');
        $desc     = sanitize($_POST['description'] ?? '');
        $origin   = sanitize($_POST['origin'] ?? '');
        $hardness = $_POST['hardness'] ?? 'medium';

        if (empty($name)) {
            $_SESSION['admin_error'] = 'Material name is required.';
            redirect(SITE_URL . '/admin/materials');
        }

        if ($id) {
            $this->pdo->prepare("UPDATE materials SET name=?,description=?,origin=?,hardness=? WHERE id=?")
                ->execute([$name, $desc, $origin, $hardness, $id]);
            $_SESSION['admin_success'] = 'Material updated.';
        } else {
            $this->pdo->prepare("INSERT INTO materials (name,description,origin,hardness) VALUES (?,?,?,?)")
                ->execute([$name, $desc, $origin, $hardness]);
            $_SESSION['admin_success'] = 'Material created.';
        }
        redirect(SITE_URL . '/admin/materials');
    }

    public function deleteMaterial(int $id): void {
        $this->pdo->prepare("DELETE FROM materials WHERE id = ?")->execute([$id]);
        $_SESSION['admin_success'] = 'Material deleted.';
        redirect(SITE_URL . '/admin/materials');
    }
}
