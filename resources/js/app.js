import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from '@studio-freight/lenis';

gsap.registerPlugin(ScrollTrigger);

/* ============================================================
   1. LENIS SMOOTH SCROLL (STOREFRONT ONLY)
   ============================================================ */
let lenis = null;
const isAdminPage = typeof document !== 'undefined' && (
  document.body?.classList?.contains('admin-body') ||
  document.querySelector('.admin-body') !== null ||
  window.location.pathname.startsWith('/admin') ||
  window.location.pathname.includes('/admin')
);

if (!isAdminPage) {
  try {
    lenis = new Lenis({
      duration: 1.05,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      orientation: 'vertical',
      gestureOrientation: 'vertical',
      smoothWheel: true,
      syncTouch: false,
      touchMultiplier: 1.2,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
      lenis?.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
  } catch (e) {
    console.warn('Lenis scroll initialized in fallback mode');
  }
}

// Smooth Anchor Link Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', (e) => {
    const href = anchor.getAttribute('href');
    if (!href || href === '#' || href === '#!') return;
    const target = document.querySelector(href);
    if (target) {
      e.preventDefault();
      if (lenis) {
        lenis.scrollTo(target, {
          offset: window.innerWidth < 768 ? -56 : -70,
          duration: 1.1,
        });
      } else {
        target.scrollIntoView({ behavior: 'smooth' });
      }
      closeAllDrawers();
    }
  });
});

/* ============================================================
   2. GOEY TOAST ENGINE WITH ORGANIC SPRING MORPH ANIMATIONS
   ============================================================ */
const toastContainer = document.getElementById('goey-toast-container') || createToastContainer();

function createToastContainer() {
  let c = document.getElementById('goey-toast-container');
  if (!c) {
    c = document.createElement('div');
    c.id = 'goey-toast-container';
    c.className = 'goey-toast-container';
    document.body.appendChild(c);
  }
  return c;
}

export const gooeyToast = {
  show(message, type = 'info', duration = 3200) {
    const container = document.getElementById('goey-toast-container') || createToastContainer();
    const toast = document.createElement('div');
    toast.className = `goey-toast toast-${type}`;

    const iconMap = {
      success: '✓',
      error: '✕',
      warning: '⚠',
      info: '✦'
    };

    const icon = iconMap[type] || '✦';

    toast.innerHTML = `
      <span class="goey-toast-icon">${icon}</span>
      <span class="goey-toast-msg">${message}</span>
      <div class="goey-toast-progress" style="animation-duration: ${duration}ms;"></div>
    `;

    container.appendChild(toast);

    let dismissTimer = setTimeout(() => {
      dismissToast(toast);
    }, duration);

    toast.addEventListener('mouseenter', () => {
      clearTimeout(dismissTimer);
      const progress = toast.querySelector('.goey-toast-progress');
      if (progress) progress.style.animationPlayState = 'paused';
    });

    toast.addEventListener('mouseleave', () => {
      dismissTimer = setTimeout(() => {
        dismissToast(toast);
      }, 1500);
    });

    toast.addEventListener('click', () => {
      dismissToast(toast);
    });

    return toast;
  },

  success(msg, options = {}) {
    return this.show(msg, 'success', options.duration || 3200);
  },

  error(msg, options = {}) {
    return this.show(msg, 'error', options.duration || 4000);
  },

  warning(msg, options = {}) {
    return this.show(msg, 'warning', options.duration || 3500);
  },

  info(msg, options = {}) {
    return this.show(msg, 'info', options.duration || 3200);
  },

  dismiss(toastEl) {
    if (toastEl) dismissToast(toastEl);
    else {
      document.querySelectorAll('.goey-toast').forEach(t => dismissToast(t));
    }
  }
};

function dismissToast(toast) {
  toast.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
  toast.style.opacity = '0';
  toast.style.transform = 'translateY(12px) scale(0.9)';
  setTimeout(() => {
    toast.remove();
  }, 300);
}

window.gooeyToast = gooeyToast;
window.goeyToast = gooeyToast;

