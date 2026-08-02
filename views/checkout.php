<?php
// views/checkout.php
$pageTitle = 'Checkout';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>

<div class="page-hero" style="height:200px">
    <div class="container">
        <h1 class="page-hero__title">Checkout</h1>
        <div class="page-hero__breadcrumb">
            <a href="<?= SITE_URL ?>/">Home</a> <span class="breadcrumb-sep">/</span>
            <a href="<?= SITE_URL ?>/cart">Cart</a> <span class="breadcrumb-sep">/</span>
            Checkout
        </div>
    </div>
</div>

<div class="container">
    <?php if (!empty($_SESSION['checkout_error'])): ?>
    <div class="alert alert--error" style="margin:24px 0">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?= htmlspecialchars($_SESSION['checkout_error']); unset($_SESSION['checkout_error']); ?>
    </div>
    <?php endif; ?>

    <div class="checkout-layout">
        <!-- Shipping + Payment Form -->
        <div>
            <form method="POST" action="<?= SITE_URL ?>/checkout" id="checkout-form">
                <!-- Shipping Info -->
                <div class="checkout-section">
                    <div class="checkout-section__title">Shipping Information</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name *</label>
                            <input class="form-input" id="name" name="name" type="text" required value="<?= htmlspecialchars($user['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email *</label>
                            <input class="form-input" id="email" name="email" type="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone *</label>
                            <input class="form-input" id="phone" name="phone" type="tel" required value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="city">City *</label>
                            <input class="form-input" id="city" name="city" type="text" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="address">Address *</label>
                        <textarea class="form-textarea" id="address" name="address" required style="min-height:80px" placeholder="Street address, house/apt number"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="state">Province / State</label>
                            <input class="form-input" id="state" name="state" type="text">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="zip">Postal Code</label>
                            <input class="form-input" id="zip" name="zip" type="text">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="country">Country</label>
                        <input class="form-input" id="country" name="country" type="text" value="Pakistan">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="notes">Order Notes (Optional)</label>
                        <textarea class="form-textarea" id="notes" name="notes" placeholder="Special delivery instructions..."></textarea>
                    </div>
                </div>

                <!-- Payment -->
                <div class="checkout-section">
                    <div class="checkout-section__title">Payment Method</div>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <div>
                            <div class="payment-option__name"><i class="fa-solid fa-money-bill-wave" style="margin-right:8px;color:var(--gold)"></i> Cash on Delivery</div>
                            <div class="payment-option__desc">Pay when your order arrives. No extra charges.</div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="online">
                        <div>
                            <div class="payment-option__name"><i class="fa-regular fa-credit-card" style="margin-right:8px;color:var(--gold)"></i> Online Payment</div>
                            <div class="payment-option__desc">Credit/debit card, JazzCash, EasyPaisa · Secure payment gateway.</div>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn btn--primary btn--full btn--lg" style="font-size:15px">
                    <i class="fa-solid fa-lock"></i> Place Order
                </button>
                <p style="font-size:12px;color:var(--stone);text-align:center;margin-top:12px"><i class="fa-solid fa-shield-halved"></i> Your information is 100% secure</p>
            </form>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="order-summary">
                <div style="font-family:var(--font-serif);font-size:1.4rem;margin-bottom:24px">Order Summary</div>

                <?php foreach ($summary['items'] as $item): ?>
                <div class="order-item-row">
                    <?php if ($item['product_image']): ?>
                    <img src="<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                    <?php endif; ?>
                    <div class="order-item-row__name">
                        <?= htmlspecialchars($item['product_name']) ?>
                        <?php if ($item['material_name']): ?><br><span style="font-size:12px;color:var(--stone)"><?= htmlspecialchars($item['material_name']) ?></span><?php endif; ?>
                        <br><span style="font-size:12px;color:var(--stone)">× <?= $item['quantity'] ?></span>
                    </div>
                    <div class="order-item-row__price"><?= formatPrice($item['line_total']) ?></div>
                </div>
                <?php endforeach; ?>

                <div style="border-top:1px solid var(--mist);margin-top:16px;padding-top:16px">
                    <div class="summary-row">
                        <span class="summary-row__label">Subtotal</span>
                        <span class="summary-row__val"><?= formatPrice($summary['raw_subtotal']) ?></span>
                    </div>
                    <?php if ($summary['product_discount_total'] > 0): ?>
                    <div class="summary-row summary-row--discount">
                        <span class="summary-row__label">
                            <?php if ($summary['active_qty_discount']): ?>
                            Qty discount (<?= $summary['active_qty_discount']['discount_percent'] ?>%)
                            <?php elseif ($summary['timed_discount']): ?>
                            Sale (<?= $summary['timed_discount']['discount_percent'] ?>% off)
                            <?php else: ?>
                            Discount
                            <?php endif; ?>
                        </span>
                        <span class="summary-row__val">−<?= formatPrice($summary['product_discount_total']) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($summary['coupon_discount'] > 0): ?>
                    <div class="summary-row summary-row--discount">
                        <span class="summary-row__label">Coupon: <?= htmlspecialchars($summary['coupon']['code'] ?? '') ?></span>
                        <span class="summary-row__val">−<?= formatPrice($summary['coupon_discount']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-row">
                        <span class="summary-row__label">Shipping</span>
                        <span class="summary-row__val"><?= $summary['shipping'] > 0 ? formatPrice($summary['shipping']) : 'FREE' ?></span>
                    </div>
                    <div class="summary-row summary-row--total">
                        <span class="summary-row__label">Total</span>
                        <span class="summary-row__val" style="font-size:1.4rem"><?= formatPrice($summary['total']) ?></span>
                    </div>
                    <?php if ($summary['total_discount'] > 0): ?>
                    <div style="margin-top:12px;padding:10px 14px;background:#f0fff4;border-radius:6px;font-size:12.5px;color:var(--success);display:flex;align-items:center;gap:8px">
                        <i class="fa-solid fa-circle-check"></i>
                        You saved <strong><?= formatPrice($summary['total_discount']) ?></strong> on this order!
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
