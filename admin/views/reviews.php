<?php // admin/views/reviews.php
require __DIR__ . '/layout/header.php'; ?>

<div class="admin-card">
    <div class="admin-card__header">
        <div class="admin-card__title">Customer Reviews</div>
        <span style="font-size:13px;color:var(--adm-muted)"><?= count($reviews) ?> total</span>
    </div>
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr>
                <th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if (empty($reviews)): ?>
            <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--adm-muted)">No reviews yet</td></tr>
            <?php else: ?>
            <?php foreach ($reviews as $r): ?>
            <tr>
                <td>
                    <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($r['product_slug']) ?>" target="_blank" style="font-weight:600;font-size:13px;color:var(--adm-gold)">
                        <?= htmlspecialchars(mb_strimwidth($r['product_name'], 0, 28, '…')) ?>
                    </a>
                </td>
                <td style="font-size:13px"><?= htmlspecialchars($r['user_name']) ?></td>
                <td>
                    <span style="color:#c8a97e;font-size:14px"><?= str_repeat('★', $r['rating']) ?><?= str_repeat('☆', 5 - $r['rating']) ?></span>
                </td>
                <td style="max-width:240px">
                    <?php if ($r['title']): ?><div style="font-weight:600;font-size:13px;margin-bottom:2px"><?= htmlspecialchars($r['title']) ?></div><?php endif; ?>
                    <div style="font-size:12px;color:var(--adm-muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_strimwidth($r['body'], 0, 80, '…')) ?></div>
                </td>
                <td style="font-size:12px;color:var(--adm-muted);white-space:nowrap"><?= date('M j, Y', strtotime($r['created_at'])) ?></td>
                <td>
                    <?php if ($r['is_approved']): ?>
                    <span class="adm-badge adm-badge--green">Approved</span>
                    <?php else: ?>
                    <span class="adm-badge adm-badge--yellow">Hidden</span>
                    <?php endif; ?>
                    <?php if ($r['is_verified']): ?>
                    <span class="adm-badge adm-badge--blue" style="margin-left:4px">Verified</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="<?= SITE_URL ?>/admin/reviews/<?= $r['id'] ?>/toggle"
                           class="adm-btn adm-btn--ghost adm-btn--sm"
                           title="<?= $r['is_approved'] ? 'Hide' : 'Approve' ?>">
                            <?= $r['is_approved'] ? '👁 Hide' : '✓ Show' ?>
                        </a>
                        <a href="<?= SITE_URL ?>/admin/reviews/<?= $r['id'] ?>/delete"
                           class="adm-btn adm-btn--danger adm-btn--sm"
                           data-confirm="Permanently delete this review?">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