/* ============================================================
   3. THEME CONTROLLER (LIGHT / OBSIDIAN ATELIER DARK)
   ============================================================ */
const root = document.documentElement;
let isDark = (localStorage.getItem('ebadah_theme') || localStorage.getItem('maison_theme')) === 'dark' ||
  (!localStorage.getItem('ebadah_theme') && !localStorage.getItem('maison_theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);

export function applyTheme(dark) {
  root.setAttribute('data-theme', dark ? 'dark' : 'light');
  localStorage.setItem('ebadah_theme', dark ? 'dark' : 'light');
  localStorage.setItem('maison_theme', dark ? 'dark' : 'light');
  isDark = dark;
}
applyTheme(isDark);

export function toggleTheme() {
  applyTheme(!isDark);
  gooeyToast.info(isDark ? 'Dark Mode enabled' : 'Light Mode enabled');
}

window.toggleTheme = toggleTheme;

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('#theme-toggle, .theme-toggle-btn').forEach(btn => {
    btn.addEventListener('click', toggleTheme);
  });
});

/* ============================================================
   4. CLIENT-SIDE SHOPPING BAG & WISHLIST STORE (CUSTOMERS ONLY)
   ============================================================ */
function isCustomer() {
  const auth = window.EBADAH_AUTH || window.MAISON_AUTH;
  return Boolean(auth && auth.isAuthenticated && !auth.isAdmin);
}

function requireAuthPrompt(actionName) {
  const auth = window.EBADAH_AUTH || window.MAISON_AUTH;
  const isAr = (auth && auth.locale === 'ar') || document.documentElement.lang === 'ar';
  const loginUrl = (auth && auth.loginUrl) || '/login';
  const message = isAr
    ? `يرجى تسجيل الدخول للوصول إلى ${actionName === 'wishlist' ? 'قائمة المفضلة' : 'حقيبة التسوق'}.`
    : `Please sign in to access your ${actionName === 'wishlist' ? 'wishlist' : 'shopping bag'}.`;

  gooeyToast.warning(message);
  setTimeout(() => {
    window.location.href = loginUrl;
  }, 1200);
}

let cart = [];
let wishlist = [];

if (isCustomer()) {
  try {
    cart = JSON.parse(localStorage.getItem('ebadah_cart') || localStorage.getItem('maison_cart')) || [];
    wishlist = JSON.parse(localStorage.getItem('ebadah_wishlist') || localStorage.getItem('maison_wishlist')) || [];
  } catch (e) {
    cart = [];
    wishlist = [];
  }
}

function saveCart() {
  if (!isCustomer()) return;
  localStorage.setItem('ebadah_cart', JSON.stringify(cart));
  localStorage.setItem('maison_cart', JSON.stringify(cart));
  renderCart();
  updateCheckoutSummary();
}

function saveWishlist() {
  if (!isCustomer()) return;
  localStorage.setItem('ebadah_wishlist', JSON.stringify(wishlist));
  localStorage.setItem('maison_wishlist', JSON.stringify(wishlist));
  renderWishlist();
}

export function addToCart(product, quantity = 1) {
  if (!isCustomer()) {
    requireAuthPrompt('cart');
    return;
  }
  const existing = cart.find(item => item.id === product.id);
  if (existing) {
    existing.quantity += quantity;
  } else {
    cart.push({
      id: product.id,
      name: product.name || product.name_en,
      price: Number(product.price || product.effective_price),
      image: product.image || product.image_url,
      sku: product.sku || '',
      quantity: quantity
    });
  }
  saveCart();
  gooeyToast.success(`Added ${product.name || product.name_en} to shopping bag.`);
  openCartDrawer();
}

export function removeFromCart(productId) {
  if (!isCustomer()) return;
  cart = cart.filter(item => item.id !== productId);
  saveCart();
}

export function updateCartQty(productId, delta) {
  if (!isCustomer()) return;
  const item = cart.find(i => i.id === productId);
  if (item) {
    item.quantity += delta;
    if (item.quantity <= 0) {
      removeFromCart(productId);
    } else {
      saveCart();
    }
  }
}

