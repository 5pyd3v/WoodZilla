o<?php
// views/home.php
$pageTitle = 'Premium Handcrafted Furniture';
require_once __DIR__ . '/layout/header.php';
?>

<!-- Discount Strip -->
<?php if ($timedDiscount): ?>
<div class="discount-strip" role="banner">
    <strong><?= $timedDiscount['discount_percent'] ?>% OFF</strong> — <?= htmlspecialchars($timedDiscount['name']) ?>
    <?php if ($timedDiscount['end_date']): ?>
    · Ends <?= date('M j', strtotime($timedDiscount['end_date'])) ?>
    <?php endif; ?>
    <a href="<?= SITE_URL ?>/products">Shop Now →</a>
</div>
<?php endif; ?>

<!-- Hero -->
<section class="hero" aria-label="Hero banner">
    <div class="hero__slider">
        <?php foreach ($heroBanners as $i => $banner): ?>
        <div class="hero__slide <?= $i === 0 ? 'active' : '' ?>">
            <img src="<?= htmlspecialchars($banner['image_url']) ?>" alt="<?= htmlspecialchars($banner['title'] ?? '') ?>" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
            <div class="hero__overlay"></div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php $firstBanner = $heroBanners[0] ?? null; ?>
    <div class="hero__content">
        <span class="hero__tag">New Collection 2025</span>
        <h1 class="hero__title"><?= htmlspecialchars($firstBanner['title'] ?? 'Crafted for Generations') ?></h1>
        <p class="hero__sub"><?= htmlspecialchars($firstBanner['subtitle'] ?? 'Where nature meets design. Each piece tells the story of its wood.') ?></p>
        <div class="hero__actions">
            <a href="<?= SITE_URL ?>/products" class="btn btn--primary btn--lg">Explore Collection</a>
            <a href="<?= SITE_URL ?>/products?category=dining-tables" class="btn btn--outline btn--lg">View Tables</a>
        </div>
    </div>

    <?php if (count($heroBanners) > 1): ?>
    <div class="hero__nav" role="tablist" aria-label="Slides">
        <?php foreach ($heroBanners as $i => $b): ?>
        <button class="hero__dot <?= $i === 0 ? 'active' : '' ?>" role="tab" aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<!-- Features Strip -->
