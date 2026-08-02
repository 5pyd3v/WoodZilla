<?php // views/auth/register.php
$pageTitle = 'Create Account';
$floatBanner = null;
require_once __DIR__ . '/../layout/header.php';
?>
<div class="auth-page" style="margin-top:var(--header-h)">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1600210492493-0946911123ea?w=900" alt="Woodzilla">
        <div class="auth-visual__content">
            <h2 class="auth-visual__title">Join the Woodzilla Family</h2>
            <p class="auth-visual__sub">Create an account to save your wishlist, track orders, and access exclusive member discounts.</p>
        </div>
    </div>
    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h1>Create Account</h1>
            <p>Join thousands of happy Woodzilla customers</p>
            <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= SITE_URL ?>/register">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <input class="form-input" id="name" name="name" type="text" required autocomplete="name" placeholder="Your full name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input class="form-input" id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input class="form-input" id="phone" name="phone" type="tel" autocomplete="tel" placeholder="+92 300 1234567">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password * <span class="form-hint" style="display:inline">(min 8 characters)</span></label>
                    <input class="form-input" id="password" name="password" type="password" required autocomplete="new-password" minlength="8" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                    <input class="form-input" id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password" placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:8px">Create Account</button>
            </form>
            <div class="auth-switch">Already have an account? <a href="<?= SITE_URL ?>/login">Sign in</a></div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
