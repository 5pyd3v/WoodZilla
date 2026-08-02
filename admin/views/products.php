<?php require __DIR__ . '/layout/header.php'; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
        <input type="text" name="q" class="adm-input" style="width:220px" placeholder="Search products…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <select name="cat" class="adm-select" style="width:180px">
            <option value="">All Categories</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (int)($_GET['cat'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="adm-btn adm-btn--ghost">Filter</button>
    </form>
    <a href="<?= SITE_URL ?>/admin/products/create" class="adm-btn adm-btn--gold"><i class="fa-solid fa-plus"></i> Add Product</a>
</div>

<div class="admin-card">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr>
                <th style="width:60px">Image</th>
                <th>Name</th><th>Category</th><th>SKU</th><th>Base Price</th>
                <th>Featured</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if (empty($products)): ?>
            <tr><td colspan="8" style="text-align:center;padding:48px;color:var(--adm-muted)">No products found</td></tr>
            <?php else: ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php if ($p['thumb']): ?>
                    <img src="<?= htmlspecialchars($p['thumb']) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px;display:block">
                    <?php else: ?>
                    <div style="width:48px;height:48px;background:var(--adm-bg);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--adm-muted)"><i class="fa-regular fa-image"></i></div>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($p['slug']) ?>" target="_blank" style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($p['name']) ?></a>
                    <?php if ($p['trending']): ?><span class="adm-badge adm-badge--gold" style="margin-left:6px;font-size:10px">Trending</span><?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['cat_name']) ?></td>
                <td style="font-family:monospace;font-size:12px;color:var(--adm-muted)"><?= htmlspecialchars($p['sku'] ?? '—') ?></td>
                <td style="font-weight:600"><?= formatPrice($p['base_price']) ?></td>
                <td><?php if ($p['featured']): ?><span class="adm-badge adm-badge--gold">Featured</span><?php else: ?><span class="adm-badge adm-badge--gray">No</span><?php endif; ?></td>
                <td><?php if ($p['is_active']): ?><span class="adm-badge adm-badge--green">Active</span><?php else: ?><span class="adm-badge adm-badge--red">Inactive</span><?php endif; ?></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="<?= SITE_URL ?>/admin/products/<?= $p['id'] ?>/edit" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                        <a href="<?= SITE_URL ?>/admin/products/<?= $p['id'] ?>/delete" class="adm-btn adm-btn--danger adm-btn--sm" data-confirm="Delete this product permanently?"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
<div style="display:flex;gap:8px;margin-top:20px;justify-content:center">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?page=<?= $p ?><?= !empty($_GET['q']) ? '&q='.urlencode($_GET['q']) : '' ?><?= !empty($_GET['cat']) ? '&cat='.$_GET['cat'] : '' ?>"
       style="padding:7px 13px;border-radius:6px;border:1px solid var(--adm-border);font-size:13px;background:<?= $p === $page ? 'var(--adm-sidebar)' : 'white' ?>;color:<?= $p === $page ? 'white' : 'var(--adm-text)' ?>"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>
