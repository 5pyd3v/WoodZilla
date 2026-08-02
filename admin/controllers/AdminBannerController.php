<?php
// admin/controllers/AdminBannerController.php

class AdminBannerController {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $pageTitle   = 'Banners';
        $currentPage = 'banners';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->save(); return;
        }

        $banners = $this->pdo->query("SELECT * FROM banners ORDER BY type, sort_order")->fetchAll();
        $editing = null;
        if (!empty($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM banners WHERE id=?");
            $stmt->execute([(int)$_GET['edit']]);
            $editing = $stmt->fetch();
        }
        require __DIR__ . '/../views/banners.php';
    }

    public function save(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $title    = sanitize($_POST['title'] ?? '');
        $subtitle = sanitize($_POST['subtitle'] ?? '');
        $imageUrl = sanitize($_POST['image_url'] ?? '');
        $linkUrl  = sanitize($_POST['link_url'] ?? '');
        $type     = in_array($_POST['type'] ?? '', ['hero','floating','promotional']) ? $_POST['type'] : 'hero';
        $start    = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $end      = !empty($_POST['end_date'])   ? $_POST['end_date']   : null;
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $active   = isset($_POST['is_active']) ? 1 : 0;

        // Handle file upload
        if (!empty($_FILES['image_file']['tmp_name'])) {
            $uploadDir = UPLOAD_PATH . 'banners/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext  = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $name = 'banner_' . uniqid() . '.' . strtolower($ext);
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $name)) {
                $imageUrl = UPLOAD_URL . 'banners/' . $name;
            }
        }

        if (empty($imageUrl)) {
            $_SESSION['admin_error'] = 'Image URL or upload is required.';
            redirect(SITE_URL . '/admin/banners');
        }

        if ($id) {
            $this->pdo->prepare("UPDATE banners SET title=?,subtitle=?,image_url=?,link_url=?,type=?,start_date=?,end_date=?,sort_order=?,is_active=? WHERE id=?")
                ->execute([$title, $subtitle, $imageUrl, $linkUrl, $type, $start, $end, $sort, $active, $id]);
            $_SESSION['admin_success'] = 'Banner updated.';
        } else {
            $this->pdo->prepare("INSERT INTO banners (title,subtitle,image_url,link_url,type,start_date,end_date,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$title, $subtitle, $imageUrl, $linkUrl, $type, $start, $end, $sort, $active]);
            $_SESSION['admin_success'] = 'Banner created.';
        }
        redirect(SITE_URL . '/admin/banners');
    }

    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM banners WHERE id=?")->execute([$id]);
        $_SESSION['admin_success'] = 'Banner deleted.';
        redirect(SITE_URL . '/admin/banners');
    }

    public function toggle(int $id): void {
        $this->pdo->prepare("UPDATE banners SET is_active = !is_active WHERE id=?")->execute([$id]);
        redirect(SITE_URL . '/admin/banners');
    }
}