export function toggleWishlist(product) {
  if (!isCustomer()) {
    requireAuthPrompt('wishlist');
    return;
  }
  const index = wishlist.findIndex(item => item.id === product.id);
  if (index > -1) {
    wishlist.splice(index, 1);
    gooeyToast.info(`Removed ${product.name || product.name_en} from saved wishlist.`);
  } else {
    wishlist.push({
      id: product.id,
      name: product.name || product.name_en,
      price: Number(product.price || product.effective_price),
      image: product.image || product.image_url,
      sku: product.sku || ''
    });
    gooeyToast.success(`Saved ${product.name || product.name_en} to wishlist.`);
  }
  saveWishlist();
}

export function moveWishlistToBag() {
  if (!isCustomer()) {
    requireAuthPrompt('cart');
    return;
  }
  if (wishlist.length === 0) return;
  wishlist.forEach(item => {
    const existing = cart.find(c => c.id === item.id);
    if (existing) existing.quantity += 1;
    else cart.push({ ...item, quantity: 1 });
  });
  wishlist = [];
  saveWishlist();
  saveCart();
  gooeyToast.success('Moved all wishlist items to your shopping bag.');
  closeWishlistDrawer();
  openCartDrawer();
}

// Render Cart Drawer HTML
function renderCart() {
  if (!isCustomer()) {
    document.querySelectorAll('#nav-cart-count, #menu-cart-count').forEach(badge => {
      badge.style.display = 'none';
    });
    return;
  }

  const cartList = document.getElementById('cart-items-list');
  const subtotalEl = document.getElementById('cart-subtotal');
  const cartBadges = document.querySelectorAll('#nav-cart-count, #menu-cart-count');
  const shippingFill = document.getElementById('cart-shipping-fill');
  const shippingNotice = document.getElementById('cart-threshold-notice');
  const menuCartSubtotal = document.getElementById('menu-cart-subtotal');

  const totalCount = cart.reduce((acc, item) => acc + item.quantity, 0);
  const subtotal = cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);

  // Update Badges
  cartBadges.forEach(badge => {
    badge.textContent = totalCount;
    badge.style.display = totalCount > 0 ? 'inline-flex' : 'none';
  });

  if (subtotalEl) subtotalEl.textContent = `EGP ${subtotal.toLocaleString('en-US')}`;
  if (menuCartSubtotal) menuCartSubtotal.textContent = `EGP ${subtotal.toLocaleString('en-US')}`;

  // Shipping Progress Bar (Free above 1000 EGP)
  if (shippingFill && shippingNotice) {
    const progress = Math.min(100, (subtotal / 1000) * 100);
    shippingFill.style.width = `${progress}%`;
    if (subtotal >= 1000) {
      shippingNotice.textContent = '🎉 Complimentary express shipping in Egypt unlocked!';
    } else {
      const remaining = 1000 - subtotal;
      shippingNotice.textContent = `Add EGP ${remaining.toLocaleString('en-US')} for complimentary shipping`;
    }
  }

  if (!cartList) return;

  if (cart.length === 0) {
    cartList.innerHTML = `
      <div style="text-align: center; padding: 3rem 1rem; color: var(--ink-3);">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🛍</div>
        <div style="font-weight: 600; color: var(--ink); margin-bottom: 0.25rem;">Your shopping bag is empty</div>
        <div style="font-size: 0.8125rem;">Discover our heirloom cookware and add culinary essentials.</div>
      </div>
    `;
    return;
  }

  cartList.innerHTML = cart.map(item => `
    <div class="cart-item-row" style="display: flex; gap: 0.75rem; padding: 0.875rem 0; border-bottom: 1px solid var(--border-subtle); align-items: center;">
      <img src="${item.image}" alt="${item.name}" style="width: 52px; height: 52px; object-fit: cover; border-radius: 0.5rem; background: var(--bg-alt);">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div class="tabular" style="font-size: 0.8125rem; color: var(--gold); font-weight: 600;">EGP ${item.price.toLocaleString('en-US')}</div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.35rem;">
          <button class="cart-qty-btn" onclick="window.updateCartQty(${item.id}, -1)" style="width: 22px; height: 22px; border-radius: 4px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">−</button>
          <span class="tabular" style="font-size: 0.8125rem; font-weight: 600;">${item.quantity}</span>
          <button class="cart-qty-btn" onclick="window.updateCartQty(${item.id}, 1)" style="width: 22px; height: 22px; border-radius: 4px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">+</button>
        </div>
      </div>
      <button onclick="window.removeFromCart(${item.id})" class="btn-icon" aria-label="Remove item" style="width: 28px; height: 28px; color: var(--ink-3);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  `).join('');
}

