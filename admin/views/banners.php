<?php // admin/views/banners.php
require __DIR__ . '/layout/header.php'; ?>

<div class="adm-split-layout">

    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title">Banners & Hero Images</div></div>
        <table class="admin-table">
            <thead><tr><th>Preview</th><th>Title</th><th>Type</th><th>Schedule</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($banners)): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--adm-muted)">No banners yet</td></tr>
            <?php else: ?>
            <?php foreach ($banners as $b): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($b['image_url']) ?>" style="width:80px;height:50px;object-fit:cover;border-radius:4px;display:block"></td>
                <td>
                    <div style="font-weight:600"><?= htmlspecialchars($b['title'] ?? '(No title)') ?></div>
                    <?php if ($b['subtitle']): ?><div style="font-size:12px;color:var(--adm-muted);margin-top:2px"><?= htmlspecialchars(substr($b['subtitle'], 0, 50)) ?>…</div><?php endif; ?>
                </td>
                <td><span class="adm-badge adm-badge--<?= $b['type'] === 'hero' ? 'blue' : ($b['type'] === 'floating' ? 'gold' : 'gray') ?>"><?= ucfirst($b['type']) ?></span></td>
                <td style="font-size:12px;color:var(--adm-muted)">
                    <?= $b['start_date'] ? date('M j', strtotime($b['start_date'])) : '∞' ?> → <?= $b['end_date'] ? date('M j, Y', strtotime($b['end_date'])) : '∞' ?>
                </td>
                <td>
                    <?php $active = $b['is_active'] && (!$b['end_date'] || strtotime($b['end_date']) > time()); ?>
                    <span class="adm-badge adm-badge--<?= $active ? 'green' : 'red' ?>"><?= $active ? 'Active' : 'Inactive' ?></span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="?edit=<?= $b['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                        <a href="<?= SITE_URL ?>/admin/banners/<?= $b['id'] ?>/toggle" class="adm-btn adm-btn--ghost adm-btn--sm"><?= $b['is_active'] ? '⏸' : '▶' ?></a>
                        <a href="<?= SITE_URL ?>/admin/banners/<?= $b['id'] ?>/delete" class="adm-btn adm-btn--danger adm-btn--sm" data-confirm="Delete this banner?"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title"><?= $editing ? 'Edit Banner' : 'Add Banner' ?></div></div>
        <div class="admin-card__body">
            <form method="POST" enctype="multipart/form-data" action="<?= SITE_URL ?>/admin/banners">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="adm-form-group"><label class="adm-label">Type *</label>
                    <select class="adm-select" name="type">
                        <option value="hero" <?= ($editing['type'] ?? '') === 'hero' ? 'selected' : '' ?>>Hero Slider (Homepage)</option>
                        <option value="floating" <?= ($editing['type'] ?? '') === 'floating' ? 'selected' : '' ?>>Floating Offer Popup</option>
                        <option value="promotional" <?= ($editing['type'] ?? '') === 'promotional' ? 'selected' : '' ?>>Promotional Strip</option>
                    </select>
                </div>
                <div class="adm-form-group"><label class="adm-label">Title</label><input class="adm-input" name="title" placeholder="Banner headline" value="<?= htmlspecialchars($editing['title'] ?? '') ?>"></div>
                <div class="adm-form-group"><label class="adm-label">Subtitle</label><textarea class="adm-textarea" name="subtitle" rows="2" placeholder="Supporting text…"><?= htmlspecialchars($editing['subtitle'] ?? '') ?></textarea></div>
                <div class="adm-form-group">
                    <label class="adm-label">Image URL</label>
                    <input class="adm-input" name="image_url" type="url" placeholder="https://..." value="<?= htmlspecialchars($editing['image_url'] ?? '') ?>">
                    <?php if ($editing && $editing['image_url']): ?><img src="<?= htmlspecialchars($editing['image_url']) ?>" style="margin-top:8px;width:100%;height:100px;object-fit:cover;border-radius:6px"><?php endif; ?>
                </div>
                <div class="adm-form-group"><label class="adm-label">Or Upload Image</label><input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px"></div>
                <div class="adm-form-group"><label class="adm-label">Link URL</label><input class="adm-input" name="link_url" type="url" placeholder="/products or https://..." value="<?= htmlspecialchars($editing['link_url'] ?? '') ?>"></div>
                <div class="adm-grid-2">
                    <div class="adm-form-group"><label class="adm-label">Sort Order</label><input class="adm-input" name="sort_order" type="number" min="0" value="<?= htmlspecialchars($editing['sort_order'] ?? '0') ?>"></div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group"><label class="adm-label">Start Date</label><input class="adm-input" name="start_date" type="datetime-local" value="<?= $editing ? substr($editing['start_date'] ?? '', 0, 16) : '' ?>"></div>
                    <div class="adm-form-group"><label class="adm-label">End Date</label><input class="adm-input" name="end_date" type="datetime-local" value="<?= $editing ? substr($editing['end_date'] ?? '', 0, 16) : '' ?>"></div>
                </div>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:20px;cursor:pointer"><input type="checkbox" name="is_active" value="1" <?= ($editing['is_active'] ?? 1) ? 'checked' : '' ?> style="accent-color:var(--adm-gold)"><span style="font-size:14px">Active</span></label>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold"><?= $editing ? 'Update' : 'Add Banner' ?></button>
                    <?php if ($editing): ?><a href="<?= SITE_URL ?>/admin/banners" class="adm-btn adm-btn--ghost">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
