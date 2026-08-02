<?php // admin/views/categories.php
require __DIR__ . '/layout/header.php'; ?>
<div class="adm-split-layout">
    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title">All Categories</div></div>
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Name</th><th>Slug</th><th>Products</th><th>Sort</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td style="width:70px">
                    <?php if (!empty($cat['image'])): ?>
                    <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #eee">
                    <?php else: ?>
                    <div style="width:52px;height:52px;display:flex;align-items:center;justify-content:center;background:#f6f6f6;border-radius:8px;color:#9aa0a6"><i class="fa-regular fa-image"></i></div>
                    <?php endif; ?>
                </td>
                <td style="font-weight:600"><?= htmlspecialchars($cat['name']) ?></td>
                <td style="font-family:monospace;font-size:12px;color:var(--adm-muted)"><?= htmlspecialchars($cat['slug']) ?></td>
                <td style="text-align:center"><?= $cat['product_count'] ?></td>
                <td style="text-align:center"><?= $cat['sort_order'] ?></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="?edit=<?= $cat['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                        <a href="<?= SITE_URL ?>/admin/categories/<?= $cat['id'] ?>/delete" class="adm-btn adm-btn--danger adm-btn--sm" data-confirm="Delete category? Products will be deleted too."><?= $cat['product_count'] > 0 ? '<i class="fa-solid fa-triangle-exclamation"></i>' : '<i class="fa-solid fa-trash"></i>' ?></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title"><?= $editing ? 'Edit Category' : 'Add Category' ?></div></div>
        <div class="admin-card__body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="adm-form-group"><label class="adm-label">Name *</label><input class="adm-input" name="name" required placeholder="e.g. Dining Tables" value="<?= htmlspecialchars($editing['name'] ?? '') ?>"></div>
                <div class="adm-form-group"><label class="adm-label">Description</label><textarea class="adm-textarea" name="description" rows="3" placeholder="Category description…"><?= htmlspecialchars($editing['description'] ?? '') ?></textarea></div>
                <div class="adm-form-group">
                    <label class="adm-label">Category Image</label>
                    <?php if (!empty($editing['image'])): ?>
                    <div style="margin-bottom:10px">
                        <img src="<?= htmlspecialchars($editing['image']) ?>" alt="Current category image" style="max-width:140px;max-height:90px;object-fit:cover;border-radius:8px;border:1px solid #eee">
                    </div>
                    <?php endif; ?>
                    <input class="adm-input" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,image/*">
                    <small style="color:var(--adm-muted)">Allowed formats: JPG, PNG, WEBP, GIF</small>
                </div>
                <div class="adm-form-group"><label class="adm-label">Sort Order</label><input class="adm-input" name="sort_order" type="number" min="0" value="<?= htmlspecialchars($editing['sort_order'] ?? '0') ?>"></div>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold"><?= $editing ? 'Update' : 'Add Category' ?></button>
                    <?php if ($editing): ?><a href="<?= SITE_URL ?>/admin/categories" class="adm-btn adm-btn--ghost">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