// Render Wishlist Drawer HTML
function renderWishlist() {
  if (!isCustomer()) {
    document.querySelectorAll('#nav-wishlist-count, #menu-wishlist-count').forEach(badge => {
      badge.style.display = 'none';
    });
    return;
  }

  const wishlistList = document.getElementById('wishlist-items-list');
  const wishlistBadges = document.querySelectorAll('#nav-wishlist-count, #menu-wishlist-count');

  wishlistBadges.forEach(badge => {
    badge.textContent = wishlist.length;
    badge.style.display = wishlist.length > 0 ? 'inline-flex' : 'none';
  });

  if (!wishlistList) return;

  if (wishlist.length === 0) {
    wishlistList.innerHTML = `
      <div style="text-align: center; padding: 3rem 1rem; color: var(--ink-3);">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">♡</div>
        <div style="font-weight: 600; color: var(--ink); margin-bottom: 0.25rem;">Your wishlist is empty</div>
        <div style="font-size: 0.8125rem;">Save your favorite culinary pieces to purchase later.</div>
      </div>
    `;
    return;
  }

  wishlistList.innerHTML = wishlist.map(item => `
    <div class="wishlist-item-row" style="display: flex; gap: 0.75rem; padding: 0.875rem 0; border-bottom: 1px solid var(--border-subtle); align-items: center;">
      <img src="${item.image}" alt="${item.name}" style="width: 52px; height: 52px; object-fit: cover; border-radius: 0.5rem; background: var(--bg-alt);">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div class="tabular" style="font-size: 0.8125rem; color: var(--gold); font-weight: 600;">EGP ${item.price.toLocaleString('en-US')}</div>
      </div>
      <button onclick="window.addToCart({id: ${item.id}, name: '${item.name.replace(/'/g, "\\'")}', price: ${item.price}, image: '${item.image}'})" class="btn btn-primary btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.6rem;">
        Add +
      </button>
      <button onclick="window.toggleWishlist({id: ${item.id}, name: '${item.name.replace(/'/g, "\\'")}'})" class="btn-icon" aria-label="Remove" style="width: 28px; height: 28px; color: var(--ink-3);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  `).join('');
}

// Update Checkout Summary & Form Hidden Inputs
function updateCheckoutSummary() {
  const checkoutList = document.getElementById('checkout-items-list');
  const checkoutHidden = document.getElementById('checkout-hidden-inputs');
  const subtotalEl = document.getElementById('checkout-subtotal');
  const shippingEl = document.getElementById('checkout-shipping');
  const totalEl = document.getElementById('checkout-total');

  if (!checkoutList || !checkoutHidden) return;

  const subtotal = cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);
  const shippingFee = subtotal >= 1000 || subtotal === 0 ? 0 : 75;
  const total = subtotal + shippingFee;

  if (subtotalEl) subtotalEl.textContent = `EGP ${subtotal.toLocaleString('en-US')}`;
  if (shippingEl) shippingEl.textContent = shippingFee === 0 ? 'FREE' : `EGP ${shippingFee.toLocaleString('en-US')}`;
  if (totalEl) totalEl.textContent = `EGP ${total.toLocaleString('en-US')}`;

  if (cart.length === 0) {
    checkoutList.innerHTML = '<p style="color: var(--ink-3); text-align: center; padding: 1.5rem 0;">Your shopping bag is empty.</p>';
    checkoutHidden.innerHTML = '';
    return;
  }

  checkoutList.innerHTML = cart.map(item => `
    <div class="checkout-item-row">
      <img src="${item.image}" alt="${item.name}" class="checkout-item-img">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">Qty: ${item.quantity} × EGP ${item.price.toLocaleString('en-US')}</div>
      </div>
      <div class="tabular" style="font-weight: 600; font-size: 0.875rem;">
        EGP ${(item.price * item.quantity).toLocaleString('en-US')}
      </div>
    </div>
  `).join('');

  checkoutHidden.innerHTML = cart.map((item, idx) => `
    <input type="hidden" name="items[${idx}][id]" value="${item.id}">
    <input type="hidden" name="items[${idx}][quantity]" value="${item.quantity}">
  `).join('');
}

