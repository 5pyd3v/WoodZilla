<?php
// views/cart.php
$pageTitle       = 'Shopping Cart';
$floatBanner     = null;
$activeQtyDisc   = $summary['active_qty_discount'] ?? null;
$timedDisc       = $summary['timed_discount']       ?? null;
$appliedCoupon   = $summary['coupon']               ?? null;
require_once __DIR__ . '/layout/header.php';
?>

<div class="page-hero" style="height:200px">
    <div class="container">
        <h1 class="page-hero__title">
            Your Cart
            <?php if ($summary['item_count'] > 0): ?>
            <span style="font-family:var(--font-sans);font-size:1rem;color:rgba(255,255,255,.45);font-weight:400;margin-left:12px">
                <?= $summary['item_count'] ?> item<?= $summary['item_count'] !== 1 ? 's' : '' ?>
            </span>
            <?php endif; ?>
        </h1>
        <div class="page-hero__breadcrumb">
            <a href="<?= SITE_URL ?>/">Home</a>
            <span class="breadcrumb-sep">/</span> Cart
        </div>
    </div>
</div>

<div class="container">
<?php if (empty($summary['items'])): ?>
<!-- ── Empty Cart ── -->
<div class="empty-state" style="padding:120px 24px">
    <div class="empty-state__icon"><i class="fa-solid fa-bag-shopping"></i></div>
    <div class="empty-state__title">Your cart is empty</div>
    <div class="empty-state__text">Discover our handcrafted collection and find your perfect piece.</div>
    <a href="<?= SITE_URL ?>/products" class="btn btn--primary btn--lg mt-16">Explore Collection</a>
</div>

<?php else: ?>

<!-- ── Discount notices ── -->
<?php if ($activeQtyDisc): ?>
<div class="qty-discount-notice" style="margin:20px 0 0">
    <i class="fa-solid fa-bolt"></i>
    <strong><?= $activeQtyDisc['discount_percent'] ?>% quantity discount</strong> applied —
    <?= $summary['total_qty'] ?> items in cart
    (tier: buy <?= $activeQtyDisc['min_quantity'] ?>+)
</div>
<?php elseif ($timedDisc): ?>
<div class="qty-discount-notice" style="margin:20px 0 0;border-left-color:var(--gold);background:#fffbf0;color:var(--wood)">
    <i class="fa-solid fa-tag"></i>
    <strong><?= $timedDisc['discount_percent'] ?>% sale</strong> — <?= htmlspecialchars($timedDisc['name']) ?> automatically applied
</div>
<?php endif; ?>

