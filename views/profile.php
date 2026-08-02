<?php // views/profile.php
$pageTitle = 'My Profile';
$floatBanner = null;
require_once __DIR__ . '/layout/header.php';
?>
<div class="page-wrap">
<div class="page-hero" style="height:180px"><div class="container"><h1 class="page-hero__title">My Account</h1></div></div>
<div class="container">
<div class="account-layout">
    <nav class="account-nav">
        <a href="<?= SITE_URL ?>/profile" class="account-nav__link active"><i class="fa-regular fa-user fa-sm"></i> Profile</a>
        <a href="<?= SITE_URL ?>/orders" class="account-nav__link"><i class="fa-regular fa-rectangle-list fa-sm"></i> Orders</a>
        <a href="<?= SITE_URL ?>/wishlist" class="account-nav__link"><i class="fa-regular fa-heart fa-sm"></i> Wishlist</a>
        <div class="account-nav__divider"></div>
        <a href="<?= SITE_URL ?>/logout" class="account-nav__link" style="color:var(--error)"><i class="fa-solid fa-arrow-right-from-bracket fa-sm"></i> Logout</a>
    </nav>
    <div>
        <?php if (!empty($_SESSION['success'])): ?><div class="alert alert--success"><i class="fa-solid fa-circle-check"></i><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div><?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?><div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
        <div style="font-family:var(--font-serif);font-size:1.6rem;margin-bottom:28px">Profile Settings</div>
        <form method="POST" action="<?= SITE_URL ?>/profile">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Full Name</label><input class="form-input" name="name" type="text" value="<?= htmlspecialchars($user['name']) ?>" required></div>
                <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:.6;cursor:not-allowed"></div>
                <div class="form-group"><label class="form-label">Phone</label><input class="form-input" name="phone" type="tel" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
            </div>
            <div class="form-group"><label class="form-label">Address</label><textarea class="form-textarea" name="address" style="min-height:70px"><?= htmlspecialchars($user['address'] ?? '') ?></textarea></div>
            <div style="border-top:1px solid var(--mist);margin:28px 0 24px;padding-top:24px"><div style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:16px">Change Password</div>
            <div class="form-grid">
                <div class="form-group"><label class="form-label">New Password</label><input class="form-input" name="new_password" type="password" placeholder="Leave blank to keep current" minlength="8"></div>
                <div class="form-group"><label class="form-label">Confirm Password</label><input class="form-input" name="confirm_password" type="password" placeholder="Confirm new password"></div>
            </div></div>
            <button type="submit" class="btn btn--primary">Save Changes</button>
        </form>
    </div>
</div>
</div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
