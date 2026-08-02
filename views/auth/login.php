<?php // views/auth/login.php
$pageTitle = 'Login';
$floatBanner = null;
require_once __DIR__ . '/../layout/header.php';
?>
<div class="auth-page" style="margin-top:var(--header-h)">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=900" alt="Woodzilla furniture">
        <div class="auth-visual__content">
            <h2 class="auth-visual__title">Every piece has a story.<br>Let's find yours.</h2>
            <p class="auth-visual__sub">Premium handcrafted furniture since 2010.</p>
        </div>
    </div>
    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h1>Welcome Back</h1>
            <p>Sign in to your Woodzilla account</p>
            <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= SITE_URL ?>/login">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-input" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:8px">Sign In</button>
            </form>
            <div class="auth-switch">Don't have an account? <a href="<?= SITE_URL ?>/register">Create one</a></div>
            <div style="margin-top:16px;padding:12px;background:var(--cream);border-radius:var(--radius);font-size:12px;color:var(--stone)">
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
