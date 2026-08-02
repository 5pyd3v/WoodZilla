<?php
// controllers/CartController.php
class CartController {
    public function index(): void {
        $cart = new Cart();
        $summary = $cart->getSummary();
        $timedDiscount = getActiveTimedDiscount();
        $qtyDiscounts = getQuantityDiscounts();
        require_once __DIR__ . '/../views/cart.php';
    }
}
