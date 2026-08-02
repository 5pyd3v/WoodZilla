<?php
// config/helpers.php — Shared Utility Functions

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function generateOrderNumber(): string {
    return 'WZ-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/login');
        exit;
    }
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getActiveTimedDiscount(?int $productId = null): ?array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        SELECT * FROM discounts
        WHERE type = 'time_based' AND is_active = 1
          AND (start_date IS NULL OR start_date <= NOW())
          AND (end_date IS NULL OR end_date >= NOW())
        ORDER BY discount_percent DESC
    ");
    $stmt->execute();
    $all = $stmt->fetchAll();

    foreach ($all as $discount) {
        $appliesTo  = $discount['applies_to'] ?? 'all';
        $productIds = $discount['product_ids'] ?? null;

        if ($appliesTo === 'all' || $productId === null) {
            return $discount;
        }
        // Specific products — check if this product is included
        $ids = array_map('intval', explode(',', $productIds ?? ''));
        if (in_array($productId, $ids)) {
            return $discount;
        }
    }
    return null;
}

function getQuantityDiscounts(): array {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        SELECT * FROM discounts
        WHERE type = 'quantity_based' AND is_active = 1
        ORDER BY min_quantity ASC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCartCount(): int {
    $pdo = Database::getConnection();
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $sessionId = session_id();
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE session_id = ?");
        $stmt->execute([$sessionId]);
    }
    return (int)($stmt->fetchColumn() ?? 0);
}

function getSetting(string $key, string $default = ''): string {
    static $settings = [];
    if (empty($settings)) {
        try {
            $pdo  = Database::getConnection();
            $rows = $pdo->query("SELECT `key`, `value` FROM settings")->fetchAll();
            foreach ($rows as $row) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (Exception $e) {
            // DB not available yet - return default
        }
    }
    return $settings[$key] ?? $default;
}

/** Get shipping cost from DB settings (with constant as fallback) */
function getShippingCost(): float {
    $v = getSetting('shipping_cost');
    return $v !== '' ? (float)$v : SHIPPING_COST;
}

/** Get free shipping threshold from DB settings */
function getFreeShippingThreshold(): float {
    $v = getSetting('free_shipping_threshold');
    return $v !== '' ? (float)$v : FREE_SHIPPING_THRESHOLD;
}

/** Get currency symbol from DB settings */
function getCurrencySymbol(): string {
    return getSetting('currency_symbol', CURRENCY_SYMBOL);
}

/** Override formatPrice to always use DB currency symbol */
function formatPrice(float $amount): string {
    return getCurrencySymbol() . ' ' . number_format($amount, 2);
}

function timeAgo(string $datetime): string {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time / 60) . 'm ago';
    if ($time < 86400) return floor($time / 3600) . 'h ago';
    if ($time < 604800) return floor($time / 86400) . 'd ago';
    return date('M j, Y', strtotime($datetime));
}
