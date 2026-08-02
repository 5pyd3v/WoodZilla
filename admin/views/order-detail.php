<?php // admin/views/order-detail.php
require __DIR__ . '/layout/header.php'; ?>

<div class="adm-split-layout">

    <!-- Left -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <!-- Order Items -->
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Order Items</div>
                <span style="font-family:monospace;font-size:13px;color:var(--adm-muted)"><?= htmlspecialchars($order['order_number']) ?></span>
            </div>
            <table class="admin-table">
                <thead><tr><th>Product</th><th>Material</th><th>Qty</th><th>Unit Price</th><th>Discount</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td style="font-weight:500"><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= htmlspecialchars($item['material_name'] ?? '—') ?></td>
                    <td style="text-align:center"><?= $item['quantity'] ?></td>
                    <td><?= formatPrice($item['unit_price']) ?></td>
                    <td><?= $item['discount_percent'] > 0 ? $item['discount_percent'].'%' : '—' ?></td>
                    <td style="font-weight:600"><?= formatPrice($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Shipping Info -->
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Shipping Address</div></div>
            <div class="admin-card__body">
                <div class="adm-grid-2">
                    <?php foreach ([
                        'Name' => $order['shipping_name'], 'Email' => $order['shipping_email'],
                        'Phone' => $order['shipping_phone'], 'City' => $order['shipping_city'],
                        'Address' => $order['shipping_address'], 'Country' => $order['shipping_country'],
                    ] as $label => $val): ?>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--adm-muted);margin-bottom:4px"><?= $label ?></div>
                        <div style="font-size:14px"><?= htmlspecialchars($val) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($order['notes']): ?>
                <div style="margin-top:16px;padding:12px 16px;background:var(--adm-bg);border-radius:6px;font-size:13px">
                    <strong>Notes:</strong> <?= htmlspecialchars($order['notes']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <!-- Status Update -->
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Update Status</div></div>
            <div class="admin-card__body">
                <form method="POST" action="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>/status">
                    <div class="adm-form-group">
                        <label class="adm-label">Current Status</label>
                        <select class="adm-select" name="status">
                            <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="adm-btn adm-btn--gold" style="width:100%;justify-content:center">Update Status</button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Order Summary</div></div>
            <div class="admin-card__body" style="display:flex;flex-direction:column;gap:12px">
                <?php foreach ([
                    'Placed On'   => date('M j, Y g:ia', strtotime($order['created_at'])),
                    'Payment'     => strtoupper($order['payment_method']),
                    'Pay Status'  => ucfirst($order['payment_status']),
                    'Subtotal'    => formatPrice($order['subtotal']),
                    'Discount'    => '−'.formatPrice($order['discount_amount']),
                    'Shipping'    => formatPrice($order['shipping_cost']),
                    'Total'       => formatPrice($order['total']),
                ] as $label => $val): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:10px;border-bottom:1px solid var(--adm-border)">
                    <span style="font-size:13px;color:var(--adm-muted)"><?= $label ?></span>
                    <span style="font-weight:<?= $label === 'Total' ? '700' : '500' ?>;font-size:<?= $label === 'Total' ? '16px' : '13.5px' ?>"><?= $val ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="<?= SITE_URL ?>/admin/orders" class="adm-btn adm-btn--ghost" style="justify-content:center"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
