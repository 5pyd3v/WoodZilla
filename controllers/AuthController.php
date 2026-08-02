<?php
// controllers/AuthController.php

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields.';
            redirect(SITE_URL . '/login');
        }

        $user = $this->userModel->login($email, $password);
        if (!$user) {
            $_SESSION['error'] = 'Invalid email or password.';
            redirect(SITE_URL . '/login');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Merge guest cart
        $cart = new Cart();
        $cart->mergeSessionCart();

        if ($user['role'] === 'admin') {
            redirect(SITE_URL . '/admin');
        }

        $redirect = $_GET['redirect'] ?? SITE_URL . '/profile';
        redirect($redirect);
    }

    public function register(): void {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all required fields.';
            redirect(SITE_URL . '/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            redirect(SITE_URL . '/register');
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters.';
            redirect(SITE_URL . '/register');
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match.';
            redirect(SITE_URL . '/register');
        }

        $existing = $this->userModel->findByEmail($email);
        if ($existing) {
            $_SESSION['error'] = 'This email is already registered.';
            redirect(SITE_URL . '/register');
        }

        $userId = $this->userModel->create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'phone'    => trim($_POST['phone'] ?? ''),
        ]);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['role'] = 'customer';

        $cart = new Cart();
        $cart->mergeSessionCart();

        $_SESSION['success'] = 'Welcome to Woodzilla, ' . $name . '!';
        redirect(SITE_URL . '/profile');
    }

    public function logout(): void {
        session_destroy();
        redirect(SITE_URL . '/');
    }
}
