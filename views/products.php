<?php
// views/products.php
$pageTitle = 'Collection';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <?php if ($timedDiscount): ?>
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(200,169,126,.15);border:1px solid var(--gold);border-radius:20px;padding:6px 16px;margin-bottom:16px">
            <span style="font-size:11px;font-weight:700;letter-spacing:0.1em;color:var(--gold)"><?= $timedDiscount['discount_percent'] ?>% SALE ACTIVE</span>
        </div>
        <?php endif; ?>
        <h1 class="page-hero__title">Our Full Collection</h1>
        <div class="page-hero__breadcrumb">
            <a href="<?= SITE_URL ?>/">Home</a>
            <span class="breadcrumb-sep">/</span>
            <span>Collection</span>
        </div>
    </div>
</div>

<div class="container">
    <div class="products-layout">
        <!-- Filters Sidebar -->
        <aside class="filters-sidebar">
            <form id="filter-form" method="GET" action="">
                <div class="filter-group">
                    <div class="filter-group__title">Category</div>
                    <?php foreach ($categories as $cat): ?>
                    <div class="filter-option">
                        <input type="checkbox" id="cat-<?= $cat['id'] ?>" name="category" value="<?= $cat['slug'] ?>" <?= ($_GET['category'] ?? '') === $cat['slug'] ? 'checked' : '' ?>>
                        <label for="cat-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <div class="filter-group__title">Material</div>
                    <?php foreach ($materials as $mat): ?>
                    <div class="filter-option">
                        <input type="checkbox" id="mat-<?= $mat['id'] ?>" name="material" value="<?= $mat['name'] ?>" <?= ($_GET['material'] ?? '') === $mat['name'] ? 'checked' : '' ?>>
                        <label for="mat-<?= $mat['id'] ?>"><?= htmlspecialchars($mat['name']) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <div class="filter-group__title">Price Range</div>
                    <div class="price-range">
                        <input type="number" name="min_price" placeholder="Min" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>" min="0">
                        <span>—</span>
                        <input type="number" name="max_price" placeholder="Max" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" min="0">
                    </div>
                    <button type="submit" class="btn btn--ghost btn--sm btn--full" style="margin-top:12px">Apply Price</button>
                </div>

                <?php if (!empty($_GET['category']) || !empty($_GET['material']) || !empty($_GET['min_price'])): ?>
                <a href="<?= SITE_URL ?>/products" class="btn btn--danger btn--sm btn--full">Clear Filters</a>
                <?php endif; ?>
            </form>
        </aside>

        <!-- Products Area -->
        <div>
            <!-- Toolbar -->
            <div class="products-toolbar">
                <div class="products-count">
                    <strong><?= $totalItems ?></strong> product<?= $totalItems !== 1 ? 's' : '' ?>
                    <?php if (!empty($_GET['q'])): ?> for "<em><?= htmlspecialchars($_GET['q']) ?></em>"<?php endif; ?>
                </div>
                <form id="filter-form-sort" method="GET">
                    <?php foreach ($_GET as $k => $v): if ($k !== 'sort'): ?>
                    <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>">
                    <?php endif; endforeach; ?>
                    <select class="sort-select" name="sort" onchange="this.form.submit()" aria-label="Sort products">
                        <option value="latest" <?= ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="popular" <?= ($filters['sort'] ?? '') === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                    </select>
                </form>
            </div>

            <!-- Timed discount notice -->
            <?php if ($timedDiscount): ?>
            <div class="qty-discount-notice" style="border-left-color:var(--gold);background:#fffbf0;color:var(--wood);margin-bottom:24px">
                <i class="fa-solid fa-tag"></i>
                <span><?= $timedDiscount['discount_percent'] ?>% sale on all products — automatically applied at checkout!</span>
            </div>
            <?php endif; ?>

            <!-- Products Grid -->
            <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-state__icon"><i class="fa-solid fa-box-open"></i></div>
                <div class="empty-state__title">No products found</div>
                <div class="empty-state__text">Try adjusting your filters.</div>
                <a href="<?= SITE_URL ?>/products" class="btn btn--ghost mt-16">Clear Filters</a>
            </div>
            <?php else: ?>
            <div class="products-grid">
                <?php
                $timedDisc = $timedDiscount ? (float)$timedDiscount['discount_percent'] : 0;
                foreach ($products as $product):
                    $discPrice = $product['base_price'] * (1 - $timedDisc/100);
                ?>
                <article class="product-card">
                    <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" class="product-card__img-wrap">
                        <?php if ($product['primary_image']): ?>
                        <img src="<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                        <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--mist);color:var(--stone)"><i class="fa-solid fa-image fa-2x"></i></div>
                        <?php endif; ?>
                        <?php if ($timedDisc > 0): ?>
                        <span class="product-card__badge product-card__badge--sale"><?= $timedDisc ?>% OFF</span>
                        <?php elseif ($product['trending']): ?>
                        <span class="product-card__badge">Trending</span>
                        <?php endif; ?>
                        <div class="product-card__actions">
                            <button class="product-card__action-btn" data-wishlist="<?= $product['id'] ?>" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <button class="product-card__quick-add" data-add-cart="<?= $product['id'] ?>" aria-label="Add to cart">
                            <i class="fa-solid fa-bag-shopping fa-sm"></i> Add to Cart
                        </button>
                    </a>
                    <div class="product-card__body">
                        <div class="product-card__cat"><?= htmlspecialchars($product['category_name']) ?></div>
                        <h2 class="product-card__name"><a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"><?= htmlspecialchars($product['name']) ?></a></h2>
                        <?php if ($product['avg_rating']): ?>
                        <div class="star-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?><span class="star <?= $i <= round($product['avg_rating']) ? 'filled' : '' ?>">★</span><?php endfor; ?>
                            <span class="star-rating__count">(<?= $product['review_count'] ?>)</span>
                        </div>
                        <?php endif; ?>
                        <div class="product-card__footer">
                            <div>
                                <span class="product-card__price"><?= formatPrice($discPrice) ?></span>
                                <?php if ($timedDisc > 0): ?><span class="product-card__price--original"><?= formatPrice($product['base_price']) ?></span><?php endif; ?>
                            </div>
                            <button class="product-card__add" data-add-cart="<?= $product['id'] ?>" aria-label="Add to cart"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php
                $currentPage = max(1, (int)($_GET['page'] ?? 1));
                $queryParams = $_GET;
                for ($p = 1; $p <= $totalPages; $p++):
                    $queryParams['page'] = $p;
                ?>
                <a href="?<?= http_build_query($queryParams) ?>" class="pagination-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
