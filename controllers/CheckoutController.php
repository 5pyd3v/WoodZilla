<?php
// controllers/CheckoutController.php

class CheckoutController {
    public function index(): void {
        $cart    = new Cart();
        $summary = $cart->getSummary();
        if (empty($summary['items'])) {
            redirect(SITE_URL . '/cart');
        }
        $user = (new User())->findById($_SESSION['user_id']);
        require_once __DIR__ . '/../views/checkout.php';
    }

    public function process(): void {
        $cart    = new Cart();
        $summary = $cart->getSummary();

        if (empty($summary['items'])) {
            redirect(SITE_URL . '/cart');
        }

        // Required fields
        $required = ['name', 'email', 'phone', 'address', 'city', 'payment_method'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['checkout_error'] = 'Please fill in all required fields.';
                redirect(SITE_URL . '/checkout');
            }
        }

        // Validate email
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['checkout_error'] = 'Please enter a valid email address.';
            redirect(SITE_URL . '/checkout');
        }

        // Summary already includes coupon — just use it directly
        // (Cart::getSummary reads $_SESSION['coupon'] automatically)
        $couponId = isset($summary['coupon']['id']) ? (int)$summary['coupon']['id'] : null;

        $orderData = [
            'user_id'        => $_SESSION['user_id'],
            'payment_method' => in_array($_POST['payment_method'], ['cod', 'online'])
                                 ? $_POST['payment_method'] : 'cod',
            'coupon_id'      => $couponId,
            'name'           => $_POST['name'],
            'email'          => $_POST['email'],
            'phone'          => $_POST['phone'],
            'address'        => $_POST['address'],
            'city'           => $_POST['city'],
            'state'          => $_POST['state']   ?? '',
            'zip'            => $_POST['zip']     ?? '',
            'country'        => $_POST['country'] ?? 'Pakistan',
            'notes'          => $_POST['notes']   ?? '',
        ];

        try {
            $orderModel = new Order();
            $orderId    = $orderModel->create($orderData, $summary['items'], $summary);

            $cart->clear();
            unset($_SESSION['coupon']);

            $order = $orderModel->getById($orderId);
            redirect(SITE_URL . '/order-success?order=' . urlencode($order['order_number']));
        } catch (Exception $e) {
            error_log('Order creation failed: ' . $e->getMessage());
            $_SESSION['checkout_error'] = 'An error occurred. Please try again.';
            redirect(SITE_URL . '/checkout');
        }
    }

    public function success(): void {
        $orderNumber = $_GET['order'] ?? '';
        $order       = (new Order())->getByOrderNumber($orderNumber);

        if (!$order || (int)$order['user_id'] !== (int)$_SESSION['user_id']) {
            redirect(SITE_URL . '/orders');
        }
        require_once __DIR__ . '/../views/order-success.php';
    }
}
