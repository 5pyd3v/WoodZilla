<?php // admin/views/discounts.php
require __DIR__ . '/layout/header.php';

// Fetch all products for the picker
$allProducts = Database::getConnection()->query("
    SELECT p.id, p.name, c.name AS cat_name
    FROM products p JOIN categories c ON p.category_id = c.id
    WHERE p.is_active = 1 ORDER BY c.name, p.name
")->fetchAll();
?>

<style>
.adm-date-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
@media(max-width:640px) { .adm-date-grid { grid-template-columns:1fr; } }
.product-picker { max-height:220px; overflow-y:auto; border:1.5px solid var(--adm-border); border-radius:6px; padding:6px; }
.product-picker-item { display:flex; align-items:center; gap:8px; padding:7px 8px; border-radius:4px; cursor:pointer; transition:background 0.15s; }
.product-picker-item:hover { background:var(--adm-bg); }
.product-picker-item input { accent-color:var(--adm-gold); cursor:pointer; flex-shrink:0; }
.product-picker-item__name { font-size:13px; flex:1; }
.product-picker-item__id { font-size:11px; color:var(--adm-muted); font-family:monospace; }
.picker-section { display:none; }
.picker-section.visible { display:block; }
.type-pill { padding:7px 18px; border-radius:20px; font-size:12px; font-weight:600; border:1.5px solid var(--adm-border); cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:6px; }
.type-pill.active { background:var(--adm-sidebar); color:white; border-color:var(--adm-sidebar); }
.scope-card { flex:1; padding:12px 14px; border:1.5px solid var(--adm-border); border-radius:8px; cursor:pointer; transition:border-color 0.2s; }
.scope-card.active { border-color:var(--adm-gold); background:#fffbf5; }
.toggle-switch { position:relative; display:inline-block; width:44px; height:24px; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-slider { position:absolute; cursor:pointer; inset:0; background:#d0c8be; border-radius:24px; transition:.3s; }
.toggle-slider::before { content:''; position:absolute; height:18px; width:18px; left:3px; bottom:3px; background:white; border-radius:50%; transition:.3s; box-shadow:0 1px 3px rgba(0,0,0,.2); }
.toggle-switch input:checked + .toggle-slider { background:var(--adm-gold); }
.toggle-switch input:checked + .toggle-slider::before { transform:translateX(20px); }
</style>

<div class="adm-split-layout">

    <!-- Table -->
    <div class="admin-card">
        <div class="admin-card__header">
            <div class="admin-card__title">Discounts (<?= count($discounts) ?>)</div>
            <a href="<?= SITE_URL ?>/admin/discounts" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-plus"></i> New</a>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead><tr>
                    <th>Name</th><th>Type</th><th>Off</th><th>Scope</th><th>Schedule</th><th>Status</th><th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if (empty($discounts)): ?>
                <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--adm-muted)">
                    No discounts yet. Create your first one →
                </td></tr>
                <?php else: ?>
                <?php foreach ($discounts as $d):
                    $expired   = $d['end_date'] && strtotime($d['end_date']) < time();
                    $live      = $d['is_active'] && !$expired;
                    $appliesTo = $d['applies_to'] ?? 'all';
                    $prodIds   = ($appliesTo === 'specific' && $d['product_ids'])
                                    ? array_map('intval', explode(',', $d['product_ids'])) : [];
                ?>
                <tr>
                    <td style="font-weight:600"><?= htmlspecialchars($d['name']) ?></td>
                    <td>
                        <span class="adm-badge adm-badge--<?= $d['type'] === 'time_based' ? 'blue' : 'gold' ?>">
                            <?= $d['type'] === 'time_based' ? '⏱ Sale' : '📦 Qty' ?>
                        </span>
                    </td>
                    <td style="font-weight:700;color:var(--adm-green);font-size:15px"><?= $d['discount_percent'] ?>%</td>
                    <td>
                        <?php if ($appliesTo === 'all'): ?>
                        <span class="adm-badge adm-badge--gray">All Products</span>
                        <?php else: ?>
                        <span class="adm-badge adm-badge--gold" title="Product IDs: <?= htmlspecialchars($d['product_ids']) ?>">
                            <?= count($prodIds) ?> item<?= count($prodIds) !== 1 ? 's' : '' ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($d['min_quantity']): ?>
                        <div style="font-size:11px;color:var(--adm-muted);margin-top:2px">Min qty: <?= $d['min_quantity'] ?></div>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:12px;color:var(--adm-muted)">
                        <?php if (!$d['start_date'] && !$d['end_date']): ?>
                        <span>No limit</span>
                        <?php else: ?>
                        <div><?= $d['start_date'] ? date('M j, Y', strtotime($d['start_date'])) : '∞' ?></div>
                        <div>→ <?= $d['end_date'] ? date('M j, Y', strtotime($d['end_date'])) : '∞' ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($live): ?>
                        <span class="adm-badge adm-badge--green">● Live</span>
                        <?php elseif ($expired): ?>
                        <span class="adm-badge adm-badge--red">Expired</span>
                        <?php else: ?>
                        <span class="adm-badge adm-badge--gray">Paused</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap">
                            <a href="?edit=<?= $d['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= SITE_URL ?>/admin/discounts/<?= $d['id'] ?>/toggle"
                               class="adm-btn adm-btn--ghost adm-btn--sm" title="<?= $live ? 'Pause' : 'Activate' ?>">
                                <?= $live ? '⏸' : '▶' ?>
                            </a>
                            <a href="<?= SITE_URL ?>/admin/discounts/<?= $d['id'] ?>/delete"
                               class="adm-btn adm-btn--danger adm-btn--sm"
                               data-confirm="Delete this discount permanently?">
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

    <!-- Form -->
    <div class="admin-card">
        <div class="admin-card__header">
            <div class="admin-card__title"><?= $editing ? 'Edit Discount' : 'New Discount' ?></div>
            <?php if ($editing): ?><a href="<?= SITE_URL ?>/admin/discounts" class="adm-btn adm-btn--ghost adm-btn--sm">✕</a><?php endif; ?>
        </div>
        <div class="admin-card__body">
            <form method="POST" action="<?= SITE_URL ?>/admin/discounts" id="discount-form">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>

                <!-- Type -->
                <div class="adm-form-group">
                    <label class="adm-label">Type</label>
                    <div style="display:flex;gap:8px">
                        <label class="type-pill <?= ($editing['type'] ?? 'time_based') === 'time_based' ? 'active' : '' ?>">
                            <input type="radio" name="type" value="time_based" style="display:none"
                                   <?= ($editing['type'] ?? 'time_based') !== 'quantity_based' ? 'checked' : '' ?>>
                            ⏱ Time-Based
                        </label>
                        <label class="type-pill <?= ($editing['type'] ?? '') === 'quantity_based' ? 'active' : '' ?>">
                            <input type="radio" name="type" value="quantity_based" style="display:none"
                                   <?= ($editing['type'] ?? '') === 'quantity_based' ? 'checked' : '' ?>>
                            📦 Quantity Tier
                        </label>
                    </div>
                </div>

                <!-- Name -->
                <div class="adm-form-group">
                    <label class="adm-label">Name *</label>
                    <input class="adm-input" name="name" required placeholder="e.g. Summer Flash Sale"
                           value="<?= htmlspecialchars($editing['name'] ?? '') ?>">
                </div>

                <!-- Percent -->
                <div class="adm-form-group">
                    <label class="adm-label">Discount % *</label>
                    <div style="position:relative">
                        <input class="adm-input" name="discount_percent" type="number"
                               step="0.5" min="1" max="90" required placeholder="15"
                               style="padding-right:36px"
                               value="<?= htmlspecialchars($editing['discount_percent'] ?? '') ?>">
                        <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-weight:700;color:var(--adm-muted)">%</span>
                    </div>
                </div>

                <!-- Min Qty (quantity_based only) -->
                <div id="qty-field" style="display:<?= ($editing['type'] ?? '') === 'quantity_based' ? 'block' : 'none' ?>">
                    <div class="adm-form-group">
                        <label class="adm-label">Minimum Cart Quantity</label>
                        <input class="adm-input" name="min_quantity" type="number" min="1"
                               placeholder="e.g. 2 → buy 2+ to unlock discount"
                               value="<?= htmlspecialchars($editing['min_quantity'] ?? '') ?>">
                        <div style="font-size:12px;color:var(--adm-muted);margin-top:5px">
                            Customer's cart must have at least this quantity.
                        </div>
                    </div>
                </div>

                <!-- Schedule -->
                <div class="adm-form-group">
                    <label class="adm-label">Schedule
                        <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--adm-muted)"> — optional</span>
                    </label>
                    <div class="adm-date-grid">
                        <div>
                            <div style="font-size:11px;color:var(--adm-muted);margin-bottom:4px;font-weight:600">START DATE</div>
                            <input class="adm-input" name="start_date" type="datetime-local"
                                   value="<?= $editing ? substr($editing['start_date'] ?? '', 0, 16) : '' ?>">
                        </div>
                        <div>
                            <div style="font-size:11px;color:var(--adm-muted);margin-bottom:4px;font-weight:600">END DATE</div>
                            <input class="adm-input" name="end_date" type="datetime-local"
                                   value="<?= $editing ? substr($editing['end_date'] ?? '', 0, 16) : '' ?>">
                        </div>
                    </div>
                    <div style="font-size:12px;color:var(--adm-muted);margin-top:6px">
                        Leave blank for unlimited duration.
                    </div>
                </div>

                <!-- Applies To -->
                <div class="adm-form-group">
                    <label class="adm-label">Applies To</label>
                    <div style="display:flex;gap:10px;margin-bottom:14px">
                        <label class="scope-card <?= ($editing['applies_to'] ?? 'all') === 'all' ? 'active' : '' ?>" id="scope-all-label">
                            <input type="radio" name="applies_to" value="all" id="scope-all"
                                   <?= ($editing['applies_to'] ?? 'all') === 'all' ? 'checked' : '' ?>
                                   style="accent-color:var(--adm-gold)">
                            <div style="margin-left:8px;display:inline">
                                <div style="font-weight:600;font-size:13px">🌐 All Products</div>
                                <div style="font-size:11px;color:var(--adm-muted)">Site-wide sale</div>
                            </div>
                        </label>
                        <label class="scope-card <?= ($editing['applies_to'] ?? '') === 'specific' ? 'active' : '' ?>" id="scope-specific-label">
                            <input type="radio" name="applies_to" value="specific" id="scope-specific"
                                   <?= ($editing['applies_to'] ?? '') === 'specific' ? 'checked' : '' ?>
                                   style="accent-color:var(--adm-gold)">
                            <div style="margin-left:8px;display:inline">
                                <div style="font-weight:600;font-size:13px">🎯 Selected Items</div>
                                <div style="font-size:11px;color:var(--adm-muted)">Pick below</div>
                            </div>
                        </label>
                    </div>

                    <!-- Product Picker -->
                    <div class="picker-section <?= ($editing['applies_to'] ?? '') === 'specific' ? 'visible' : '' ?>" id="product-picker-wrap">
                        <div style="display:flex;gap:7px;margin-bottom:8px">
                            <input type="text" id="prod-search" placeholder="Search products…"
                                   class="adm-input" style="flex:1;padding:8px 10px;font-size:13px">
                            <button type="button" onclick="selectAll(true)" class="adm-btn adm-btn--ghost adm-btn--sm">All</button>
                            <button type="button" onclick="selectAll(false)" class="adm-btn adm-btn--ghost adm-btn--sm">None</button>
                        </div>
                        <div class="product-picker" id="product-picker">
                            <?php
                            $selectedIds = [];
                            if ($editing && ($editing['applies_to'] ?? '') === 'specific' && !empty($editing['product_ids'])) {
                                $selectedIds = array_map('intval', explode(',', $editing['product_ids']));
                            }
                            $lastCat = '';
                            foreach ($allProducts as $prod):
                                if ($prod['cat_name'] !== $lastCat):
                                    $lastCat = $prod['cat_name']; ?>
                            <div style="font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--adm-muted);padding:8px 8px 3px"><?= htmlspecialchars($lastCat) ?></div>
                                <?php endif; ?>
                            <label class="product-picker-item">
                                <input type="checkbox" name="product_ids[]" value="<?= $prod['id'] ?>"
                                       class="prod-check"
                                       <?= in_array($prod['id'], $selectedIds) ? 'checked' : '' ?>>
                                <span class="product-picker-item__name"><?= htmlspecialchars($prod['name']) ?></span>
                                <span class="product-picker-item__id">#<?= $prod['id'] ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div style="font-size:12px;color:var(--adm-muted);margin-top:6px" id="picker-count">
                            <?= count($selectedIds) ?> product<?= count($selectedIds) !== 1 ? 's' : '' ?> selected
                        </div>
                    </div>
                </div>

                <!-- Active toggle -->
                <div style="display:flex;align-items:center;justify-content:space-between;padding:13px 16px;background:var(--adm-bg);border-radius:8px;margin-bottom:20px">
                    <div>
                        <div style="font-weight:600;font-size:13.5px">Active</div>
                        <div style="font-size:12px;color:var(--adm-muted)">Make discount live now</div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_active" value="1"
                               <?= ($editing['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div style="display:flex;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold" style="flex:1;justify-content:center;padding:12px">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <?= $editing ? 'Update' : 'Create' ?> Discount
                    </button>
                    <?php if ($editing): ?>
                    <a href="<?= SITE_URL ?>/admin/discounts" class="adm-btn adm-btn--ghost">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Type pills toggle
document.querySelectorAll('.type-pill').forEach(pill => {
    pill.addEventListener('click', () => {
        document.querySelectorAll('.type-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        document.getElementById('qty-field').style.display =
            pill.querySelector('input').value === 'quantity_based' ? 'block' : 'none';
    });
});

// Scope cards
function updateScope() {
    const isSpecific = document.getElementById('scope-specific').checked;
    document.getElementById('product-picker-wrap').classList.toggle('visible', isSpecific);
    document.getElementById('scope-all-label').classList.toggle('active', !isSpecific);
    document.getElementById('scope-specific-label').classList.toggle('active', isSpecific);
}
document.querySelectorAll('input[name="applies_to"]').forEach(r => r.addEventListener('change', updateScope));
updateScope();

// Product search filter
document.getElementById('prod-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-picker-item').forEach(item => {
        item.style.display = item.querySelector('.product-picker-item__name').textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

// Select all / none
function selectAll(state) {
    document.querySelectorAll('.prod-check').forEach(cb => cb.checked = state);
    updateCount();
}

// Count display
function updateCount() {
    const n = document.querySelectorAll('.prod-check:checked').length;
    document.getElementById('picker-count').textContent = n + ' product' + (n !== 1 ? 's' : '') + ' selected';
}
document.querySelectorAll('.prod-check').forEach(cb => cb.addEventListener('change', updateCount));

// On submit: disable unchecked product boxes if "all" selected
document.getElementById('discount-form').addEventListener('submit', function() {
    if (document.getElementById('scope-all').checked) {
        document.querySelectorAll('.prod-check').forEach(cb => { cb.disabled = true; });
    }
});
</script>

<?php require __DIR__ . '/layout/footer.php'; ?>