// Global scope attachments for inline onclick triggers
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.updateCartQty = updateCartQty;
window.toggleWishlist = toggleWishlist;
window.moveWishlistToBag = moveWishlistToBag;

/* ============================================================
   5. DRAWER TOGGLE CONTROLLERS
   ============================================================ */
const cartBackdrop = document.getElementById('cart-drawer-backdrop');
const wishlistBackdrop = document.getElementById('wishlist-drawer-backdrop');
const burgerBackdrop = document.getElementById('mobile-nav-backdrop');
const searchBackdrop = document.getElementById('search-modal-backdrop');
const quickViewBackdrop = document.getElementById('quick-view-backdrop');
const mobileFilterBackdrop = document.getElementById('mobile-filter-backdrop');

export function openCartDrawer() {
  if (!isCustomer()) {
    requireAuthPrompt('cart');
    return;
  }
  closeAllDrawers();
  cartBackdrop?.classList.add('open');
  document.body.style.overflow = 'hidden';
  try { lenis?.stop(); } catch (e) {}
}

export function closeCartDrawer() {
  cartBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
}

export function openWishlistDrawer() {
  if (!isCustomer()) {
    requireAuthPrompt('wishlist');
    return;
  }
  closeAllDrawers();
  wishlistBackdrop?.classList.add('open');
  document.body.style.overflow = 'hidden';
  try { lenis?.stop(); } catch (e) {}
}

export function closeWishlistDrawer() {
  wishlistBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
}

export function openBurgerDrawer() {
  closeAllDrawers();
  burgerBackdrop?.classList.add('open');
  document.body.style.overflow = 'hidden';
  try { lenis?.stop(); } catch (e) {}
}

export function closeBurgerDrawer() {
  burgerBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
}

export function closeAllDrawers() {
  cartBackdrop?.classList.remove('open');
  wishlistBackdrop?.classList.remove('open');
  burgerBackdrop?.classList.remove('open');
  searchBackdrop?.classList.remove('open');
  quickViewBackdrop?.classList.remove('open');
  mobileFilterBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
}

// Event Listeners for Drawers
document.querySelectorAll('.cart-open-btn').forEach(b => b.addEventListener('click', openCartDrawer));
document.getElementById('cart-close-btn')?.addEventListener('click', closeCartDrawer);
cartBackdrop?.addEventListener('click', (e) => { if (e.target === cartBackdrop) closeCartDrawer(); });

document.querySelectorAll('.wishlist-open-btn').forEach(b => b.addEventListener('click', openWishlistDrawer));
document.getElementById('wishlist-close-btn')?.addEventListener('click', closeWishlistDrawer);
wishlistBackdrop?.addEventListener('click', (e) => { if (e.target === wishlistBackdrop) closeWishlistDrawer(); });
document.getElementById('wishlist-add-all-btn')?.addEventListener('click', moveWishlistToBag);

document.getElementById('menu-toggle')?.addEventListener('click', openBurgerDrawer);
document.getElementById('menu-close-btn')?.addEventListener('click', closeBurgerDrawer);
burgerBackdrop?.addEventListener('click', (e) => { if (e.target === burgerBackdrop) closeBurgerDrawer(); });

// Quick View Modal
document.getElementById('quick-view-close')?.addEventListener('click', () => {
  quickViewBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
});
quickViewBackdrop?.addEventListener('click', (e) => {
  if (e.target === quickViewBackdrop) {
    quickViewBackdrop.classList.remove('open');
    document.body.style.overflow = '';
    try { lenis?.start(); } catch (e) {}
  }
});