<section class="features-strip">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item" data-reveal>
                <div class="feature-item__icon"><i class="fa-solid fa-leaf"></i></div>
                <div class="feature-item__title">Sustainably Sourced</div>
                <div class="feature-item__text">Ethically harvested from certified forests</div>
            </div>
            <div class="feature-item" data-reveal>
                <div class="feature-item__icon"><i class="fa-solid fa-hand-sparkles"></i></div>
                <div class="feature-item__title">Handcrafted</div>
                <div class="feature-item__text">Each piece built by master woodworkers</div>
            </div>
            <div class="feature-item" data-reveal>
                <div class="feature-item__icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="feature-item__title">10-Year Warranty</div>
                <div class="feature-item__text">Built to last generations</div>
            </div>
            <div class="feature-item" data-reveal>
                <div class="feature-item__icon"><i class="fa-solid fa-truck"></i></div>
                <div class="feature-item__title">Free Shipping</div>
                <div class="feature-item__text">On all orders over 10000</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section" id="featured">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-tag">Handpicked for You</span>
            <h2 class="section-title">Featured Pieces</h2>
            <p class="section-sub">Each piece selected for its exceptional craftsmanship and timeless design.</p>
        </div>

        <div class="products-grid">
            <?php foreach ($featured as $product): ?>
            <?php
                $timedDisc = $timedDiscount ? (float)$timedDiscount['discount_percent'] : 0;
                $discountedPrice = $product['base_price'] * (1 - $timedDisc/100);
            ?>
            <article class="product-card" data-reveal>
                <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" class="product-card__img-wrap" aria-label="View <?= htmlspecialchars($product['name']) ?>">
                    <?php if ($product['primary_image']): ?>
                    <img src="<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                    <?php else: ?>
                    <div style="width:100%;height:100%;background:var(--mist);display:flex;align-items:center;justify-content:center;color:var(--stone)"><i class="fa-solid fa-image fa-2x"></i></div>
                    <?php endif; ?>
                    <?php if ($product['trending']): ?>
                    <span class="product-card__badge">Trending</span>
                    <?php elseif ($timedDisc > 0): ?>
                    <span class="product-card__badge product-card__badge--sale"><?= $timedDisc ?>% OFF</span>
                    <?php endif; ?>
                    <div class="product-card__actions">
                        <button class="product-card__action-btn" data-wishlist="<?= $product['id'] ?>" aria-label="Add to wishlist">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" class="product-card__action-btn" aria-label="View product">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                    </div>
                    
                </a>
                <div class="product-card__body">
                    <div class="product-card__cat"><?= htmlspecialchars($product['category_name']) ?></div>
                    <h3 class="product-card__name">
                        <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"><?= htmlspecialchars($product['name']) ?></a>
                    </h3>
                    <?php if ($product['avg_rating']): ?>
                    <div class="star-rating" aria-label="Rating: <?= number_format($product['avg_rating'], 1) ?> out of 5">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?= $i <= round($product['avg_rating']) ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                        <span class="star-rating__count">(<?= $product['review_count'] ?>)</span>
                    </div>
                    <?php endif; ?>
                    <div class="product-card__footer">
                        <div>
                            <span class="product-card__price"><?= formatPrice($discountedPrice) ?></span>
                            <?php if ($timedDisc > 0): ?>
                            <span class="product-card__price--original"><?= formatPrice($product['base_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <button class="product-card__add" data-add-cart="<?= $product['id'] ?>" aria-label="Add to cart">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-32">
            <a href="<?= SITE_URL ?>/products" class="btn btn--ghost btn--lg">View Full Collection</a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="section section--gray">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-tag">Browse by Room</span>
            <h2 class="section-title">Our Categories</h2>
        </div>

        <div class="categories-grid">
            <?php
            $catImages = [
                'https://images.unsplash.com/photo-1617806118233-18e1de247200?w=800',
                'https://images.unsplash.com/photo-1601628828688-632f38a5a7d0?w=800',
                'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800',
                'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800',
                'https://images.unsplash.com/photo-1618220179428-22790b461013?w=800',
            ];
            foreach (array_slice($categories, 0, 10) as $i => $cat):
                $categoryImage = !empty($cat['image']) ? $cat['image'] : $catImages[$i % count($catImages)];
            ?>
            <a href="<?= SITE_URL ?>/products?category=<?= htmlspecialchars($cat['slug']) ?>" class="category-card" data-reveal>
                <img src="<?= htmlspecialchars($categoryImage) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" loading="lazy">
                <div class="category-card__overlay"></div>
                <div class="category-card__body">
                    <span class="category-card__name"><?= htmlspecialchars($cat['name']) ?></span>
                    <span class="category-card__count">Explore →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trending / Bestsellers -->
<?php if (!empty($trending)): ?>
<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-tag">Most Loved</span>
            <h2 class="section-title">Trending Now</h2>
        </div>
        <div class="products-grid">
            <?php foreach (array_slice($trending, 0, 4) as $product): ?>
            <article class="product-card" data-reveal>
                <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" class="product-card__img-wrap">
                    <?php if ($product['primary_image']): ?>
                    <img src="<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                    <?php endif; ?>
                    <span class="product-card__badge">Bestseller</span>
                    <div class="product-card__actions">
                        <button class="product-card__action-btn" data-wishlist="<?= $product['id'] ?>" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                        <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" class="product-card__action-btn" aria-label="View"><i class="fa-regular fa-eye"></i></a>
                    </div>
                </a>
                <div class="product-card__body">
                    <div class="product-card__cat"><?= htmlspecialchars($product['category_name']) ?></div>
                    <h3 class="product-card__name"><a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                    <?php if ($product['avg_rating']): ?>
                    <div class="star-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?= $i <= round($product['avg_rating']) ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                    <div class="product-card__footer">
                        <span class="product-card__price"><?= formatPrice($product['base_price']) ?></span>
                        <button class="product-card__add" data-add-cart="<?= $product['id'] ?>" aria-label="Add to cart"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-tag">Customer Stories</span>
            <h2 class="section-title">What Our Customers Say</h2>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card" data-reveal>
                <p class="testimonial-card__body">"The Atlas dining table is the centrepiece of our home. The walnut grain is breathtaking — better than any photo could show."</p>
                <div class="star-rating" style="margin-bottom:12px">★★★★★</div>
                <div class="testimonial-card__author"><span class="testimonial-card__name">Sarah M.</span> — Islamabad</div>
            </div>
            <div class="testimonial-card" data-reveal>
                <p class="testimonial-card__body">"Ordered the Oslo lounge chair in teak. The craftsmanship is extraordinary. You can feel the quality immediately."</p>
                <div class="star-rating" style="margin-bottom:12px">★★★★★</div>
                <div class="testimonial-card__author"><span class="testimonial-card__name">James K.</span> — Lahore</div>
            </div>
            <div class="testimonial-card" data-reveal>
                <p class="testimonial-card__body">"Three years later and my Woodzilla dining set looks as beautiful as the day it arrived. Worth every rupee."</p>
                <div class="star-rating" style="margin-bottom:12px">★★★★★</div>
                <div class="testimonial-card__author"><span class="testimonial-card__name">Ayesha R.</span> — Karachi</div>
            </div>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center" class="story-grid">
            <div data-reveal>
                <span class="section-tag">Our Story</span>
                <h2 style="margin-bottom:20px">Built on the Belief That Furniture Should Last Forever</h2>
                <p style="color:var(--stone);margin-bottom:16px;line-height:1.8">Founded in the heart of Pakistan's woodworking tradition, Woodzilla was born from a conviction that mass production was destroying furniture's soul. We work only with master craftsmen who learned their trade through years of hands-on apprenticeship.</p>
                <p style="color:var(--stone);margin-bottom:32px;line-height:1.8">Every joint, every finish, every piece of grain selection is considered. We source timber from sustainable forests and let the natural beauty of the wood guide the design.</p>
                <a href="<?= SITE_URL ?>/products" class="btn btn--ghost">Explore Our Work</a>
            </div>
            <div data-reveal style="position:relative">
                <img src="./assets/craftman.jpeg" alt="Craftsman at work" loading="lazy" style="border-radius:var(--radius-xl);width:100%;aspect-ratio:4/3;object-fit:cover">
                <div style="position:absolute;bottom:-20px;right:-20px;background:var(--bark);color:white;padding:24px 28px;border-radius:var(--radius-lg)">
                    <div style="font-family:var(--font-serif);font-size:2.4rem;font-weight:300">Since 1710</div>
                    <div style="font-size:12px;letter-spacing:0.1em;text-transform:uppercase;opacity:.7;margin-top:4px">Years of Craft</div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media(max-width:768px){.story-grid{grid-template-columns:1fr!important;gap:40px!important}}
[data-reveal]{opacity:0;transform:translateY(28px);transition:opacity 0.6s ease,transform 0.6s ease}
[data-reveal].revealed{opacity:1;transform:translateY(0)}
</style>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
