<?php // views/404.php
$pageTitle = '404 — Not Found';
$floatBanner = null;
if (!function_exists('getSetting')) {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../config/helpers.php';
}
require_once __DIR__ . '/layout/header.php';
?>
<div class="page-wrap">
<div class="empty-state" style="min-height:70vh;display:flex;flex-direction:column;align-items:center;justify-content:center">
    <div style="font-family:var(--font-serif);font-size:6rem;font-weight:300;color:var(--gold-light);line-height:1">404</div>
    <div class="empty-state__title" style="margin-top:20px">Page Not Found</div>
    <div class="empty-state__text">The page you're looking for doesn't exist or has been moved.</div>
    <a href="<?= SITE_URL ?>/" class="btn btn--primary btn--lg mt-16">Back to Home</a>
</div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
