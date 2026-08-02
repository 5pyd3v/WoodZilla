<?php // admin/views/users.php
require __DIR__ . '/layout/header.php'; ?>
<div style="margin-bottom:20px">
    <form method="GET" style="display:flex;gap:10px">
        <input type="text" name="q" class="adm-input" style="width:260px" placeholder="Search by name or email…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <button type="submit" class="adm-btn adm-btn--ghost">Search</button>
    </form>
</div>
<div class="admin-card">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Total Spent</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($users)): ?>
            <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--adm-muted)">No customers found</td></tr>
            <?php else: ?>
            <?php foreach ($users as $u): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($u['name']) ?></td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($u['email']) ?></td>
                <td style="text-align:center"><?= $u['order_count'] ?? 0 ?></td>
                <td><?= formatPrice($u['total_spent'] ?? 0) ?></td>
                <td style="font-size:12px;color:var(--adm-muted)"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                <td><?php if ($u['is_active']): ?><span class="adm-badge adm-badge--green">Active</span><?php else: ?><span class="adm-badge adm-badge--red">Blocked</span><?php endif; ?></td>
                <td><a href="<?= SITE_URL ?>/admin/users/<?= $u['id'] ?>/toggle" class="adm-btn adm-btn--ghost adm-btn--sm"><?= $u['is_active'] ? 'Block' : 'Unblock' ?></a></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
