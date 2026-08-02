<?php // views/order-success.php
$pageTitle = 'Order Confirmed';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>
<div class="page-wrap">
    <div class="order-success-page">
        <div>
            <div class="order-success__icon"><i class="fa-solid fa-check"></i></div>
            <h1 class="order-success__title">Order Confirmed!</h1>
            <p class="order-success__number">Order #<?= htmlspecialchars($order['order_number']) ?></p>
            <p style="color:var(--stone);max-width:460px;margin:0 auto 32px;line-height:1.7">
                Thank you for your order! We've received your order and will begin processing it shortly.
                A confirmation will be sent to <strong><?= htmlspecialchars($order['shipping_email']) ?></strong>.
            </p>
            <div style="background:var(--cream);border-radius:var(--radius-lg);padding:32px;max-width:480px;margin:0 auto 36px;text-align:left">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
                    <div><div style="font-size:11px;color:var(--stone);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:4px">Order Total</div><div style="font-family:var(--font-serif);font-size:1.4rem"><?= formatPrice($order['total']) ?></div></div>
                    <div><div style="font-size:11px;color:var(--stone);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:4px">Payment</div><div><?= ucfirst($order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online') ?></div></div>
                    <div><div style="font-size:11px;color:var(--stone);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:4px">Deliver To</div><div><?= htmlspecialchars($order['shipping_city']) ?></div></div>
                    <div><div style="font-size:11px;color:var(--stone);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:4px">Status</div><span class="order-badge order-badge--pending">Pending</span></div>
                </div>
            </div>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                <a href="<?= SITE_URL ?>/orders" class="btn btn--primary">View My Orders</a>
                <a href="<?= SITE_URL ?>/products" class="btn btn--ghost">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
