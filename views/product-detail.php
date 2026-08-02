<?php
// views/product-detail.php
$pageTitle = $product['name'];
$floatBanner = null; // Don't show on product page
$discountedPrice = $product['base_price'];
$timedDisc = $timedDiscount ? (float)$timedDiscount['discount_percent'] : 0;
if ($timedDisc > 0) $discountedPrice = $product['base_price'] * (1 - $timedDisc / 100);
require_once __DIR__ . '/layout/header.php';
?>

<div class="product-detail container">
    <div class="product-detail__grid">

        <!-- Gallery -->
        <div class="product-gallery">
            <div class="gallery-main" id="gallery-main">
                <?php $primaryImg = $product['images'][0]['image_url'] ?? 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800'; ?>
                <img id="gallery-main-img" src="<?= htmlspecialchars($primaryImg) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="eager">
            </div>
            <?php if (count($product['images']) > 1): ?>
            <div class="gallery-thumbs">
                <?php foreach ($product['images'] as $i => $img): ?>
                <div class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>" data-src="<?= htmlspecialchars($img['image_url']) ?>">
                    <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="Product view <?= $i+1 ?>" loading="lazy">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="product-info">
            <div class="product-info__breadcrumb">
                <a href="<?= SITE_URL ?>/">Home</a>
                <span class="breadcrumb-sep">/</span>
                <a href="<?= SITE_URL ?>/products?category=<?= htmlspecialchars($product['category_slug']) ?>"><?= htmlspecialchars($product['category_name']) ?></a>
                <span class="breadcrumb-sep">/</span>
                <span><?= htmlspecialchars($product['name']) ?></span>
            </div>

            <?php if ($product['featured'] || $product['trending']): ?>
            <div class="product-info__badges">
                <?php if ($product['featured']): ?><span class="product-badge">Featured</span><?php endif; ?>
                <?php if ($product['trending']): ?><span class="product-badge">Trending</span><?php endif; ?>
                <?php if ($timedDisc > 0): ?><span class="product-badge product-badge--sale"><?= $timedDisc ?>% OFF</span><?php endif; ?>
            </div>
            <?php endif; ?>

            <h1 class="product-info__name"><?= htmlspecialchars($product['name']) ?></h1>

            <?php if ($product['avg_rating']['count'] > 0): ?>
            <div class="star-rating" style="margin-bottom:16px">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="star <?= $i <= round($product['avg_rating']['avg']) ? 'filled' : '' ?>" style="font-size:15px">★</span>
                <?php endfor; ?>
                <span class="star-rating__count"><?= number_format($product['avg_rating']['avg'], 1) ?> (<?= $product['avg_rating']['count'] ?> reviews)</span>
            </div>
            <?php endif; ?>

            <?php if ($product['short_description']): ?>
            <p class="product-info__short-desc"><?= htmlspecialchars($product['short_description']) ?></p>
            <?php endif; ?>

            <!-- Price Block -->
            <div class="product-price-block">
                <div class="product-price__main">
                    <span id="product-price-main"><?= formatPrice($discountedPrice) ?></span>
                    <?php if ($timedDisc > 0): ?>
                    <span class="product-price__original"><?= formatPrice($product['base_price']) ?></span>
                    <?php endif; ?>
                </div>
                <span class="product-price__savings" id="price-savings" style="display:<?= $timedDisc > 0 ? 'block' : 'none' ?>">
                    You save <?= formatPrice($product['base_price'] - $discountedPrice) ?> (<?= $timedDisc ?>% off)
                </span>
            </div>

            <!-- Hidden Fields -->
            <input type="hidden" id="product-id" value="<?= $product['id'] ?>">
            <input type="hidden" id="selected-material-id" value="">

            <!-- Material Selector -->
            <?php if (!empty($product['materials'])): ?>
            <div class="material-selector">
                <div class="material-selector__label">
                    Select Material
                    <span>· Choose your wood type for final price</span>
                </div>
                <div class="material-options">
                    <?php foreach ($product['materials'] as $mat): ?>
                    <?php
                        $finalPrice = $product['base_price'] + (float)$mat['price_modifier'];
                        $priceLabel = $mat['price_modifier'] > 0 ? '+' . formatPrice($mat['price_modifier']) : ($mat['price_modifier'] < 0 ? formatPrice($mat['price_modifier']) : 'Base price');
                        $outOfStock = $mat['stock'] <= 0;
                    ?>
                    <label class="material-option <?= $outOfStock ? 'out-of-stock' : '' ?>">
                        <input type="radio" name="material" value="<?= $mat['material_id'] ?>" <?= $outOfStock ? 'disabled' : '' ?>>
                        <span class="material-option__name"><?= htmlspecialchars($mat['material_name']) ?></span>
                        <span class="material-option__price"><?= formatPrice($finalPrice) ?></span>
                        <?php if ($outOfStock): ?><span style="font-size:11px;color:var(--error)">Out of stock</span><?php endif; ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stock -->
            <div class="stock-indicator" id="stock-indicator">
                <span class="stock-dot" id="stock-dot"></span>
                <span class="stock-text" id="stock-info">Select a material to see stock</span>
            </div>

            <!-- Discount Info -->
            <?php
            $qtyDiscounts = getQuantityDiscounts();
            if (!empty($qtyDiscounts) || $timedDiscount):
            ?>
            <div class="discount-info-cards">
                <?php if ($timedDiscount): ?>
                <div class="discount-info-card">
                    <div class="discount-info-card__label">Sale Discount</div>
                    <div class="discount-info-card__value"><?= $timedDiscount['discount_percent'] ?>% OFF</div>
                </div>
                <?php endif; ?>
                <?php foreach ($qtyDiscounts as $qd): ?>
                <div class="discount-info-card">
                    <div class="discount-info-card__label">Buy <?= $qd['min_quantity'] ?>+</div>
                    <div class="discount-info-card__value"><?= $qd['discount_percent'] ?>% OFF</div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="product-actions">
                <div class="qty-row">
                    <div class="qty-control">
                        <button class="qty-btn" type="button" aria-label="Decrease">−</button>
                        <input class="qty-input" id="product-qty" type="number" value="1" min="1" max="99" aria-label="Quantity">
                        <button class="qty-btn" type="button" aria-label="Increase">+</button>
                    </div>
                    <button class="btn btn--primary btn--lg" id="add-to-cart-btn" style="flex:1">
                        <i class="fa-solid fa-bag-shopping"></i> Add to Cart
                    </button>
                </div>
                <div style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap">
                    <button class="btn btn--gold btn--full" id="buy-now-btn">Buy Now</button>
                    <?php if (isLoggedIn()): ?>
                    <button class="btn btn--ghost" data-wishlist="<?= $product['id'] ?>" aria-label="Add to wishlist" style="white-space:nowrap">
                        <i class="fa-regular fa-heart"></i> Wishlist
                    </button>
                    <?php endif; ?>
                </div>
                <!-- WhatsApp -->
                <button class="whatsapp-product-btn mt-16"
                    id="whatsapp-product-btn"
                    data-product="<?= htmlspecialchars($product['name']) ?>"
                    data-number="<?= preg_replace('/[^0-9]/', '', $whatsappNumber) ?>">
                    <i class="fa-brands fa-whatsapp"></i> Ask on WhatsApp
                </button>
            </div>

            <!-- Product Meta -->
            <div style="border-top:1px solid var(--mist);padding-top:24px;display:flex;flex-direction:column;gap:10px">
                <?php if ($product['sku']): ?>
                <div style="font-size:13px;color:var(--stone)">SKU: <span style="color:var(--bark);font-family:var(--font-mono)"><?= htmlspecialchars($product['sku']) ?></span></div>
                <?php endif; ?>
                <?php if ($product['dimensions']): ?>
                <div style="font-size:13px;color:var(--stone)">Dimensions: <span style="color:var(--bark)"><?= htmlspecialchars($product['dimensions']) ?></span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tabs: Description, Details, Reviews -->
    <div class="product-tabs mt-32">
        <div class="tab-nav">
            <button class="tab-btn active" data-tab="tab-description">Description</button>
            <button class="tab-btn" data-tab="tab-materials">Materials</button>
            <button class="tab-btn" data-tab="tab-reviews">
                Reviews (<?= count($product['reviews']) ?>)
            </button>
        </div>

        <!-- Description Tab -->
        <div id="tab-description" class="tab-pane active">
            <div style="max-width:760px;color:var(--bark-mid);line-height:1.9">
                <?= nl2br(htmlspecialchars($product['description'] ?? '')) ?>
            </div>
        </div>

        <!-- Materials Tab -->
        <div id="tab-materials" class="tab-pane">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;max-width:800px">
                <?php foreach ($product['materials'] as $mat): ?>
                <div style="padding:24px;background:var(--cream);border-radius:var(--radius);border-top:3px solid var(--gold)">
                    <div style="font-family:var(--font-serif);font-size:1.3rem;margin-bottom:8px"><?= htmlspecialchars($mat['material_name']) ?></div>
                    <?php if ($mat['material_desc']): ?>
                    <div style="font-size:13px;color:var(--stone);margin-bottom:12px;line-height:1.6"><?= htmlspecialchars($mat['material_desc']) ?></div>
                    <?php endif; ?>
                    <div style="font-family:var(--font-serif);font-size:1.4rem;color:var(--bark)"><?= formatPrice($product['base_price'] + $mat['price_modifier']) ?></div>
                    <div style="font-size:12px;color:var(--stone);margin-top:4px">Hardness: <?= ucfirst(str_replace('_', ' ', $mat['hardness'])) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Reviews Tab -->
        <div id="tab-reviews" class="tab-pane">
            <?php if (!empty($product['reviews'])): ?>
            <div style="max-width:720px">
                <?php foreach ($product['reviews'] as $review): ?>
                <div class="review-card">
                    <div class="review-card__header">
                        <div>
                            <div class="review-card__author"><?= htmlspecialchars($review['user_name']) ?></div>
                            <div class="star-rating" style="margin:4px 0">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= $i <= $review['rating'] ? 'filled' : '' ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="review-card__date"><?= timeAgo($review['created_at']) ?></div>
                        </div>
                        <?php if ($review['is_verified']): ?>
                        <span style="font-size:11px;color:var(--success);font-weight:600;letter-spacing:0.06em">✓ VERIFIED</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($review['title']): ?>
                    <div class="review-card__title"><?= htmlspecialchars($review['title']) ?></div>
                    <?php endif; ?>
                    <div class="review-card__body"><?= htmlspecialchars($review['body']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state" style="padding:40px 0">
                <div class="empty-state__icon"><i class="fa-regular fa-star"></i></div>
                <div class="empty-state__title">No reviews yet</div>
                <div class="empty-state__text">Be the first to share your experience</div>
            </div>
            <?php endif; ?>

            <!-- Review Form -->
            <?php if (isLoggedIn()): ?>
            <div class="review-form" data-product-id="<?= $product['id'] ?>">
                <div class="review-form__title">Write a Review</div>
                <form id="review-form" data-product-id="<?= $product['id'] ?>">
                    <div class="form-group">
                        <div class="form-label">Your Rating</div>
                        <div class="rating-stars-input">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <button type="button" class="rating-star-btn" data-rating="<?= $i ?>" aria-label="<?= $i ?> stars">★</button>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="review-title">Review Title</label>
                        <input class="form-input" id="review-title" name="title" type="text" placeholder="Sum up your experience">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="review-body">Your Review <span style="color:var(--error)">*</span></label>
                        <textarea class="form-textarea" id="review-body" name="body" required placeholder="Share your experience with this product..."></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary">Submit Review</button>
                </form>
            </div>
            <?php else: ?>
            <div class="alert alert--info" style="max-width:500px;margin-top:24px">
                <i class="fa-solid fa-circle-info"></i>
                <span><a href="<?= SITE_URL ?>/login" style="color:inherit;font-weight:600">Log in</a> to write a review.</span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($product['related'])): ?>
    <div style="margin-top:80px">
        <div class="section-head section-head--left" style="margin-bottom:36px">
            <span class="section-tag">You Might Also Like</span>
            <h2>Related Pieces</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($product['related'] as $rel): ?>
            <article class="product-card">
                <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($rel['slug']) ?>" class="product-card__img-wrap">
                    <?php if ($rel['primary_image']): ?>
                    <img src="<?= htmlspecialchars($rel['primary_image']) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" loading="lazy">
                    <?php endif; ?>
                    <button class="product-card__quick-add" data-add-cart="<?= $rel['id'] ?>" aria-label="Add to cart">
                        <i class="fa-solid fa-bag-shopping fa-sm"></i> Add to Cart
                    </button>
                </a>
                <div class="product-card__body">
                    <h3 class="product-card__name"><a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($rel['slug']) ?>"><?= htmlspecialchars($rel['name']) ?></a></h3>
                    <div class="product-card__footer">
                        <span class="product-card__price"><?= formatPrice($rel['base_price']) ?></span>
                        <button class="product-card__add" data-add-cart="<?= $rel['id'] ?>"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
