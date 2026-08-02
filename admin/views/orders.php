<?php // admin/views/orders.php
require __DIR__ . '/layout/header.php'; ?>

<!-- Status filter tabs -->
<div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap">
    <?php
    $allStatuses = ['', 'pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $labels = ['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
    $currentStatus = $_GET['status'] ?? '';
    foreach ($allStatuses as $s):
        $cnt = $statusCounts[$s] ?? ($s === '' ? array_sum($statusCounts) : 0);
    ?>
    <a href="?<?= $s ? 'status='.$s : '' ?>"
       style="padding:7px 16px;border-radius:20px;font-size:13px;font-weight:500;border:1px solid var(--adm-border);background:<?= $currentStatus === $s ? '#2a1f15' : 'white' ?>;color:<?= $currentStatus === $s ? 'white' : 'var(--adm-text)' ?>">
        <?= $labels[$s] ?> <?php if ($s === 'pending' && ($statusCounts['pending'] ?? 0) > 0): ?><span style="background:#c0392b;color:white;border-radius:10px;padding:1px 7px;font-size:10px;margin-left:4px"><?= $statusCounts['pending'] ?></span><?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-card">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr>
                <th>Order #</th><th>Customer</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php if (empty($orders)): ?>
            <tr><td colspan="8" style="text-align:center;padding:48px;color:var(--adm-muted)">No orders found</td></tr>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" style="font-family:monospace;font-weight:600;font-size:12px;color:var(--adm-gold)"><?= htmlspecialchars($order['order_number']) ?></a></td>
                <td>
                    <div style="font-weight:500"><?= htmlspecialchars($order['customer_name'] ?? $order['shipping_name']) ?></div>
                    <div style="font-size:11px;color:var(--adm-muted)"><?= htmlspecialchars($order['customer_email'] ?? $order['shipping_email']) ?></div>
                </td>
                <td style="color:var(--adm-muted);font-size:12px"><?= date('M j, Y', strtotime($order['created_at'])) ?><br><?= date('g:ia', strtotime($order['created_at'])) ?></td>
                <td style="text-align:center"><?= $order['item_count'] ?></td>
                <td style="font-weight:600"><?= formatPrice($order['total']) ?></td>
                <td><span class="adm-badge adm-badge--gray"><?= strtoupper($order['payment_method']) ?></span></td>
                <td>
                    <?php $badge = match($order['status']) { 'delivered'=>'green','pending'=>'yellow','cancelled','refunded'=>'red', default=>'blue' }; ?>
                    <span class="adm-badge adm-badge--<?= $badge ?>"><?= ucfirst($order['status']) ?></span>
                </td>
                <td><a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm">View</a></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
