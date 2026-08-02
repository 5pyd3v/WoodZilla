/**
 * WOODZILLA — Main JavaScript
 * ES6+ Vanilla JS — No dependencies
 */

const WZ = (() => {
  // SITE_URL is injected by PHP in footer.php as window.WZ_SITE_URL
  const SITE_URL = (window.WZ_SITE_URL || '').replace(/\/$/, '');
  const API = {
    cart:     SITE_URL + '/api/cart.php',
    search:   SITE_URL + '/api/search.php',
    product:  SITE_URL + '/api/product.php',
    reviews:  SITE_URL + '/api/reviews.php',
    wishlist: SITE_URL + '/api/wishlist.php',
  };

  // ── Toast System ───────────────────────────────────────
  function toast(message, type = 'default', duration = 3500) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const icons = { success: '✓', error: '✕', default: 'ℹ' };
    const el = document.createElement('div');
    el.className = `toast toast--${type}`;
    el.innerHTML = `<span>${icons[type] || 'ℹ'}</span><span>${message}</span>`;
    container.appendChild(el);
    setTimeout(() => {
      el.style.animation = 'slideInLeft 0.3s reverse forwards';
      setTimeout(() => el.remove(), 280);
    }, duration);
  }

  // ── Fetch Helpers ──────────────────────────────────────
  async function post(url, data) {
    const body = new URLSearchParams(data);
    const res = await fetch(url, { method: 'POST', body });
    return res.json();
  }

  async function get(url, params = {}) {
    const qs = new URLSearchParams(params).toString();
    const res = await fetch(url + (qs ? '?' + qs : ''));
    return res.json();
  }

  // ── Cart Badge ─────────────────────────────────────────
  function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    badge.textContent = count;
    badge.hidden = count === 0;
  }

  // ── Add to Cart ────────────────────────────────────────
  async function addToCart(productId, qty = 1, materialId = null, btn = null) {
    if (btn) { btn.disabled = true; btn.textContent = '…'; }

    try {
      const data = await post(API.cart, { action: 'add', product_id: productId, quantity: qty, material_id: materialId || '' });
      if (data.success) {
        updateCartBadge(data.cart_count);
        toast('Added to cart', 'success');
      } else {
        toast(data.message || 'Could not add to cart.', 'error');
      }
    } catch {
      toast('Network error. Please try again.', 'error');
    } finally {
      if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-plus"></i>'; }
    }
  }

  // ── Header Scroll Effect ───────────────────────────────
  function initHeader() {
    const header = document.getElementById('site-header');
    if (!header) return;
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── Mobile Menu ─────────────────────────────────────────
  function initMobileMenu() {
    const btn  = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    btn.addEventListener('click', () => {
      const open = menu.classList.toggle('open');
      btn.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open);
      menu.setAttribute('aria-hidden', !open);
      document.body.style.overflow = open ? 'hidden' : '';
    });
  }

  // ── Search Panel ────────────────────────────────────────
  function initSearch() {
    const toggle   = document.getElementById('search-toggle');
    const panel    = document.getElementById('search-panel');
    const input    = document.getElementById('live-search-input');
    const closeBtn = document.getElementById('search-close');
    const results  = document.getElementById('search-results');
    if (!toggle || !panel) return;

    let searchTimeout;

    function openSearch() {
      panel.classList.add('open');
      document.body.style.overflow = 'hidden';
      setTimeout(() => input?.focus(), 200);
    }
    function closeSearch() {
      panel.classList.remove('open');
      document.body.style.overflow = '';
      if (results) results.innerHTML = '';
    }

    toggle.addEventListener('click', openSearch);
    closeBtn?.addEventListener('click', closeSearch);

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeSearch();
      if ((e.metaKey || e.ctrlKey) && e.key === 'k') { e.preventDefault(); openSearch(); }
    });

    input?.addEventListener('input', () => {
      clearTimeout(searchTimeout);
      const q = input.value.trim();
      if (q.length < 2) { results.innerHTML = ''; return; }

      searchTimeout = setTimeout(async () => {
        results.innerHTML = '<p style="padding:12px;color:var(--stone);font-size:13px">Searching…</p>';
        try {
          const data = await get(API.search, { q });
          if (!data.results.length) {
            results.innerHTML = '<p style="padding:12px;color:var(--stone);font-size:13px">No results found.</p>';
            return;
          }
          results.innerHTML = data.results.map(r => `
            <a href="${r.url}" class="search-result-item">
              ${r.primary_image ? `<img src="${r.primary_image}" alt="${r.name}" loading="lazy">` : '<div style="width:52px;height:52px;border-radius:4px;background:var(--mist)"></div>'}
              <div class="search-result-item__info">
                <div class="search-result-item__name">${r.name}</div>
                <div class="search-result-item__cat">${r.category_name}</div>
              </div>
              <span class="search-result-item__price">${r.price_fmt}</span>
            </a>
          `).join('');
        } catch { results.innerHTML = '<p style="padding:12px;color:var(--error);font-size:13px">Search failed.</p>'; }
      }, 280);
    });
  }

  // ── Offer Banner ───────────────────────────────────────
  function initOfferBanner() {
    const banner  = document.getElementById('offer-banner');
    const closeBtn = document.getElementById('close-banner');
    const overlay = document.getElementById('banner-overlay');
    if (!banner) return;

    const dismissed = sessionStorage.getItem('wz_banner_dismissed');
    if (dismissed) { banner.remove(); return; }

    function closeBanner() {
      banner.style.opacity = '0';
      banner.style.pointerEvents = 'none';
      setTimeout(() => banner.remove(), 400);
      sessionStorage.setItem('wz_banner_dismissed', '1');
    }

    closeBtn?.addEventListener('click', closeBanner);
    overlay?.addEventListener('click', closeBanner);
    banner.style.transition = 'opacity 0.4s';
  }

  // ── Hero Slider ─────────────────────────────────────────
  function initHeroSlider() {
    const slides = document.querySelectorAll('.hero__slide');
    const dots   = document.querySelectorAll('.hero__dot');
    if (slides.length < 2) return;

    let current = 0;
    let timer;

    function goTo(n) {
      slides[current].classList.remove('active');
      dots[current]?.classList.remove('active');
      current = (n + slides.length) % slides.length;
      slides[current].classList.add('active');
      dots[current]?.classList.add('active');
    }

    function next() { goTo(current + 1); }

    function start() { timer = setInterval(next, 5500); }
    function stop() { clearInterval(timer); }

    dots.forEach((dot, i) => dot.addEventListener('click', () => { stop(); goTo(i); start(); }));

    const sliderEl = document.querySelector('.hero__slider');
    sliderEl?.addEventListener('mouseenter', stop);
    sliderEl?.addEventListener('mouseleave', start);

    start();
  }

  // ── Product Gallery ─────────────────────────────────────
  function initProductGallery() {
    const mainImg = document.getElementById('gallery-main-img');
    const thumbs  = document.querySelectorAll('.gallery-thumb');
    if (!mainImg || !thumbs.length) return;

    thumbs.forEach(thumb => {
      thumb.addEventListener('click', () => {
        const src = thumb.dataset.src;
        mainImg.style.opacity = '0';
        setTimeout(() => {
          mainImg.src = src;
          mainImg.style.opacity = '1';
        }, 200);
        thumbs.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
      });
    });

    mainImg.style.transition = 'opacity 0.2s';
  }

  // ── Material Selector & Live Pricing ──────────────────
  function initMaterialSelector() {
    const options    = document.querySelectorAll('.material-option');
    const priceEl    = document.getElementById('product-price-main');
    const stockEl    = document.getElementById('stock-info');
    const stockDot   = document.getElementById('stock-dot');
    const savingsEl  = document.getElementById('price-savings');
    const addCartBtn = document.getElementById('add-to-cart-btn');
    const buyNowBtn  = document.getElementById('buy-now-btn');
    const hiddenMat  = document.getElementById('selected-material-id');
    const hiddenProd = document.getElementById('product-id');
    const qtyInput   = document.getElementById('product-qty');

    if (!options.length) return;

    async function updatePricing(materialId) {
      if (!hiddenProd) return;
      const productId = hiddenProd.value;
      const qty = parseInt(qtyInput?.value || 1);

      try {
        const data = await get(API.product, { action: 'material', product_id: productId, material_id: materialId, qty });
        if (!data.success) return;

        if (priceEl) priceEl.textContent = data.final_price_fmt;
        if (savingsEl) {
          savingsEl.textContent = data.savings_fmt ? `You save ${data.savings_fmt} (${data.discount_percent}% off)` : '';
          savingsEl.style.display = data.savings_fmt ? 'block' : 'none';
        }

        const inStock = data.in_stock;
        if (stockEl) stockEl.textContent = inStock ? `${data.stock} in stock` : 'Out of stock';
        if (stockDot) {
          stockDot.className = 'stock-dot';
          if (!inStock) stockDot.classList.add('stock-dot--out');
          else if (data.stock <= 5) stockDot.classList.add('stock-dot--low');
        }
        if (addCartBtn) addCartBtn.disabled = !inStock;
        if (buyNowBtn) buyNowBtn.disabled = !inStock;
      } catch (e) { console.warn('Pricing update failed:', e); }
    }

    options.forEach(option => {
      option.addEventListener('click', () => {
        const input = option.querySelector('input');
        if (!input || option.classList.contains('out-of-stock')) return;

        options.forEach(o => o.classList.remove('selected'));
        option.classList.add('selected');
        input.checked = true;

        const materialId = input.value;
        if (hiddenMat) hiddenMat.value = materialId;
        updatePricing(materialId);
      });
    });

    // Select first by default
    const first = options[0];
    if (first && !first.classList.contains('out-of-stock')) {
      first.click();
    }

    // Qty change re-computes
    qtyInput?.addEventListener('change', () => {
      const mat = hiddenMat?.value;
      if (mat) updatePricing(mat);
    });
  }

  // ── Quantity Controls ──────────────────────────────────
  function initQtyControls() {
    document.querySelectorAll('.qty-control').forEach(control => {
      const input = control.querySelector('.qty-input, .cart-qty-input');
      const inc   = control.querySelector('.qty-btn:last-of-type');
      const dec   = control.querySelector('.qty-btn:first-of-type');
      if (!input) return;

      inc?.addEventListener('click', () => {
        const max = parseInt(input.max || 99);
        const val = parseInt(input.value || 1);
        if (val < max) {
          input.value = val + 1;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
      dec?.addEventListener('click', () => {
        const min = parseInt(input.min || 0);
        const val = parseInt(input.value || 1);
        if (val > min) {
          input.value = val - 1;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
    });
  }

  // ── Add to Cart Button ─────────────────────────────────
  function initAddToCart() {
    // Product detail page — main add to cart
    const addBtn = document.getElementById('add-to-cart-btn');
    if (addBtn) {
      addBtn.addEventListener('click', () => {
        const productId  = document.getElementById('product-id')?.value;
        const materialId = document.getElementById('selected-material-id')?.value;
        const qty        = parseInt(document.getElementById('product-qty')?.value || 1);
        if (!productId) return;
        addToCart(productId, qty, materialId, addBtn);
      });
    }

    // Buy Now
    const buyBtn = document.getElementById('buy-now-btn');
    if (buyBtn) {
      buyBtn.addEventListener('click', async () => {
        const productId  = document.getElementById('product-id')?.value;
        const materialId = document.getElementById('selected-material-id')?.value;
        const qty        = parseInt(document.getElementById('product-qty')?.value || 1);
        if (!productId) return;
        buyBtn.disabled = true;
        buyBtn.textContent = 'Please wait…';
        try {
          const data = await post(API.cart, { action: 'add', product_id: productId, quantity: qty, material_id: materialId || '' });
          if (data.success) {
            updateCartBadge(data.cart_count);
            window.location.href = SITE_URL + '/checkout';
          } else toast(data.message || 'Error', 'error');
        } catch {
          toast('Network error. Please try again.', 'error');
        } finally {
          buyBtn.disabled = false;
          buyBtn.textContent = 'Buy Now';
        }
      });
    }

    // Product listing — small round + button
    document.querySelectorAll('[data-add-cart]').forEach(btn => {
      // Skip quick-add bars (handled below) and skip if already bound
      if (btn.classList.contains('product-card__quick-add')) return;
      btn.addEventListener('click', e => {
        e.preventDefault();
        e.stopPropagation();
        const productId = btn.dataset.addCart;
        addToCart(productId, 1, null, btn);
      });
    });

    // Quick-add bars (slide-up overlay on card image)
    document.querySelectorAll('.product-card__quick-add').forEach(btn => {
      btn.addEventListener('click', async e => {
        e.preventDefault();
        e.stopPropagation();
        if (btn.classList.contains('loading')) return;

        const productId = btn.dataset.addCart;
        const originalHTML = btn.innerHTML;

        btn.classList.add('loading');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin fa-sm"></i> Adding…';

        try {
          const data = await post(API.cart, { action: 'add', product_id: productId, quantity: 1, material_id: '' });
          if (data.success) {
            updateCartBadge(data.cart_count);
            btn.innerHTML = '<i class="fa-solid fa-check fa-sm"></i> Added!';
            btn.style.background = 'var(--success)';
            setTimeout(() => {
              btn.innerHTML = originalHTML;
              btn.style.background = '';
              btn.classList.remove('loading');
            }, 1800);
          } else {
            toast(data.message || 'Could not add to cart.', 'error');
            btn.innerHTML = originalHTML;
            btn.classList.remove('loading');
          }
        } catch {
          toast('Network error. Please try again.', 'error');
          btn.innerHTML = originalHTML;
          btn.classList.remove('loading');
        }
      });
    });
  }


  // ── Cart Page ──────────────────────────────────────────
  function initCartPage() {
    if (!document.querySelector('.cart-layout')) return;

    // Qty change (fires from +/- via dispatchEvent too)
    document.querySelectorAll('.cart-qty-input').forEach(input => {
      input.addEventListener('change', async () => {
        const cartId = input.dataset.cartId;
        const qty    = parseInt(input.value);
        const row    = input.closest('.cart-item');
        if (qty <= 0) {
          row?.style.setProperty('opacity', '0.3');
          await post(API.cart, { action: 'remove', cart_id: cartId });
          row?.remove();
        } else {
          await post(API.cart, { action: 'update', cart_id: cartId, quantity: qty });
        }
        await refreshCartSummary();
      });
    });

    // Remove item
    document.querySelectorAll('.cart-remove-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        const cartId = btn.dataset.cartId;
        const row    = btn.closest('.cart-item');
        row?.style.setProperty('opacity', '0.3');
        await post(API.cart, { action: 'remove', cart_id: cartId });
        row?.remove();
        await refreshCartSummary();
      });
    });

    // ── Coupon apply ──────────────────────────────────────
    async function applyCoupon() {
      const input    = document.getElementById('coupon-input');
      const errorEl  = document.getElementById('coupon-error');
      const applyBtn = document.getElementById('apply-coupon-btn');
      const code     = input?.value?.trim().toUpperCase();
      if (!code) { showCouponError('Please enter a coupon code.', errorEl); return; }
      if (applyBtn) { applyBtn.disabled = true; applyBtn.textContent = '…'; }
      const data = await post(API.cart, { action: 'coupon', code });
      if (applyBtn) { applyBtn.disabled = false; applyBtn.textContent = 'Apply'; }
      if (data.success) {
        hideCouponError(errorEl);
        swapCouponToApplied(data.code);
        toast(data.message, 'success');
        await refreshCartSummary();
      } else {
        showCouponError(data.message || 'Invalid coupon code.', errorEl);
      }
    }

    // ── Coupon remove ─────────────────────────────────────
    async function removeCoupon() {
      await post(API.cart, { action: 'remove_coupon' });
      swapCouponToInput();
      toast('Coupon removed.', 'default');
      await refreshCartSummary();
    }

    function swapCouponToApplied(code) {
      const ab = document.getElementById('coupon-applied-box');
      const ib = document.getElementById('coupon-input-box');
      if (ab) {
        ab.innerHTML = `
          <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;
                      background:#f0fff4;border:1.5px solid #b7e4c7;border-radius:8px">
            <i class="fa-solid fa-circle-check" style="color:var(--success);font-size:16px;flex-shrink:0"></i>
            <div style="flex:1">
              <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
                          color:var(--success);margin-bottom:2px">Coupon Applied</div>
              <div style="font-family:monospace;font-weight:700;font-size:14px;color:var(--bark)">${code}</div>
            </div>
            <button class="remove-coupon-trigger btn btn--danger btn--sm"
                    aria-label="Remove coupon">
              <i class="fa-solid fa-xmark"></i> Remove
            </button>
          </div>`;
        ab.style.display = 'block';
        ab.querySelector('.remove-coupon-trigger')?.addEventListener('click', removeCoupon);
      }
      if (ib) ib.style.display = 'none';
    }

    function swapCouponToInput() {
      const ab = document.getElementById('coupon-applied-box');
      const ib = document.getElementById('coupon-input-box');
      const ci = document.getElementById('coupon-input');
      if (ab) { ab.style.display = 'none'; ab.innerHTML = ''; }
      if (ib) ib.style.display = 'block';
      if (ci) ci.value = '';
      // Also hide the summary-row coupon line
      const cr = document.getElementById('coupon-disc-row');
      if (cr) cr.style.display = 'none';
    }

    document.getElementById('apply-coupon-btn')
      ?.addEventListener('click', applyCoupon);
    document.getElementById('coupon-input')
      ?.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); applyCoupon(); } });

    // Bind remove buttons present on page load (coupon already applied)
    document.querySelectorAll('.remove-coupon-trigger')
      .forEach(btn => btn.addEventListener('click', removeCoupon));

    function showCouponError(msg, el) {
      const t = el || document.getElementById('coupon-error');
      if (t) { t.textContent = msg; t.style.display = 'block'; }
    }
    function hideCouponError(el) {
      const t = el || document.getElementById('coupon-error');
      if (t) t.style.display = 'none';
    }
  }


  async function refreshCartSummary() {
    try {
      const data = await get(API.cart, { action: 'summary' });
      if (!data) return;

      // Subtotal
      setEl('#summary-subtotal', data.subtotal_fmt);

      // Product discount row (timed / qty)
      const pdRow   = document.getElementById('product-disc-row');
      const pdLabel = document.getElementById('product-disc-label');
      const pdVal   = document.getElementById('summary-product-disc');
      if (pdRow) {
        const hasProductDisc = data.product_discount_total > 0;
        pdRow.style.display = hasProductDisc ? 'flex' : 'none';
        if (pdVal && hasProductDisc) pdVal.textContent = '−' + formatMoney(data.product_discount_total);
        if (pdLabel && hasProductDisc) {
          if (data.active_qty_discount) {
            pdLabel.textContent = 'Qty discount (' + data.active_qty_discount.discount_percent + '%)';
          } else if (data.timed_discount) {
            pdLabel.textContent = 'Sale (' + data.timed_discount.discount_percent + '% off)';
          }
        }
      }

      // Coupon row
      const cRow  = document.getElementById('coupon-disc-row');
      const cVal  = document.getElementById('summary-coupon-disc');
      const cCode = document.getElementById('coupon-code-display');
      if (cRow) {
        const hasCoupon = data.coupon_discount > 0;
        cRow.style.display = hasCoupon ? 'flex' : 'none';
        if (cVal && hasCoupon) cVal.textContent = '−' + formatMoney(data.coupon_discount);
        if (cCode && data.coupon_label) cCode.textContent = data.coupon_label;
      }

      // Shipping
      setEl('#summary-shipping', data.shipping_fmt);
      const shippingRow = document.getElementById('shipping-row');
      if (shippingRow) {
        shippingRow.classList.toggle('summary-row--free', data.shipping === 0);
      }

      // Total
      setEl('#summary-total', data.total_fmt);

      // Savings badge
      const savingsBadge  = document.getElementById('savings-badge');
      const savingsAmount = document.getElementById('savings-amount');
      if (savingsBadge) {
        const hasSavings = data.total_discount > 0;
        savingsBadge.style.display = hasSavings ? 'flex' : 'none';
        if (savingsAmount && hasSavings) {
          savingsAmount.textContent = `You're saving ${formatMoney(data.total_discount)} on this order!`;
        }
      }

      // Free-shipping progress bar
      updateFreeShippingBar(data);

      // Update item row prices
      (data.items || []).forEach(item => {
        const row = document.querySelector(`.cart-item[data-cart-id="${item.id}"]`);
        if (!row) return;
        const priceEl    = row.querySelector('.cart-item__price');
        const origEl     = row.querySelector('.cart-item__original');
        const discountEl = row.querySelector('.cart-item__discount');
        if (priceEl) priceEl.textContent = item.line_total_fmt;
        if (origEl) {
          origEl.textContent    = item.raw_line_fmt;
          origEl.style.display  = item.discount_percent > 0 ? 'block' : 'none';
        }
        if (discountEl) {
          discountEl.style.display = item.discount_percent > 0 ? 'block' : 'none';
          if (item.discount_percent > 0) {
            discountEl.innerHTML = `<i class="fa-solid fa-tag fa-xs"></i> ${Math.round(item.discount_percent)}% ${item.discount_label || 'discount'} applied`;
          }
        }
      });

      updateCartBadge(data.item_count || 0);
    } catch (e) {
      console.warn('Cart refresh failed:', e);
    }
  }

  function formatMoney(n) {
    const sym = window.WZ_CURRENCY || '$';
    return sym + parseFloat(n).toFixed(2);
  }

  function updateFreeShippingBar(data) {
    const bar = document.getElementById('free-shipping-bar');
    if (!bar) return;
    const threshold = parseFloat(window.WZ_FREE_SHIPPING || 500);
    const after     = parseFloat(data.after_discounts || 0);
    if (after >= threshold) {
      bar.innerHTML = '<div style="font-size:12px;color:var(--success);margin-bottom:6px"><i class="fa-solid fa-check"></i> You\'ve unlocked free shipping!</div>';
      return;
    }
    const needed = (threshold - after).toFixed(2);
    const pct    = Math.min(100, (after / threshold) * 100).toFixed(0);
    bar.innerHTML = `
      <div style="font-size:12px;color:var(--stone);margin-bottom:6px">Add <strong>$${needed}</strong> more for free shipping</div>
      <div style="height:4px;background:var(--mist);border-radius:2px;overflow:hidden">
        <div style="height:100%;width:${pct}%;background:var(--gold);transition:width .4s ease;border-radius:2px"></div>
      </div>`;
  }

  function setEl(selector, text) {
    const el = document.querySelector(selector);
    if (el) el.textContent = text;
  }

  // ── Wishlist Toggle ────────────────────────────────────
  function initWishlist() {
    document.querySelectorAll('[data-wishlist]').forEach(btn => {
      btn.addEventListener('click', async e => {
        e.preventDefault();
        const productId = btn.dataset.wishlist;
        try {
          const data = await post(API.wishlist, { product_id: productId });
          if (data.success) {
            btn.classList.toggle('wished', data.action === 'added');
            toast(data.message, 'success');
          } else if (data.message?.includes('log in')) {
            window.location.href = SITE_URL + '/login';
          }
        } catch { toast('Error updating wishlist.', 'error'); }
      });
    });
  }

  // ── WhatsApp Product ───────────────────────────────────
  function initWhatsAppProduct() {
    const waBtn = document.getElementById('whatsapp-product-btn');
    if (!waBtn) return;

    waBtn.addEventListener('click', e => {
      e.preventDefault();
      const productName = waBtn.dataset.product;
      const waNumber    = waBtn.dataset.number;
      const material    = document.querySelector('.material-option.selected .material-option__name')?.textContent || '';
      const msg         = `Hello! I'm interested in your product: *${productName}*${material ? ` (${material})` : ''}. Could you provide more details?`;
      window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`, '_blank');
    });
  }

  // ── Review Form ────────────────────────────────────────
  function initReviewForm() {
    const form = document.getElementById('review-form');
    if (!form) return;

    // Star rating
    let selectedRating = 0;
    const stars = form.querySelectorAll('.rating-star-btn');
    stars.forEach((star, i) => {
      star.addEventListener('mouseenter', () => stars.forEach((s, j) => s.classList.toggle('active', j <= i)));
      star.addEventListener('click', () => { selectedRating = i + 1; });
    });
    form.querySelector('.rating-stars-input')?.addEventListener('mouseleave', () => {
      stars.forEach((s, i) => s.classList.toggle('active', i < selectedRating));
    });

    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (!selectedRating) { toast('Please select a star rating.', 'error'); return; }

      const submitBtn = form.querySelector('[type="submit"]');
      submitBtn.disabled = true; submitBtn.textContent = 'Submitting…';

      const data = await post(API.reviews, {
        product_id: form.dataset.productId,
        rating: selectedRating,
        title:  form.querySelector('[name="title"]')?.value || '',
        body:   form.querySelector('[name="body"]')?.value || '',
      });

      submitBtn.disabled = false; submitBtn.textContent = 'Submit Review';

      if (data.success) {
        toast(data.message, 'success');
        form.reset(); selectedRating = 0;
        stars.forEach(s => s.classList.remove('active'));
      } else toast(data.message || 'Error submitting review.', 'error');
    });
  }

  // ── Product Tabs ───────────────────────────────────────
  function initProductTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    if (!tabBtns.length) return;

    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        tabBtns.forEach(b => b.classList.remove('active'));
        tabPanes.forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const target = document.getElementById(btn.dataset.tab);
        target?.classList.add('active');
      });
    });
  }

  // ── Lazy Images ────────────────────────────────────────
  function initLazyImages() {
    const imgs = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; }
            obs.unobserve(img);
          }
        });
      });
      imgs.forEach(img => obs.observe(img));
    }
  }

  // ── Scroll Reveal ──────────────────────────────────────
  function initScrollReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (!els.length) return;
    const obs = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('revealed'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.1 });
    els.forEach(el => obs.observe(el));
  }

  // ── Filter Form Auto-Submit ─────────────────────────────
  function initFilters() {
    const filterForm = document.getElementById('filter-form');
    if (!filterForm) return;
    filterForm.querySelectorAll('input[type="checkbox"], select').forEach(el => {
      el.addEventListener('change', () => filterForm.submit());
    });
  }

  // ── Init ───────────────────────────────────────────────
  function init() {
    initHeader();
    initMobileMenu();
    initSearch();
    initOfferBanner();
    initHeroSlider();
    initProductGallery();
    initMaterialSelector();
    initQtyControls();
    initAddToCart();
    initCartPage();
    initWishlist();
    initWhatsAppProduct();
    initReviewForm();
    initProductTabs();
    initLazyImages();
    initScrollReveal();
    initFilters();
  }

  document.addEventListener('DOMContentLoaded', init);

  return { toast, addToCart, updateCartBadge };
})();
