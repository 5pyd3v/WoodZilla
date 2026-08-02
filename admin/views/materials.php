<?php // admin/views/materials.php
require __DIR__ . '/layout/header.php'; ?>
<div class="adm-split-layout">
    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title">Wood Materials</div></div>
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Origin</th><th>Hardness</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($materials as $m): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['origin'] ?? '—') ?></td>
                <td><span class="adm-badge adm-badge--<?= match($m['hardness']){'very_hard'=>'red','hard'=>'blue','medium'=>'gold',default=>'gray'} ?>"><?= ucfirst(str_replace('_',' ',$m['hardness'])) ?></span></td>
                <td style="font-size:12px;color:var(--adm-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($m['description'] ?? '—') ?></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="?edit=<?= $m['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                        <a href="<?= SITE_URL ?>/admin/materials/<?= $m['id'] ?>/delete" class="adm-btn adm-btn--danger adm-btn--sm" data-confirm="Delete this material?"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="admin-card">
        <div class="admin-card__header"><div class="admin-card__title"><?= $editing ? 'Edit Material' : 'Add Material' ?></div></div>
        <div class="admin-card__body">
            <form method="POST">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="adm-form-group"><label class="adm-label">Name *</label><input class="adm-input" name="name" required placeholder="e.g. Teak" value="<?= htmlspecialchars($editing['name'] ?? '') ?>"></div>
                <div class="adm-form-group"><label class="adm-label">Origin</label><input class="adm-input" name="origin" placeholder="e.g. Southeast Asia" value="<?= htmlspecialchars($editing['origin'] ?? '') ?>"></div>
                <div class="adm-form-group"><label class="adm-label">Hardness</label>
                    <select class="adm-select" name="hardness">
                        <?php foreach (['soft','medium','hard','very_hard'] as $h): ?>
                        <option value="<?= $h ?>" <?= ($editing['hardness'] ?? '') === $h ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$h)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="adm-form-group"><label class="adm-label">Description</label><textarea class="adm-textarea" name="description" rows="3"><?= htmlspecialchars($editing['description'] ?? '') ?></textarea></div>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold"><?= $editing ? 'Update' : 'Add Material' ?></button>
                    <?php if ($editing): ?><a href="<?= SITE_URL ?>/admin/materials" class="adm-btn adm-btn--ghost">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