<?php /* Upsell: show next qty tier if not yet reached */ ?>
<?php if (!empty($qtyDiscounts) && !$activeQtyDisc): ?>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px">
    <?php foreach ($qtyDiscounts as $qd):
        $gap = max(0, (int)$qd['min_quantity'] - $summary['total_qty']);
        if ($gap <= 0) continue; // already above
    ?>
    <div style="padding:8px 16px;border:1px dashed var(--gold-light);border-radius:6px;font-size:12.5px;color:var(--stone)">
        <i class="fa-solid fa-bolt" style="color:var(--gold);margin-right:4px"></i>
        Add <strong style="color:var(--bark)"><?= $gap ?></strong> more item<?= $gap !== 1 ? 's' : '' ?> → unlock
        <strong style="color:var(--bark)"><?= $qd['discount_percent'] ?>% off</strong>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="cart-layout">

    <!-- ══ Cart Items ═════════════════════════════════════════ -->
    <div>
        <?php foreach ($summary['items'] as $item): ?>
        <div class="cart-item" data-cart-id="<?= $item['id'] ?>">

            <!-- Image -->
            <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($item['slug']) ?>" class="cart-item__img">
                <?php if ($item['product_image']): ?>
                <img src="<?= htmlspecialchars($item['product_image']) ?>"
                     alt="<?= htmlspecialchars($item['product_name']) ?>" loading="lazy">
                <?php else: ?>
                <div style="width:100%;height:100%;background:var(--cream);display:flex;align-items:center;justify-content:center;color:var(--stone)">
                    <i class="fa-solid fa-chair fa-lg"></i>
                </div>
                <?php endif; ?>
            </a>

            <!-- Details -->
            <div>
                <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($item['slug']) ?>"
                   class="cart-item__name"><?= htmlspecialchars($item['product_name']) ?></a>

                <?php if ($item['material_name']): ?>
                <div class="cart-item__material">Wood: <?= htmlspecialchars($item['material_name']) ?></div>
                <?php endif; ?>

                <div class="cart-item__unit-price">
                    <?= formatPrice($item['unit_price']) ?> each
                </div>

                <?php if ($item['discount_percent'] > 0): ?>
                <div class="cart-item__discount">
                    <i class="fa-solid fa-tag fa-xs"></i>
                    <?= number_format($item['discount_percent'], 0) ?>%
                    <?= htmlspecialchars($item['discount_label'] ?? 'discount') ?> applied
                </div>
                <?php endif; ?>

                <div class="qty-control" style="display:inline-flex;margin-top:10px">
                    <button class="qty-btn" type="button" aria-label="Decrease">−</button>
                    <input class="qty-input cart-qty-input" type="number"
                           value="<?= $item['quantity'] ?>" min="0" max="99"
                           data-cart-id="<?= $item['id'] ?>" aria-label="Quantity">
                    <button class="qty-btn" type="button" aria-label="Increase">+</button>
                </div>
            </div>

            <!-- Price -->
            <div style="text-align:right;min-width:90px">
                <div class="cart-item__price"><?= formatPrice($item['line_total']) ?></div>
                <?php if ($item['discount_percent'] > 0): ?>
                <div class="cart-item__original">
                    <?= formatPrice($item['unit_price'] * $item['quantity']) ?>
                </div>
                <?php endif; ?>
                <button class="cart-item__remove cart-remove-btn"
                        data-cart-id="<?= $item['id'] ?>">Remove</button>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <!-- ══ Order Summary ══════════════════════════════════════ -->
    <div>
        <div class="cart-summary">
            <div class="cart-summary__title">Order Summary</div>

            <!-- Subtotal -->
            <div class="summary-row">
                <span class="summary-row__label">
                    Subtotal (<?= $summary['total_qty'] ?> item<?= $summary['total_qty'] !== 1 ? 's' : '' ?>)
                </span>
                <span class="summary-row__val" id="summary-subtotal">
                    <?= formatPrice($summary['raw_subtotal']) ?>
                </span>
            </div>

            <!-- Product discount (timed / qty-tier) -->
            <div class="summary-row summary-row--discount" id="product-disc-row"
                 style="display:<?= $summary['product_discount_total'] > 0 ? 'flex' : 'none' ?>">
                <span class="summary-row__label" id="product-disc-label">
                    <?php if ($activeQtyDisc): ?>
                    Qty discount (<?= $activeQtyDisc['discount_percent'] ?>%)
                    <?php elseif ($timedDisc): ?>
                    Sale (<?= $timedDisc['discount_percent'] ?>% off)
                    <?php else: ?>
                    Discount
                    <?php endif; ?>
                </span>
                <span class="summary-row__val" id="summary-product-disc">
                    <?= $summary['product_discount_total'] > 0 ? '−' . formatPrice($summary['product_discount_total']) : '' ?>
                </span>
            </div>

            <!-- Coupon discount row -->
            <div class="summary-row summary-row--discount" id="coupon-disc-row"
                 style="display:<?= $summary['coupon_discount'] > 0 ? 'flex' : 'none' ?>">
                <span class="summary-row__label">
                    <span id="coupon-code-display">
                        <?= htmlspecialchars($summary['coupon_label'] ?? '') ?>
                    </span>
                    <button class="remove-coupon-trigger"
                            id="coupon-row-remove"
                            title="Remove coupon"
                            aria-label="Remove coupon"
                            style="margin-left:6px;background:none;border:none;cursor:pointer;
                                   color:var(--error);font-size:11px;vertical-align:middle;
                                   padding:0;font-weight:600;opacity:0.8">
                        ✕ Remove
                    </button>
                </span>
                <span class="summary-row__val" id="summary-coupon-disc">
                    <?= $summary['coupon_discount'] > 0 ? '−' . formatPrice($summary['coupon_discount']) : '' ?>
                </span>
            </div>

            <!-- Shipping -->
            <div class="summary-row <?= $summary['shipping'] == 0 ? 'summary-row--free' : '' ?>"
                 id="shipping-row">
                <span class="summary-row__label">Shipping</span>
                <span class="summary-row__val" id="summary-shipping">
                    <?= $summary['shipping'] > 0 ? formatPrice($summary['shipping']) : 'FREE' ?>
                </span>
            </div>

            <!-- Total -->
            <div class="summary-row summary-row--total">
                <span class="summary-row__label">Total</span>
                <span class="summary-row__val" id="summary-total"><?= formatPrice($summary['total']) ?></span>
            </div>

            <!-- Savings badge -->
            <?php if ($summary['total_discount'] > 0): ?>
            <div id="savings-badge"
                 style="margin-top:12px;padding:10px 14px;background:#f0fff4;border:1px solid #b7e4c7;
                        border-radius:var(--radius);font-size:12.5px;color:var(--success);
                        display:flex;align-items:center;gap:8px">
                <i class="fa-solid fa-circle-check"></i>
                You're saving <strong><?= formatPrice($summary['total_discount']) ?></strong> on this order!
            </div>
            <?php else: ?>
            <div id="savings-badge" style="display:none;margin-top:12px;padding:10px 14px;
                 background:#f0fff4;border:1px solid #b7e4c7;border-radius:var(--radius);
                 font-size:12.5px;color:var(--success);align-items:center;gap:8px">
                <i class="fa-solid fa-circle-check"></i>
                <span id="savings-amount"></span>
            </div>
            <?php endif; ?>

            <!-- Free-shipping progress bar -->
            <?php
            $after  = $summary['after_discounts'];
            $freeThreshold = getFreeShippingThreshold();
            $needed = $freeThreshold - $after;
            $pct    = min(100, ($after / $freeThreshold) * 100);
            ?>
            <div id="free-shipping-bar" style="margin-top:14px">
                <?php if ($summary['shipping'] == 0): ?>
                <div style="font-size:12px;color:var(--success)">
                    <i class="fa-solid fa-check"></i> You've unlocked free shipping!
                </div>
                <?php else: ?>
                <div style="font-size:12px;color:var(--stone);margin-bottom:6px">
                    Add <strong><?= formatPrice(max(0, $needed)) ?></strong> more for free shipping
                </div>
                <div style="height:4px;background:var(--mist);border-radius:2px;overflow:hidden">
                    <div style="height:100%;width:<?= round($pct) ?>%;background:var(--gold);
                                transition:width .4s ease;border-radius:2px"></div>
                </div>
                <?php endif; ?>
            </div>

            <!-- ══ Coupon section ═══════════════════════════════ -->
            <div style="margin:22px 0 18px;padding-top:18px;border-top:1px solid var(--mist)">

                <?php if ($appliedCoupon): ?>
                <!-- Applied state — show code + Remove button prominently -->
                <div id="coupon-applied-box"
                     style="display:flex;align-items:center;gap:10px;padding:12px 16px;
                            background:#f0fff4;border:1.5px solid #b7e4c7;border-radius:var(--radius)">
                    <i class="fa-solid fa-circle-check" style="color:var(--success);font-size:16px;flex-shrink:0"></i>
                    <div style="flex:1">
                        <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
                                    color:var(--success);margin-bottom:2px">Coupon Applied</div>
                        <div style="font-family:var(--font-mono);font-weight:700;font-size:14px;color:var(--bark)">
                            <?= htmlspecialchars($appliedCoupon['code']) ?>
                        </div>
                    </div>
                    <button class="remove-coupon-trigger btn btn--danger btn--sm"
                            id="coupon-remove-btn"
                            aria-label="Remove coupon">
                        <i class="fa-solid fa-xmark"></i> Remove
                    </button>
                </div>
                <!-- Hidden input form (shown after removing) -->
                <div id="coupon-input-box" style="display:none;margin-top:10px">
                    <?php include __DIR__ . '/partials/coupon-input.php'; ?>
                </div>

                <?php else: ?>
                <!-- Default state — show input form -->
                <div id="coupon-applied-box" style="display:none"></div>
                <div id="coupon-input-box">
                    <?php include __DIR__ . '/partials/coupon-input.php'; ?>
                </div>
                <?php endif; ?>

            </div>

            <?php if (isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/checkout" class="btn btn--primary btn--full btn--lg">
                <i class="fa-solid fa-lock fa-sm"></i> Proceed to Checkout
            </a>
            <?php else: ?>
            <a href="<?= SITE_URL ?>/login?redirect=<?= urlencode(SITE_URL . '/checkout') ?>"
               class="btn btn--primary btn--full btn--lg">
                Login to Checkout
            </a>
            <?php endif; ?>

            <a href="<?= SITE_URL ?>/products"
               class="btn btn--ghost btn--full" style="margin-top:10px">
                ← Continue Shopping
            </a>

        </div><!-- /.cart-summary -->
    </div>

</div><!-- /.cart-layout -->
<?php endif; ?>
</div><!-- /.container -->

<style>
.cart-item__unit-price { font-size:12px;color:var(--stone);margin-top:2px; }
.remove-coupon-trigger:hover { opacity:1 !important; }
</style>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
