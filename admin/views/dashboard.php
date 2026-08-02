<?php require __DIR__ . '/layout/header.php'; ?>

<!-- Stat Cards -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-card__label">Total Revenue</div>
        <div class="stat-card__value"><?= formatPrice($stats['total_revenue'] ?? 0) ?></div>
        <div class="stat-card__sub">All time · <?= $stats['total_orders'] ?? 0 ?> orders</div>
        <div class="stat-card__icon"><i class="fa-solid fa-dollar-sign"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Today's Revenue</div>
        <div class="stat-card__value"><?= formatPrice($stats['today_revenue'] ?? 0) ?></div>
        <div class="stat-card__sub"><?= $stats['today_orders'] ?? 0 ?> orders today</div>
        <div class="stat-card__icon"><i class="fa-regular fa-calendar"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Pending Orders</div>
        <div class="stat-card__value"><?= $stats['pending'] ?? 0 ?></div>
        <div class="stat-card__sub"><?= $stats['delivered'] ?? 0 ?> delivered all time</div>
        <div class="stat-card__icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Products / Users</div>
        <div class="stat-card__value"><?= $productCount ?></div>
        <div class="stat-card__sub"><?= $userCount ?> customers · <?= $lowStock ?> low stock</div>
        <div class="stat-card__icon"><i class="fa-solid fa-boxes-stacked"></i></div>
    </div>
</div>

<div class="adm-dash-grid">
    <!-- Revenue Chart -->
    <div class="admin-card">
        <div class="admin-card__header">
            <div class="admin-card__title">Revenue — Last 6 Months</div>
        </div>
        <div class="admin-card__body">
            <canvas id="revenueChart" height="90"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="admin-card">
        <div class="admin-card__header">
            <div class="admin-card__title">Top Selling Products</div>
        </div>
        <div class="admin-card__body" style="padding:0">
            <?php if (empty($topProducts)): ?>
            <div style="padding:24px;color:var(--adm-muted);text-align:center">No sales data yet</div>
            <?php else: ?>
            <?php foreach ($topProducts as $i => $tp): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid var(--adm-border)">
                <span style="width:22px;height:22px;border-radius:50%;background:var(--adm-bg);font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;color:var(--adm-muted)"><?= $i+1 ?></span>
                <div style="flex:1;min-width:0"><div style="font-weight:500;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($tp['name']) ?></div><div style="font-size:11px;color:var(--adm-muted)"><?= $tp['sold'] ?> units sold</div></div>
                <div style="font-weight:600;font-size:13px;color:var(--adm-green)"><?= formatPrice($tp['revenue']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="admin-card">
    <div class="admin-card__header">
        <div class="admin-card__title">Recent Orders</div>
        <a href="<?= SITE_URL ?>/admin/orders" class="adm-btn adm-btn--ghost adm-btn--sm">View All</a>
    </div>
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr>
                <th>Order #</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php if (empty($recentOrders)): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--adm-muted);padding:40px">No orders yet</td></tr>
            <?php else: ?>
            <?php foreach ($recentOrders as $order): ?>
            <tr>
                <td><a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" style="font-family:monospace;font-weight:600;font-size:12px;color:var(--adm-gold)"><?= htmlspecialchars($order['order_number']) ?></a></td>
                <td><?= htmlspecialchars($order['customer_name'] ?? $order['shipping_name']) ?></td>
                <td style="color:var(--adm-muted);font-size:12px"><?= date('M j, g:ia', strtotime($order['created_at'])) ?></td>
                <td style="font-weight:600"><?= formatPrice($order['total']) ?></td>
                <td><span class="adm-badge adm-badge--gray"><?= strtoupper($order['payment_method']) ?></span></td>
                <td><span class="adm-badge adm-badge--<?= $order['status'] === 'delivered' ? 'green' : ($order['status'] === 'pending' ? 'yellow' : ($order['status'] === 'cancelled' ? 'red' : 'blue')) ?>"><?= ucfirst($order['status']) ?></span></td>
                <td><a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" class="adm-btn adm-btn--ghost adm-btn--sm">View</a></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
if (ctx) {
    const labels = <?= json_encode(array_column($monthlyRevenue, 'month')) ?>;
    const data   = <?= json_encode(array_map(fn($r) => round($r['revenue'], 2), $monthlyRevenue)) ?>;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Revenue ($)',
                data,
                backgroundColor: 'rgba(200,169,126,0.25)',
                borderColor: '#c8a97e',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#f0ede8' }, ticks: { font: { family: 'DM Sans' }, color: '#9e9189' } },
                x: { grid: { display: false }, ticks: { font: { family: 'DM Sans' }, color: '#9e9189' } }
            }
        }
    });
}
</script>

<?php require __DIR__ . '/layout/footer.php'; ?>
