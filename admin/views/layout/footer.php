</div><!-- /.admin-content -->
</main><!-- /.admin-main -->

<script>
window.WZ_SITE_URL = '<?= SITE_URL ?>';
const ADM_API = WZ_SITE_URL + '/admin/api/orders.php';

// ── Mobile sidebar toggle ──────────────────────────────
const sidebarToggle = document.getElementById('admin-sidebar-toggle');
const sidebar       = document.querySelector('.admin-sidebar');
const overlay       = document.getElementById('sidebar-overlay');

function showToggle() {
    if (sidebarToggle) sidebarToggle.style.display = window.innerWidth <= 960 ? 'flex' : 'none';
}
showToggle();
window.addEventListener('resize', showToggle);

sidebarToggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    overlay?.classList.toggle('visible');
});
overlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('visible');
});

// Confirm-delete links
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
        if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
});

// Inline order status update (used in order detail page)
async function updateOrderStatus(orderId, status) {
    const res = await fetch(ADM_API, {
        method: 'POST',
        body: new URLSearchParams({ action: 'update_status', order_id: orderId, status })
    });
    const data = await res.json();
    if (data.success) location.reload();
    else alert('Error updating order status.');
}

// Image file preview
document.querySelectorAll('.image-preview-input').forEach(input => {
    input.addEventListener('change', function() {
        const preview = document.getElementById(this.dataset.preview);
        if (!preview) return;
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        if (this.files[0]) reader.readAsDataURL(this.files[0]);
    });
});

// Auto-dismiss alerts after 5s
document.querySelectorAll('.adm-alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.4s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 400);
    }, 5000);
});

// Active nav link highlight
const currentPath = window.location.pathname;
document.querySelectorAll('.admin-nav-link').forEach(link => {
    const href = link.getAttribute('href') || '';
    if (href && currentPath.includes(href.split('/').pop()) && href !== WZ_SITE_URL + '/admin') {
        link.classList.add('active');
    }
});
</script>
</body>
</html>
