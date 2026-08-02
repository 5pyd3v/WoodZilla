<?php // views/orders.php
$pageTitle = 'My Orders';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>
<div class="page-wrap">
<div class="page-hero" style="height:180px"><div class="container"><h1 class="page-hero__title">My Orders</h1></div></div>
<div class="container">
<div class="account-layout">
    <nav class="account-nav">
        <a href="<?= SITE_URL ?>/profile" class="account-nav__link"><i class="fa-regular fa-user fa-sm"></i> Profile</a>
        <a href="<?= SITE_URL ?>/orders" class="account-nav__link active"><i class="fa-regular fa-rectangle-list fa-sm"></i> Orders</a>
        <a href="<?= SITE_URL ?>/wishlist" class="account-nav__link"><i class="fa-regular fa-heart fa-sm"></i> Wishlist</a>
        <div class="account-nav__divider"></div>
        <a href="<?= SITE_URL ?>/logout" class="account-nav__link" style="color:var(--error)"><i class="fa-solid fa-arrow-right-from-bracket fa-sm"></i> Logout</a>
    </nav>
    <div>
        <div style="font-family:var(--font-serif);font-size:1.6rem;margin-bottom:28px">Order History</div>
        <?php if (empty($orders)): ?>
        <div class="empty-state" style="padding:60px 0">
            <div class="empty-state__icon"><i class="fa-regular fa-rectangle-list"></i></div>
            <div class="empty-state__title">No orders yet</div>
            <div class="empty-state__text">When you place an order, it will appear here.</div>
            <a href="<?= SITE_URL ?>/products" class="btn btn--primary mt-16">Start Shopping</a>
        </div>
        <?php else: ?>
        <?php foreach ($orders as $order): ?>
        <div class="order-row">
            <div>
                <div class="order-row__number"><?= htmlspecialchars($order['order_number']) ?></div>
                <div class="order-row__date"><?= date('M j, Y', strtotime($order['created_at'])) ?> · <?= $order['item_count'] ?> item<?= $order['item_count'] != 1 ? 's' : '' ?></div>
            </div>
            <span class="order-badge order-badge--<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
            <div style="font-family:var(--font-serif);font-size:1.1rem"><?= formatPrice($order['total']) ?></div>
            <span style="font-size:12px;color:var(--stone)"><?= ucfirst($order['payment_method']) ?></span>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