// Mobile Filter Drawer
document.getElementById('mobile-filter-open-btn')?.addEventListener('click', () => {
  const desktopSidebar = document.getElementById('sidebar-filter-form');
  const mobileBody = document.getElementById('mobile-filter-body');
  if (desktopSidebar && mobileBody) {
    mobileBody.innerHTML = desktopSidebar.innerHTML;
  }
  mobileFilterBackdrop?.classList.add('open');
  document.body.style.overflow = 'hidden';
  try { lenis?.stop(); } catch (e) {}
});
document.getElementById('mobile-filter-close-btn')?.addEventListener('click', () => {
  mobileFilterBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
  try { lenis?.start(); } catch (e) {}
});

/* ============================================================
   6. DYNAMIC QUICK VIEW API FETCH
   ============================================================ */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.card-quick-view-btn');
  if (!btn) return;

  const productId = btn.dataset.id;
  if (!productId) return;

  try {
    const res = await fetch(`/api/products/quick-view/${productId}`);
    if (!res.ok) throw new Error('Product not found');
    const p = await res.json();

    document.getElementById('qv-img-main').src = p.image;
    document.getElementById('qv-category').textContent = p.category_name;
    document.getElementById('qv-title').textContent = p.name;
    document.getElementById('qv-brand').textContent = p.brand;
    document.getElementById('qv-material').textContent = p.material;
    document.getElementById('qv-stars').textContent = '★'.repeat(Math.round(p.rating)) + '☆'.repeat(5 - Math.round(p.rating));
    document.getElementById('qv-rating-text').textContent = `★ ${p.rating} (${p.review_count} reviews)`;
    document.getElementById('qv-price-curr').textContent = `EGP ${p.effective_price.toLocaleString('en-US')}`;
    
    const oldPriceEl = document.getElementById('qv-price-old');
    const discountEl = document.getElementById('qv-discount-pill');
    if (p.is_on_sale) {
      oldPriceEl.textContent = `EGP ${p.price.toLocaleString('en-US')}`;
      oldPriceEl.style.display = 'inline';
      discountEl.textContent = `Save ${p.discount_percentage}%`;
      discountEl.style.display = 'inline';
    } else {
      oldPriceEl.style.display = 'none';
      discountEl.style.display = 'none';
    }

    document.getElementById('qv-desc').textContent = p.description;

    const addBtn = document.getElementById('qv-add-cart-btn');
    addBtn.onclick = () => {
      const qty = parseInt(document.getElementById('qv-qty-val').textContent) || 1;
      addToCart(p, qty);
      quickViewBackdrop?.classList.remove('open');
    };

    const wishBtn = document.getElementById('qv-wishlist-btn');
    wishBtn.onclick = () => {
      toggleWishlist(p);
    };

    quickViewBackdrop?.classList.add('open');
    document.body.style.overflow = 'hidden';

  } catch (err) {
    gooeyToast.error('Unable to load product quick view.');
  }
});

// Card Add To Bag Quick Action Click Delegator
document.addEventListener('click', async (e) => {
  const addBtn = e.target.closest('.add-cart-btn');
  if (!addBtn) return;
  const productId = addBtn.dataset.id;
  if (!productId) return;

  try {
    const res = await fetch(`/api/products/quick-view/${productId}`);
    if (res.ok) {
      const p = await res.json();
      addToCart(p, 1);
    }
  } catch (err) {
    console.error(err);
  }
});

// Card Wishlist Toggle Delegator
document.addEventListener('click', async (e) => {
  const wishBtn = e.target.closest('.card-wishlist-toggle');
  if (!wishBtn) return;
  const productId = wishBtn.dataset.id;
  if (!productId) return;

  try {
    const res = await fetch(`/api/products/quick-view/${productId}`);
    if (res.ok) {
      const p = await res.json();
      toggleWishlist(p);
    }
  } catch (err) {
    console.error(err);
  }
});

