<?php
// controllers/ProfileController.php

class ProfileController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index(): void {
        $user = $this->userModel->findById($_SESSION['user_id']);
        require_once __DIR__ . '/../views/profile.php';
    }

    public function update(): void {
        $this->userModel->update($_SESSION['user_id'], [
            'name'    => $_POST['name'] ?? '',
            'phone'   => $_POST['phone'] ?? '',
            'address' => $_POST['address'] ?? '',
        ]);

        if (!empty($_POST['new_password'])) {
            if (strlen($_POST['new_password']) < 8) {
                $_SESSION['error'] = 'Password must be at least 8 characters.';
            } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
                $_SESSION['error'] = 'Passwords do not match.';
            } else {
                $this->userModel->changePassword($_SESSION['user_id'], $_POST['new_password']);
                $_SESSION['success'] = 'Profile and password updated.';
            }
        } else {
            $_SESSION['success'] = 'Profile updated successfully.';
        }
        redirect(SITE_URL . '/profile');
    }

    public function orders(): void {
        $orders = $this->userModel->getOrders($_SESSION['user_id']);
        require_once __DIR__ . '/../views/orders.php';
    }

    public function wishlist(): void {
        $wishlist = $this->userModel->getWishlist($_SESSION['user_id']);
        require_once __DIR__ . '/../views/wishlist.php';
    }
}
