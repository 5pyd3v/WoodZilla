<?php
// admin/controllers/AdminSettingsController.php

class AdminSettingsController {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function index(): void {
        $pageTitle   = 'Settings';
        $currentPage = 'settings';
        $settings    = $this->pdo->query("SELECT `key`, `value` FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
        require __DIR__ . '/../views/settings.php';
    }

    public function save(): void {
        $allowed = [
            'site_name', 'whatsapp_number', 'whatsapp_default_message',
            'shipping_cost', 'free_shipping_threshold', 'currency', 'currency_symbol',
            'meta_description', 'contact_email', 'contact_phone', 'address',
        ];

        $stmt = $this->pdo->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)");
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $stmt->execute([$key, sanitize($_POST[$key])]);
            }
        }
        $_SESSION['admin_success'] = 'Settings saved successfully.';
        redirect(SITE_URL . '/admin/settings');
    }
}
