<?php // admin/views/coupons.php
require __DIR__ . '/layout/header.php'; ?>

<div class="adm-split-layout">
    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title">Coupon Codes</div></div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expiry</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($coupons)): ?>
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--adm-muted)">No coupons yet</td></tr>
                <?php else: ?>
                <?php foreach ($coupons as $c): ?>
                <tr>
                    <td><span style="font-family:monospace;font-weight:700;background:var(--adm-bg);padding:4px 8px;border-radius:4px;font-size:13px"><?= htmlspecialchars($c['code']) ?></span></td>
                    <td><?= $c['type'] === 'percentage' ? 'Percentage' : 'Fixed' ?></td>
                    <td style="font-weight:700;color:var(--adm-green)"><?= $c['type'] === 'percentage' ? $c['value'].'%' : formatPrice($c['value']) ?></td>
                    <td><?= $c['min_order'] > 0 ? formatPrice($c['min_order']) : '—' ?></td>
                    <td style="color:var(--adm-muted)"><?= $c['used_count'] ?><?= $c['max_uses'] ? '/'.$c['max_uses'] : '' ?></td>
                    <td style="font-size:12px;color:var(--adm-muted)"><?= $c['end_date'] ? date('M j, Y', strtotime($c['end_date'])) : '∞' ?></td>
                    <td><?php if ($c['is_active'] && (!$c['end_date'] || strtotime($c['end_date']) > time())): ?><span class="adm-badge adm-badge--green">Active</span><?php else: ?><span class="adm-badge adm-badge--red">Inactive</span><?php endif; ?></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="?edit=<?= $c['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= SITE_URL ?>/admin/coupons/<?= $c['id'] ?>/delete" class="adm-btn adm-btn--danger adm-btn--sm" data-confirm="Delete coupon <?= htmlspecialchars($c['code']) ?>?"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title"><?= $editing ? 'Edit Coupon' : 'Create Coupon' ?></div></div>
        <div class="admin-card__body">
            <form method="POST" action="<?= SITE_URL ?>/admin/coupons">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="adm-form-group"><label class="adm-label">Code *</label><input class="adm-input" name="code" type="text" required placeholder="SUMMER15" style="text-transform:uppercase;font-family:monospace;letter-spacing:0.1em" value="<?= htmlspecialchars($editing['code'] ?? '') ?>"></div>
                <div class="adm-grid-2">
                    <div class="adm-form-group"><label class="adm-label">Type</label><select class="adm-select" name="type"><option value="percentage" <?= ($editing['type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Percentage</option><option value="fixed" <?= ($editing['type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Fixed Amount</option></select></div>
                    <div class="adm-form-group"><label class="adm-label">Value *</label><input class="adm-input" name="value" type="number" step="0.01" min="0.01" required placeholder="15" value="<?= htmlspecialchars($editing['value'] ?? '') ?>"></div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group"><label class="adm-label">Min Order ($)</label><input class="adm-input" name="min_order" type="number" step="0.01" min="0" placeholder="0.00" value="<?= htmlspecialchars($editing['min_order'] ?? '0') ?>"></div>
                    <div class="adm-form-group"><label class="adm-label">Max Uses</label><input class="adm-input" name="max_uses" type="number" min="1" placeholder="Unlimited" value="<?= htmlspecialchars($editing['max_uses'] ?? '') ?>"></div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group"><label class="adm-label">Start Date</label><input class="adm-input" name="start_date" type="datetime-local" value="<?= $editing ? substr($editing['start_date'] ?? '', 0, 16) : '' ?>"></div>
                    <div class="adm-form-group"><label class="adm-label">End Date</label><input class="adm-input" name="end_date" type="datetime-local" value="<?= $editing ? substr($editing['end_date'] ?? '', 0, 16) : '' ?>"></div>
                </div>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:20px;cursor:pointer"><input type="checkbox" name="is_active" value="1" <?= ($editing['is_active'] ?? 1) ? 'checked' : '' ?> style="accent-color:var(--adm-gold)"><span style="font-size:14px">Active</span></label>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold"><?= $editing ? 'Update' : 'Create' ?></button>
                    <?php if ($editing): ?><a href="<?= SITE_URL ?>/admin/coupons" class="adm-btn adm-btn--ghost">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
