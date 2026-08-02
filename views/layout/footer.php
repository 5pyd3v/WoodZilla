</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-top container">
        <div class="footer-brand">
            <a href="<?= SITE_URL ?>/" class="logo logo--footer">
                <span class="logo__icon">
                    <svg width="24" height="24" viewBox="0 0 28 28" fill="none">
                                <img src="./assets/woodzilla.jpeg" alt="Woodzilla Logo">
                    </svg>
                </span>
                <span class="logo__text">Woodzilla</span>
            </a>
            <p class="footer-tagline">Crafted for generations.<br>Where nature meets design.</p>
            <div class="footer-social">
                <a href="https://www.instagram.com/wood_zila?igsh=NnU4b3hqMDhvbXpr&utm_source=qr" class="social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <!--<a href="#" class="social-link" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>-->
                <a href="https://www.facebook.com/share/1CFEMa1SAz/?mibextid=wwXIfr" class="social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <div class="footer-col">
                <h4 class="footer-col__title">Collection</h4>
                <a href="<?= SITE_URL ?>/products?category=dining-tables">Dining Tables</a>
                <a href="<?= SITE_URL ?>/products?category=chairs-seating">Chairs & Seating</a>
                <a href="<?= SITE_URL ?>/products?category=bedroom-furniture">Bedroom</a>
                <a href="<?= SITE_URL ?>/products?category=coffee-tables">Coffee Tables</a>
                <a href="<?= SITE_URL ?>/products?category=outdoor-furniture">Outdoor</a>
            </div>
            <div class="footer-col">
                <h4 class="footer-col__title">Account</h4>
                <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/profile">My Profile</a>
                <a href="<?= SITE_URL ?>/orders">Order History</a>
                <a href="<?= SITE_URL ?>/wishlist">Wishlist</a>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/login">Login</a>
                <a href="<?= SITE_URL ?>/register">Create Account</a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/cart">Shopping Cart</a>
            </div>
            <div class="footer-col">
                <h4 class="footer-col__title">Contact</h4>
                <a href="tel:<?= getSetting('contact_phone') ?>"><?= getSetting('contact_phone') ?></a>
                <a href="mailto:<?= getSetting('contact_email') ?>"><?= getSetting('contact_email') ?></a>
                <p class="footer-address"><?= getSetting('address') ?></p>
            </div>
        </div>
    </div>

    <div class="footer-bottom container">
        <p>&copy; <?= date('Y') ?> Woodzilla. All rights reserved.</p>
        <p class="footer-craft">Handcrafted with <i class="fa-solid fa-heart fa-xs" style="color:#c8a97e"></i> in Pakistan</p>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', getSetting('whatsapp_number', WHATSAPP_NUMBER)) ?>?text=<?= urlencode(getSetting('whatsapp_default_message', 'Hello! I am interested in your products from Woodzilla.')) ?>"
   class="whatsapp-fab" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="whatsapp-fab__tooltip">Chat with us</span>
</a>

<!-- Toast Notification -->
<div class="toast-container" id="toast-container" aria-live="polite" aria-atomic="true"></div>

<!-- Globals for JS (must come before main.js) -->
<script>
window.WZ_SITE_URL      = '<?= SITE_URL ?>';
window.WZ_IS_LOGGED_IN  = <?= isLoggedIn() ? 'true' : 'false' ?>;
window.WZ_FREE_SHIPPING = <?= getFreeShippingThreshold() ?>;
window.WZ_CURRENCY      = '<?= getCurrencySymbol() ?>';
</script>
<!-- Main JS -->
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<?= isset($extraScripts) ? $extraScripts : '' ?>
</body>
</html>
