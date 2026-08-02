<?php // admin/views/settings.php
require __DIR__ . '/layout/header.php'; ?>

<form method="POST" action="<?= SITE_URL ?>/admin/settings">
<div class="adm-split-layout">

    <!-- General Settings -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">General Settings</div></div>
            <div class="admin-card__body">
                <div class="adm-form-group">
                    <label class="adm-label">Site Name</label>
                    <input class="adm-input" name="site_name" type="text" value="<?= htmlspecialchars($settings['site_name'] ?? 'Woodzilla') ?>">
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Meta Description</label>
                    <textarea class="adm-textarea" name="meta_description" rows="3"><?= htmlspecialchars($settings['meta_description'] ?? '') ?></textarea>
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Contact Email</label>
                    <input class="adm-input" name="contact_email" type="email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Contact Phone</label>
                    <input class="adm-input" name="contact_phone" type="text" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>">
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Business Address</label>
                    <textarea class="adm-textarea" name="address" rows="2"><?= htmlspecialchars($settings['address'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Currency & Shipping</div></div>
            <div class="admin-card__body">
                <div class="adm-grid-2">
                    <div class="adm-form-group">
                        <label class="adm-label">Currency Code</label>
                        <input class="adm-input" name="currency" type="text" maxlength="3" placeholder="USD" value="<?= htmlspecialchars($settings['currency'] ?? 'USD') ?>">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Currency Symbol</label>
                        <input class="adm-input" name="currency_symbol" type="text" maxlength="3" placeholder="$" value="<?= htmlspecialchars($settings['currency_symbol'] ?? '$') ?>">
                    </div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group">
                        <label class="adm-label">Shipping Cost ($)</label>
                        <input class="adm-input" name="shipping_cost" type="number" step="0.01" min="0" value="<?= htmlspecialchars($settings['shipping_cost'] ?? '15.00') ?>">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Free Shipping Above ($)</label>
                        <input class="adm-input" name="free_shipping_threshold" type="number" step="0.01" min="0" value="<?= htmlspecialchars($settings['free_shipping_threshold'] ?? '500.00') ?>">
                    </div>
                </div>
                <div style="padding:12px 16px;background:var(--adm-bg);border-radius:6px;font-size:13px;color:var(--adm-muted)">
                    <i class="fa-solid fa-circle-info" style="margin-right:6px"></i>
                    Orders above the free shipping threshold will ship for free automatically.
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp & Integration -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title"><i class="fa-brands fa-whatsapp" style="color:#25d366;margin-right:8px"></i>WhatsApp Integration</div>
            </div>
            <div class="admin-card__body">
                <div class="adm-form-group">
                    <label class="adm-label">WhatsApp Number</label>
                    <input class="adm-input" name="whatsapp_number" type="text" placeholder="+923001234567" value="<?= htmlspecialchars($settings['whatsapp_number'] ?? '') ?>">
                    <div style="font-size:12px;color:var(--adm-muted);margin-top:6px">Include country code with + prefix. No spaces or dashes.</div>
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Default Message</label>
                    <textarea class="adm-textarea" name="whatsapp_default_message" rows="3" placeholder="Hello! I am interested in your products from Woodzilla."><?= htmlspecialchars($settings['whatsapp_default_message'] ?? '') ?></textarea>
                    <div style="font-size:12px;color:var(--adm-muted);margin-top:6px">Used for the floating WhatsApp button. Product-specific messages override this.</div>
                </div>

                <div style="padding:16px;background:#f0fff4;border-radius:8px;border:1px solid #b7e4c7">
                    <div style="font-weight:600;font-size:13px;color:#2d6a4f;margin-bottom:8px"><i class="fa-brands fa-whatsapp" style="margin-right:6px"></i>WhatsApp Preview</div>
                    <div style="font-size:12px;color:#2d6a4f">Floating button links to:<br>
                    <code style="background:rgba(0,0,0,.05);padding:2px 6px;border-radius:3px;font-size:11px">wa.me/<?= preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '923001234567') ?></code></div>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">System Info</div></div>
            <div class="admin-card__body">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <?php foreach ([
                        'PHP Version'   => PHP_VERSION,
                        'Server'        => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                        'Database'      => 'MySQL (PDO)',
                        'Site URL'      => SITE_URL,
                        'Upload Path'   => UPLOAD_PATH,
                    ] as $label => $val): ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:10px;border-bottom:1px solid var(--adm-border)">
                        <span style="font-size:13px;color:var(--adm-muted)"><?= $label ?></span>
                        <span style="font-family:monospace;font-size:12px;background:var(--adm-bg);padding:3px 8px;border-radius:4px"><?= htmlspecialchars($val) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <button type="submit" class="adm-btn adm-btn--gold" style="justify-content:center;padding:14px">
            <i class="fa-solid fa-floppy-disk"></i> Save All Settings
        </button>
    </div>
</div>
</form>

<?php require __DIR__ . '/layout/footer.php'; ?>