// Quantity Counter Buttons (Quick View & Product Detail)
document.getElementById('qv-qty-inc')?.addEventListener('click', () => {
  const el = document.getElementById('qv-qty-val');
  if (el) el.textContent = parseInt(el.textContent) + 1;
});
document.getElementById('qv-qty-dec')?.addEventListener('click', () => {
  const el = document.getElementById('qv-qty-val');
  if (el && parseInt(el.textContent) > 1) el.textContent = parseInt(el.textContent) - 1;
});
document.getElementById('page-qty-inc')?.addEventListener('click', () => {
  const el = document.getElementById('page-qty-val');
  if (el) el.textContent = parseInt(el.textContent) + 1;
});
document.getElementById('page-qty-dec')?.addEventListener('click', () => {
  const el = document.getElementById('page-qty-val');
  if (el && parseInt(el.textContent) > 1) el.textContent = parseInt(el.textContent) - 1;
});

/* ============================================================
   7. LIVE SEARCH MODAL ENGINE
   ============================================================ */
const searchInput = document.getElementById('search-input');
const searchResultsBox = document.getElementById('search-results-box');

// Grid Density Switcher (Catalog & Search Results Pages)
document.querySelectorAll('.density-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.density-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const cols = btn.dataset.grid;
    const grid = document.getElementById('products-grid');
    if (grid) {
      grid.classList.remove('grid-cols-2', 'grid-cols-3');
      grid.classList.add(`grid-cols-${cols}`);
    }
  });
});

document.querySelectorAll('.search-open-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    closeAllDrawers();
    searchBackdrop?.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => searchInput?.focus(), 100);
  });
});

document.getElementById('search-close-btn')?.addEventListener('click', () => {
  searchBackdrop?.classList.remove('open');
  document.body.style.overflow = '';
});
searchBackdrop?.addEventListener('click', (e) => {
  if (e.target === searchBackdrop) {
    searchBackdrop.classList.remove('open');
    document.body.style.overflow = '';
  }
});

// Search Keyboard shortcut `/` to open search
document.addEventListener('keydown', (e) => {
  if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
    e.preventDefault();
    searchBackdrop?.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => searchInput?.focus(), 100);
  }
  if (e.key === 'Escape') {
    closeAllDrawers();
  }
});

let searchDebounce = null;
searchInput?.addEventListener('input', (e) => {
  clearTimeout(searchDebounce);
  const q = e.target.value.trim();
  const searchBaseUrl = window.MAISON_AUTH?.searchUrl || (window.MAISON_AUTH?.locale === 'ar' ? '/ar/search' : '/search');
  const isAr = (window.MAISON_AUTH?.locale === 'ar');

  if (q.length < 2) {
    if (searchResultsBox) searchResultsBox.innerHTML = '';
    return;
  }

  searchDebounce = setTimeout(async () => {
    try {
      const res = await fetch(`/api/products/search?q=${encodeURIComponent(q)}`);
      const data = await res.json();
      if (!searchResultsBox) return;

      if (data.results.length === 0) {
        searchResultsBox.innerHTML = `
          <div class="search-modal-empty" style="text-align: center; padding: 2.25rem 1rem; color: var(--ink-2);">
            <p style="font-weight: 600; font-size: 0.9375rem; margin-bottom: 0.5rem; color: var(--ink);">
              ${isAr ? 'لم نتمكن من إيجاد نتائج فورية لـ' : 'No quick results found for'} "${q}"
            </p>
            <p style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 1rem;">
              ${isAr ? 'جرّب البحث في الكتالوج بالكامل أو بمصطلحات أكثر شمولاً' : 'Try searching our full kitchenware catalog with broader keywords'}
            </p>
            <a href="${searchBaseUrl}?q=${encodeURIComponent(q)}" class="btn btn-primary btn-sm" style="display: inline-flex;">
              ${isAr ? 'عرض نتائج البحث بالكامل' : 'View full search results'} ${isAr ? '&larr;' : '&rarr;'}
            </a>
          </div>
        `;
        return;
      }

      const resultsHtml = data.results.map(r => `
        <a href="${r.url}" class="search-result-card" style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; border-radius: 0.5rem; text-decoration: none; color: inherit; transition: background 0.2s;">
          <img src="${r.image}" alt="${r.name}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 0.35rem; border: 1px solid var(--border-subtle);">
          <div style="flex: 1; min-width: 0;">
            <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${r.name}</div>
            <div style="font-size: 0.75rem; color: var(--ink-3);">${r.category}</div>
          </div>
          <div class="tabular" style="font-weight: 700; color: var(--gold); font-size: 0.875rem; white-space: nowrap;">
            EGP ${Number(r.price).toLocaleString('en-US')}
          </div>
        </a>
      `).join('');

      const footerHtml = `
        <div class="search-modal-footer-action" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border); text-align: center;">
          <a href="${searchBaseUrl}?q=${encodeURIComponent(q)}" class="search-see-all-link" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; padding: 0.625rem 1rem; border-radius: 0.5rem; background: var(--surface-2); color: var(--ink); font-weight: 600; font-size: 0.875rem; text-decoration: none; transition: all 0.2s;">
            <span>${isAr ? 'عرض كافة النتائج لـ' : 'View all results for'} "${q}"</span>
            <span style="color: var(--gold); font-weight: 700;">${isAr ? '←' : '→'}</span>
          </a>
        </div>
      `;

      searchResultsBox.innerHTML = resultsHtml + footerHtml;
    } catch (err) {
      console.error(err);
    }
  }, 250);
});

