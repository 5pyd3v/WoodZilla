<?php
// admin/controllers/AdminDiscountController.php

class AdminDiscountController {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $pageTitle   = 'Discounts';
        $currentPage = 'discounts';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->save(); return;
        }

        $discounts = $this->pdo->query("SELECT * FROM discounts ORDER BY type, created_at DESC")->fetchAll();
        $editing   = null;
        if (!empty($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM discounts WHERE id=?");
            $stmt->execute([(int)$_GET['edit']]);
            $editing = $stmt->fetch();
        }
        require __DIR__ . '/../views/discounts.php';
    }

    public function save(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $type     = in_array($_POST['type'] ?? '', ['time_based','quantity_based']) ? $_POST['type'] : 'time_based';
        $name     = sanitize($_POST['name'] ?? '');
        $percent  = (float)($_POST['discount_percent'] ?? 0);
        $minQty   = $type === 'quantity_based' ? (int)($_POST['min_quantity'] ?? 1) : null;
        $start    = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $end      = !empty($_POST['end_date'])   ? $_POST['end_date']   : null;
        $active   = isset($_POST['is_active']) ? 1 : 0;

        // Applies-to scope
        $appliesTo = $_POST['applies_to'] === 'specific' ? 'specific' : 'all';
        $productIds = null;
        if ($appliesTo === 'specific') {
            $rawIds = $_POST['product_ids'] ?? [];
            $cleanIds = array_filter(array_map('intval', (array)$rawIds));
            $productIds = empty($cleanIds) ? null : implode(',', $cleanIds);
            if (!$productIds) $appliesTo = 'all'; // fallback if nothing selected
        }

        if (empty($name) || $percent <= 0) {
            $_SESSION['admin_error'] = 'Name and discount % are required.';
            redirect(SITE_URL . '/admin/discounts');
        }

        // Check if applies_to column exists (migration may not have run)
        $pdo = $this->pdo;
        $cols = $pdo->query("SHOW COLUMNS FROM discounts LIKE 'applies_to'")->fetchAll();
        $hasNewCols = !empty($cols);

        if ($id) {
            if ($hasNewCols) {
                $pdo->prepare("UPDATE discounts SET name=?,type=?,discount_percent=?,min_quantity=?,start_date=?,end_date=?,is_active=?,applies_to=?,product_ids=? WHERE id=?")
                    ->execute([$name,$type,$percent,$minQty,$start,$end,$active,$appliesTo,$productIds,$id]);
            } else {
                $pdo->prepare("UPDATE discounts SET name=?,type=?,discount_percent=?,min_quantity=?,start_date=?,end_date=?,is_active=? WHERE id=?")
                    ->execute([$name,$type,$percent,$minQty,$start,$end,$active,$id]);
            }
            $_SESSION['admin_success'] = 'Discount updated.';
        } else {
            if ($hasNewCols) {
                $pdo->prepare("INSERT INTO discounts (name,type,discount_percent,min_quantity,start_date,end_date,is_active,applies_to,product_ids) VALUES (?,?,?,?,?,?,?,?,?)")
                    ->execute([$name,$type,$percent,$minQty,$start,$end,$active,$appliesTo,$productIds]);
            } else {
                $pdo->prepare("INSERT INTO discounts (name,type,discount_percent,min_quantity,start_date,end_date,is_active) VALUES (?,?,?,?,?,?,?)")
                    ->execute([$name,$type,$percent,$minQty,$start,$end,$active]);
            }
            $_SESSION['admin_success'] = 'Discount created.';
        }
        redirect(SITE_URL . '/admin/discounts');
    }

    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM discounts WHERE id=?")->execute([$id]);
        $_SESSION['admin_success'] = 'Discount deleted.';
        redirect(SITE_URL . '/admin/discounts');
    }

    public function toggle(int $id): void {
        $this->pdo->prepare("UPDATE discounts SET is_active = !is_active WHERE id=?")->execute([$id]);
        redirect(SITE_URL . '/admin/discounts');
    }

    // ── Coupons ──────────────────────────────────────────

    public function coupons(): void {
        $pageTitle   = 'Coupons';
        $currentPage = 'coupons';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveCoupon(); return;
        }

        $coupons = $this->pdo->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
        $editing = null;
        if (!empty($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM coupons WHERE id=?");
            $stmt->execute([(int)$_GET['edit']]);
            $editing = $stmt->fetch();
        }
        require __DIR__ . '/../views/coupons.php';
    }

    public function saveCoupon(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $code     = strtoupper(sanitize($_POST['code'] ?? ''));
        $type     = in_array($_POST['type'] ?? '', ['percentage','fixed']) ? $_POST['type'] : 'percentage';
        $value    = (float)($_POST['value'] ?? 0);
        $minOrder = (float)($_POST['min_order'] ?? 0);
        $maxUses  = !empty($_POST['max_uses']) ? (int)$_POST['max_uses'] : null;
        $start    = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $end      = !empty($_POST['end_date'])   ? $_POST['end_date']   : null;
        $active   = isset($_POST['is_active']) ? 1 : 0;

        if (empty($code) || $value <= 0) {
            $_SESSION['admin_error'] = 'Code and value are required.';
            redirect(SITE_URL . '/admin/coupons');
        }

        if ($id) {
            $this->pdo->prepare("UPDATE coupons SET code=?,type=?,value=?,min_order=?,max_uses=?,start_date=?,end_date=?,is_active=? WHERE id=?")
                ->execute([$code, $type, $value, $minOrder, $maxUses, $start, $end, $active, $id]);
            $_SESSION['admin_success'] = 'Coupon updated.';
        } else {
            // Check duplicate
            $stmt = $this->pdo->prepare("SELECT id FROM coupons WHERE code=?");
            $stmt->execute([$code]);
            if ($stmt->fetch()) {
                $_SESSION['admin_error'] = 'Coupon code already exists.';
                redirect(SITE_URL . '/admin/coupons');
            }
            $this->pdo->prepare("INSERT INTO coupons (code,type,value,min_order,max_uses,start_date,end_date,is_active) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([$code, $type, $value, $minOrder, $maxUses, $start, $end, $active]);
            $_SESSION['admin_success'] = 'Coupon created.';
        }
        redirect(SITE_URL . '/admin/coupons');
    }

    public function deleteCoupon(int $id): void {
        $this->pdo->prepare("DELETE FROM coupons WHERE id=?")->execute([$id]);
        $_SESSION['admin_success'] = 'Coupon deleted.';
        redirect(SITE_URL . '/admin/coupons');
    }
}
