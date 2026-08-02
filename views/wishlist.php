<?php // views/wishlist.php
$pageTitle = 'My Wishlist';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>
<div class="page-wrap">
<div class="page-hero" style="height:180px"><div class="container"><h1 class="page-hero__title">My Wishlist</h1></div></div>
<div class="container">
<div class="account-layout">
    <nav class="account-nav">
        <a href="<?= SITE_URL ?>/profile" class="account-nav__link"><i class="fa-regular fa-user fa-sm"></i> Profile</a>
        <a href="<?= SITE_URL ?>/orders" class="account-nav__link"><i class="fa-regular fa-rectangle-list fa-sm"></i> Orders</a>
        <a href="<?= SITE_URL ?>/wishlist" class="account-nav__link active"><i class="fa-regular fa-heart fa-sm"></i> Wishlist</a>
        <div class="account-nav__divider"></div>
        <a href="<?= SITE_URL ?>/logout" class="account-nav__link" style="color:var(--error)"><i class="fa-solid fa-arrow-right-from-bracket fa-sm"></i> Logout</a>
    </nav>
    <div>
        <div style="font-family:var(--font-serif);font-size:1.6rem;margin-bottom:28px">Saved Items</div>
        <?php if (empty($wishlist)): ?>
        <div class="empty-state" style="padding:60px 0">
            <div class="empty-state__icon"><i class="fa-regular fa-heart"></i></div>
            <div class="empty-state__title">Your wishlist is empty</div>
            <div class="empty-state__text">Save pieces you love by clicking the heart icon.</div>
            <a href="<?= SITE_URL ?>/products" class="btn btn--primary mt-16">Browse Collection</a>
        </div>
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($wishlist as $item): ?>
            <article class="product-card">
                <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($item['slug']) ?>" class="product-card__img-wrap">
                    <?php if ($item['primary_image']): ?><img src="<?= htmlspecialchars($item['primary_image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy"><?php endif; ?>
                    <div class="product-card__actions">
                        <button class="product-card__action-btn wished" data-wishlist="<?= $item['product_id'] ?>" aria-label="Remove from wishlist"><i class="fa-solid fa-heart"></i></button>
                    </div>
                    <button class="product-card__quick-add" data-add-cart="<?= $item['product_id'] ?>" aria-label="Add to cart">
                        <i class="fa-solid fa-bag-shopping fa-sm"></i> Add to Cart
                    </button>
                </a>
                <div class="product-card__body">
                    <h3 class="product-card__name"><a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($item['slug']) ?>"><?= htmlspecialchars($item['name']) ?></a></h3>
                    <div class="product-card__footer">
                        <span class="product-card__price"><?= formatPrice($item['base_price']) ?></span>
                        <button class="product-card__add" data-add-cart="<?= $item['product_id'] ?>"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
