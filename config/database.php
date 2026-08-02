<?php
// config/database.php — Woodzilla Database Configuration

define('DB_HOST', 'localhost');
define('DB_NAME', 'woodzill_woodzilla');
define('DB_USER', 'woodzill_mudassar');
define('DB_PASS', 'r0075pyd3v@A');
define('DB_CHARSET', 'utf8mb4');

define('SITE_URL', 'https://woodzilla.pk');
define('ADMIN_URL', SITE_URL . '/admin');
define('ASSETS_URL', SITE_URL . '/assets');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

define('WHATSAPP_NUMBER', '+923001234567');
define('CURRENCY_SYMBOL', '$');
define('SHIPPING_COST', 15.00);
define('FREE_SHIPPING_THRESHOLD', 500.00);

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log('DB Connection Error: ' . $e->getMessage());
                http_response_code(500);
                die(json_encode(['error' => 'Database connection failed. Please try again later.']));
            }
        }
        return self::$instance;
    }
}