/* ============================================================
   8. ATELIER INTERACTIVE PRODUCT SWITCHER (HOMEPAGE)
   ============================================================ */
document.querySelectorAll('.viewer-tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.viewer-tab-btn').forEach(b => {
      b.classList.remove('active');
      b.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');

    const index = parseInt(btn.dataset.index) || 0;
    const products = window.ATELIER_PRODUCTS || [];
    const p = products[index];
    if (!p) return;

    const imgEl = document.getElementById('viewer-active-img');
    const titleEl = document.getElementById('viewer-info-title');
    const descEl = document.getElementById('viewer-info-desc');
    const catEl = document.getElementById('viewer-info-cat');
    const priceEl = document.getElementById('viewer-price-val');
    const skuEl = document.getElementById('viewer-sku-val');
    const addBtn = document.getElementById('viewer-add-cart-btn');

    if (imgEl) imgEl.src = p.image_url || p.image;
    if (titleEl) titleEl.textContent = p.name || p.name_en;
    if (descEl) descEl.textContent = p.description || p.description_en;
    if (catEl) catEl.textContent = p.category?.name || 'Cookware';
    if (priceEl) priceEl.textContent = `EGP ${Number(p.effective_price || p.price).toLocaleString('en-US')}`;
    if (skuEl) skuEl.textContent = p.sku;
    if (addBtn) {
      addBtn.dataset.id = p.id;
      addBtn.onclick = () => addToCart(p, 1);
    }
  });
});

/* ============================================================
   9. SCROLL REVEAL OBSERVER WITH GSAP SCROLLTRIGGER
   ============================================================ */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-revealed');
      revealObserver.unobserve(entry.target);
    }
  });
}, {
  threshold: 0.12,
  rootMargin: '0px 0px -40px 0px'
});

document.querySelectorAll('.reveal-up, .reveal-fade, .reveal-scale, .reveal-left, .reveal-right, .stagger-group').forEach(el => {
  revealObserver.observe(el);
});

// Initial Cart & Wishlist hydration on page load
document.addEventListener('DOMContentLoaded', () => {
  renderCart();
  renderWishlist();
  updateCheckoutSummary();
  updateNavbarOnScroll();
});

/* ============================================================
   10. NAVBAR SCROLL BACKGROUND CONTROLLER
   ============================================================ */
const navbar = document.getElementById('navbar');

function updateNavbarOnScroll() {
  if (!navbar) return;
  const scrollY = window.scrollY || window.pageYOffset || (lenis ? lenis.scroll : 0);
  if (scrollY > 15) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
}

window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
if (lenis) {
  lenis.on('scroll', updateNavbarOnScroll);
}
updateNavbarOnScroll();
