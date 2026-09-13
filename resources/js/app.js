import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import Lenis from "@studio-freight/lenis";
import {
    initFcm,
    requestNotificationPermission,
    refreshNotificationBell,
    markAllNotificationsRead,
    sendTestNotification,
} from "./fcm";

gsap.registerPlugin(ScrollTrigger);

/* ============================================================
   1. LENIS SMOOTH SCROLL (STOREFRONT ONLY)
   ============================================================ */
let lenis = null;
const isAdminPage =
    typeof document !== "undefined" &&
    (document.body?.classList?.contains("admin-body") ||
        document.querySelector(".admin-body") !== null ||
        window.location.pathname.startsWith("/admin") ||
        window.location.pathname.includes("/admin"));

if (!isAdminPage) {
    try {
        lenis = new Lenis({
            duration: 1.05,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: "vertical",
            gestureOrientation: "vertical",
            smoothWheel: true,
            syncTouch: false,
            touchMultiplier: 1.2,
        });

        lenis.on("scroll", ScrollTrigger.update);
        gsap.ticker.add((time) => {
            lenis?.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
    } catch (e) {
        console.warn("Lenis scroll initialized in fallback mode");
    }
}

// Smooth Anchor Link Scrolling
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", (e) => {
        const href = anchor.getAttribute("href");
        if (!href || href === "#" || href === "#!") return;
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            if (lenis) {
                lenis.scrollTo(target, {
                    offset: window.innerWidth < 768 ? -56 : -70,
                    duration: 1.1,
                });
            } else {
                target.scrollIntoView({ behavior: "smooth" });
            }
            closeAllDrawers();
        }
    });
});

/* ============================================================
   2. GOEY TOAST ENGINE WITH ORGANIC SPRING MORPH ANIMATIONS
   ============================================================ */
const toastContainer =
    document.getElementById("goey-toast-container") || createToastContainer();

function createToastContainer() {
    let c = document.getElementById("goey-toast-container");
    if (!c) {
        c = document.createElement("div");
        c.id = "goey-toast-container";
        c.className = "goey-toast-container";
        document.body.appendChild(c);
    }
    return c;
}

export const gooeyToast = {
    show(message, type = "info", duration = 3200) {
        const container =
            document.getElementById("goey-toast-container") ||
            createToastContainer();
        const toast = document.createElement("div");
        toast.className = `goey-toast toast-${type}`;

        const iconMap = {
            success: "✓",
            error: "✕",
            warning: "⚠",
            info: "✦",
        };

        const icon = iconMap[type] || "✦";

        toast.innerHTML = `
      <span class="goey-toast-icon">${icon}</span>
      <span class="goey-toast-msg">${message}</span>
      <div class="goey-toast-progress" style="animation-duration: ${duration}ms;"></div>
    `;

        container.appendChild(toast);

        let dismissTimer = setTimeout(() => {
            dismissToast(toast);
        }, duration);

        toast.addEventListener("mouseenter", () => {
            clearTimeout(dismissTimer);
            const progress = toast.querySelector(".goey-toast-progress");
            if (progress) progress.style.animationPlayState = "paused";
        });

        toast.addEventListener("mouseleave", () => {
            dismissTimer = setTimeout(() => {
                dismissToast(toast);
            }, 1500);
        });

        toast.addEventListener("click", () => {
            dismissToast(toast);
        });

        return toast;
    },

    success(msg, options = {}) {
        return this.show(msg, "success", options.duration || 3200);
    },

    error(msg, options = {}) {
        return this.show(msg, "error", options.duration || 4000);
    },

    warning(msg, options = {}) {
        return this.show(msg, "warning", options.duration || 3500);
    },

    info(msg, options = {}) {
        return this.show(msg, "info", options.duration || 3200);
    },

    dismiss(toastEl) {
        if (toastEl) dismissToast(toastEl);
        else {
            document
                .querySelectorAll(".goey-toast")
                .forEach((t) => dismissToast(t));
        }
    },
};

function dismissToast(toast) {
    toast.style.transition = "all 0.3s cubic-bezier(0.4, 0, 0.2, 1)";
    toast.style.opacity = "0";
    toast.style.transform = "translateY(12px) scale(0.9)";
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
let isDark =
    (localStorage.getItem("ebadah_theme") ||
        localStorage.getItem("maison_theme")) === "dark" ||
    (!localStorage.getItem("ebadah_theme") &&
        !localStorage.getItem("maison_theme") &&
        window.matchMedia("(prefers-color-scheme: dark)").matches);

export function applyTheme(dark) {
    root.setAttribute("data-theme", dark ? "dark" : "light");
    localStorage.setItem("ebadah_theme", dark ? "dark" : "light");
    localStorage.setItem("maison_theme", dark ? "dark" : "light");
    isDark = dark;
}
applyTheme(isDark);

export function toggleTheme() {
    applyTheme(!isDark);
    gooeyToast.info(isDark ? "Dark Mode enabled" : "Light Mode enabled");
}

window.toggleTheme = toggleTheme;

document.addEventListener("DOMContentLoaded", () => {
    document
        .querySelectorAll("#theme-toggle, .theme-toggle-btn")
        .forEach((btn) => {
            btn.addEventListener("click", toggleTheme);
        });
});

/* ============================================================
   4. CLIENT-SIDE SHOPPING BAG & WISHLIST STORE (CUSTOMERS ONLY)
   ============================================================ */
function isCustomer() {
    const auth = window.EBADAH_AUTH || window.MAISON_AUTH;
    return Boolean(auth && auth.isAuthenticated && !auth.isAdmin);
}

function getCsrfToken() {
    return (
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || ""
    );
}

function requireAuthPrompt(actionName) {
    const auth = window.EBADAH_AUTH || window.MAISON_AUTH;
    const isAr =
        (auth && auth.locale === "ar") ||
        document.documentElement.lang === "ar";
    const loginUrl = (auth && auth.loginUrl) || "/login";
    const message = isAr
        ? `يرجى تسجيل الدخول للوصول إلى ${actionName === "wishlist" ? "قائمة المفضلة" : "حقيبة التسوق"}.`
        : `Please sign in to access your ${actionName === "wishlist" ? "wishlist" : "shopping bag"}.`;

    gooeyToast.warning(message);
    setTimeout(() => {
        window.location.href = loginUrl;
    }, 1200);
}

function sanitizePrice(val) {
    if (typeof val === "number" && !isNaN(val) && val > 0) return val;
    if (!val) return 0;
    const cleanStr = String(val).replace(/[^0-9.]/g, "");
    const parsed = parseFloat(cleanStr);
    return !isNaN(parsed) && parsed > 0 ? parsed : 0;
}

function sanitizeItem(item) {
    if (!item || typeof item !== "object") return null;
    const id = parseInt(item.id);
    const price = sanitizePrice(item.price || item.effective_price);
    const quantity = Math.max(1, parseInt(item.quantity) || 1);
    const name = String(item.name || item.name_en || item.name_ar || "").trim();
    const image =
        item.image ||
        item.image_url ||
        "https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=120&q=80";
    const sku = String(item.sku || "").trim();

    if (
        !id ||
        isNaN(id) ||
        id <= 0 ||
        !price ||
        isNaN(price) ||
        price <= 0 ||
        !name
    ) {
        return null;
    }

    return { id, name, price, image, sku, quantity };
}

let cart = [];
let wishlist = [];

// Initialize & strictly sanitize stored cart
try {
    const rawCart =
        JSON.parse(
            localStorage.getItem("ebadah_cart") ||
                localStorage.getItem("maison_cart"),
        ) || [];
    cart = Array.isArray(rawCart)
        ? rawCart.map(sanitizeItem).filter(Boolean)
        : [];

    const rawWishlist =
        JSON.parse(
            localStorage.getItem("ebadah_wishlist") ||
                localStorage.getItem("maison_wishlist"),
        ) || [];
    wishlist = Array.isArray(rawWishlist)
        ? rawWishlist.map(sanitizeItem).filter(Boolean)
        : [];
} catch (e) {
    cart = [];
    wishlist = [];
}

// If user is guest / not a customer, clear stored cart to enforce session-bound state
if (!isCustomer()) {
    cart = [];
    try {
        localStorage.removeItem("ebadah_cart");
        localStorage.removeItem("maison_cart");
    } catch (e) {}
}

function saveCartLocally() {
    cart = cart.map(sanitizeItem).filter(Boolean);
    if (isCustomer()) {
        localStorage.setItem("ebadah_cart", JSON.stringify(cart));
        localStorage.setItem("maison_cart", JSON.stringify(cart));
    }
    renderCart();
    updateCheckoutSummary();
}

async function syncCartWithServer() {
    if (!isCustomer()) return;
    try {
        const res = await fetch("/api/cart/sync", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                Accept: "application/json",
            },
            body: JSON.stringify({ items: cart }),
        });
        if (res.ok) {
            const data = await res.json();
            if (data.success && Array.isArray(data.items)) {
                cart = data.items.map(sanitizeItem).filter(Boolean);
                localStorage.setItem("ebadah_cart", JSON.stringify(cart));
                localStorage.setItem("maison_cart", JSON.stringify(cart));
                renderCart();
                updateCheckoutSummary();
            }
        }
    } catch (err) {
        console.warn("Cart server sync fallback:", err);
    }
}

function saveWishlist() {
    if (!isCustomer()) return;
    wishlist = wishlist.map(sanitizeItem).filter(Boolean);
    localStorage.setItem("ebadah_wishlist", JSON.stringify(wishlist));
    localStorage.setItem("maison_wishlist", JSON.stringify(wishlist));
    renderWishlist();
}

export function addToCart(product, quantity = 1) {
    if (!isCustomer()) {
        requireAuthPrompt("cart");
        return;
    }

    const cleanItem = sanitizeItem({
        id: product.id,
        name: product.name || product.name_en || product.name_ar,
        price: product.price || product.effective_price,
        image: product.image || product.image_url,
        sku: product.sku || "",
        quantity: quantity,
    });

    if (!cleanItem) {
        gooeyToast.error("Unable to add item: Invalid product data.");
        return;
    }

    const existing = cart.find((item) => item.id === cleanItem.id);
    if (existing) {
        existing.quantity += cleanItem.quantity;
    } else {
        cart.push(cleanItem);
    }

    saveCartLocally();
    syncCartWithServer();

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    gooeyToast.success(
        isAr
            ? `تمت إضافة "${cleanItem.name}" إلى حقيبة التسوق.`
            : `Added ${cleanItem.name} to shopping bag.`,
    );
    openCartDrawer();
}

export async function removeFromCart(productId) {
    if (!isCustomer()) return;
    const numId = parseInt(productId);
    const item = cart.find((i) => i.id === numId);
    const itemName = item ? item.name : "Item";

    cart = cart.filter((i) => i.id !== numId);
    saveCartLocally();

    try {
        await fetch(`/api/cart/item/${numId}/remove`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                Accept: "application/json",
            },
        });
    } catch (e) {}

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    gooeyToast.info(
        isAr
            ? `تمت إزالة "${itemName}" من الحقيبة.`
            : `Removed ${itemName} from bag.`,
    );
}

export async function clearCart() {
    cart = [];
    try {
        localStorage.removeItem("ebadah_cart");
        localStorage.removeItem("maison_cart");
    } catch (e) {}

    renderCart();
    updateCheckoutSummary();

    try {
        await fetch("/api/cart/clear", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                Accept: "application/json",
            },
        });
    } catch (e) {}

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    gooeyToast.info(
        isAr ? "تم إفراغ كافة محتويات حقيبة التسوق." : "Shopping bag cleared.",
    );
}

export function updateCartQty(productId, delta) {
    if (!isCustomer()) return;
    const numId = parseInt(productId);
    const item = cart.find((i) => i.id === numId);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            removeFromCart(numId);
        } else {
            saveCartLocally();
            syncCartWithServer();
        }
    }
}

export function toggleWishlist(product) {
    if (!isCustomer()) {
        requireAuthPrompt("wishlist");
        return;
    }

    const cleanItem = sanitizeItem({
        id: product.id,
        name: product.name || product.name_en || product.name_ar,
        price: product.price || product.effective_price,
        image: product.image || product.image_url,
        sku: product.sku || "",
        quantity: 1,
    });

    if (!cleanItem) return;

    const index = wishlist.findIndex((item) => item.id === cleanItem.id);
    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";

    if (index > -1) {
        wishlist.splice(index, 1);
        gooeyToast.info(
            isAr
                ? `تمت إزالة "${cleanItem.name}" من المفضلة.`
                : `Removed ${cleanItem.name} from saved wishlist.`,
        );
    } else {
        wishlist.push(cleanItem);
        gooeyToast.success(
            isAr
                ? `تم حفظ "${cleanItem.name}" في المفضلة.`
                : `Saved ${cleanItem.name} to wishlist.`,
        );
    }
    saveWishlist();
}

export function moveWishlistToBag() {
    if (!isCustomer()) {
        requireAuthPrompt("cart");
        return;
    }
    if (wishlist.length === 0) return;
    wishlist.forEach((item) => {
        const existing = cart.find((c) => c.id === item.id);
        if (existing) existing.quantity += 1;
        else cart.push({ ...item, quantity: 1 });
    });
    wishlist = [];
    saveWishlist();
    saveCartLocally();
    syncCartWithServer();

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    gooeyToast.success(
        isAr
            ? "تم نقل كافة عناصر المفضلة إلى حقيبة التسوق."
            : "Moved all wishlist items to your shopping bag.",
    );
    closeWishlistDrawer();
    openCartDrawer();
}

// Render Cart Drawer HTML
function renderCart() {
    if (!isCustomer()) {
        document
            .querySelectorAll("#nav-cart-count, #menu-cart-count")
            .forEach((badge) => {
                badge.style.display = "none";
            });
        return;
    }

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    const cartList = document.getElementById("cart-items-list");
    const subtotalEl = document.getElementById("cart-subtotal");
    const cartBadges = document.querySelectorAll(
        "#nav-cart-count, #menu-cart-count",
    );
    const shippingFill = document.getElementById("cart-shipping-fill");
    const shippingNotice = document.getElementById("cart-threshold-notice");
    const menuCartSubtotal = document.getElementById("menu-cart-subtotal");
    const clearBtn = document.getElementById("cart-clear-all-btn");

    // Filter and sanitize before rendering
    cart = cart.map(sanitizeItem).filter(Boolean);

    const totalCount = cart.reduce(
        (acc, item) => acc + (parseInt(item.quantity) || 1),
        0,
    );
    const subtotal = cart.reduce(
        (acc, item) =>
            acc + sanitizePrice(item.price) * (parseInt(item.quantity) || 1),
        0,
    );

    // Update Badges
    cartBadges.forEach((badge) => {
        badge.textContent = totalCount;
        badge.style.display = totalCount > 0 ? "inline-flex" : "none";
    });

    if (clearBtn) {
        clearBtn.style.display = totalCount > 0 ? "inline-flex" : "none";
    }

    if (subtotalEl)
        subtotalEl.textContent = `EGP ${subtotal.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    if (menuCartSubtotal)
        menuCartSubtotal.textContent = `EGP ${subtotal.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    // Shipping Progress Bar (Free above 1000 EGP)
    if (shippingFill && shippingNotice) {
        const progress = Math.min(100, (subtotal / 1000) * 100);
        shippingFill.style.width = `${progress}%`;
        if (subtotal >= 1000) {
            shippingNotice.textContent = isAr
                ? "🎉 تهانينا! حصلت على شحن سريع مجاني داخل مصر"
                : "🎉 Complimentary express shipping in Egypt unlocked!";
        } else {
            const remaining = 1000 - subtotal;
            shippingNotice.textContent = isAr
                ? `أضف ${remaining.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ج.م للحصول على شحن مجاني`
                : `Add EGP ${remaining.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })} for complimentary shipping`;
        }
    }

    if (!cartList) return;

    if (cart.length === 0) {
        cartList.innerHTML = `
      <div style="text-align: center; padding: 3rem 1rem; color: var(--ink-3);">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🛍</div>
        <div style="font-weight: 600; color: var(--ink); margin-bottom: 0.25rem;">
          ${isAr ? "حقيبة التسوق فارغة" : "Your shopping bag is empty"}
        </div>
        <div style="font-size: 0.8125rem;">
          ${isAr ? "اكتشف مجموعتنا المميزة من أدوات وأواني الطهي الفاخرة." : "Discover our heirloom cookware and add culinary essentials."}
        </div>
      </div>
    `;
        return;
    }

    cartList.innerHTML = cart
        .map(
            (item) => `
    <div class="cart-item-row" style="display: flex; gap: 0.75rem; padding: 0.875rem 0; border-bottom: 1px solid var(--border-subtle); align-items: center;">
      <img src="${item.image}" alt="${item.name}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=120&q=80'" style="width: 52px; height: 52px; object-fit: cover; border-radius: 0.5rem; background: var(--bg-alt);">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div class="tabular" style="font-size: 0.8125rem; color: var(--gold); font-weight: 600;">EGP ${sanitizePrice(item.price).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.35rem;">
          <button class="cart-qty-btn" onclick="window.updateCartQty(${item.id}, -1)" style="width: 22px; height: 22px; border-radius: 4px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer;">−</button>
          <span class="tabular" style="font-size: 0.8125rem; font-weight: 600;">${item.quantity}</span>
          <button class="cart-qty-btn" onclick="window.updateCartQty(${item.id}, 1)" style="width: 22px; height: 22px; border-radius: 4px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer;">+</button>
        </div>
      </div>
      <button onclick="window.removeFromCart(${item.id})" class="btn-icon" aria-label="Remove item" style="width: 28px; height: 28px; color: var(--ink-3); cursor: pointer;" title="${isAr ? "حذف العنصر" : "Remove item"}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  `,
        )
        .join("");
}

// Render Wishlist Drawer HTML
function renderWishlist() {
    if (!isCustomer()) {
        document
            .querySelectorAll("#nav-wishlist-count, #menu-wishlist-count")
            .forEach((badge) => {
                badge.style.display = "none";
            });
        return;
    }

    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    const wishlistList = document.getElementById("wishlist-items-list");
    const wishlistBadges = document.querySelectorAll(
        "#nav-wishlist-count, #menu-wishlist-count",
    );

    wishlist = wishlist.map(sanitizeItem).filter(Boolean);

    wishlistBadges.forEach((badge) => {
        badge.textContent = wishlist.length;
        badge.style.display = wishlist.length > 0 ? "inline-flex" : "none";
    });

    if (!wishlistList) return;

    if (wishlist.length === 0) {
        wishlistList.innerHTML = `
      <div style="text-align: center; padding: 3rem 1rem; color: var(--ink-3);">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">♡</div>
        <div style="font-weight: 600; color: var(--ink); margin-bottom: 0.25rem;">
          ${isAr ? "قائمة المفضلة فارغة" : "Your wishlist is empty"}
        </div>
        <div style="font-size: 0.8125rem;">
          ${isAr ? "احفظ منتجاتك المفضلة للرجوع إليها وشرائها لاحقاً." : "Save your favorite culinary pieces to purchase later."}
        </div>
      </div>
    `;
        return;
    }

    wishlistList.innerHTML = wishlist
        .map(
            (item) => `
    <div class="wishlist-item-row" style="display: flex; gap: 0.75rem; padding: 0.875rem 0; border-bottom: 1px solid var(--border-subtle); align-items: center;">
      <img src="${item.image}" alt="${item.name}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=120&q=80'" style="width: 52px; height: 52px; object-fit: cover; border-radius: 0.5rem; background: var(--bg-alt);">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div class="tabular" style="font-size: 0.8125rem; color: var(--gold); font-weight: 600;">EGP ${sanitizePrice(item.price).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
      </div>
      <button onclick="window.addToCart({id: ${item.id}, name: '${item.name.replace(/'/g, "\\'")}', price: ${sanitizePrice(item.price)}, image: '${item.image}'})" class="btn btn-primary btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.6rem; cursor: pointer;">
        ${isAr ? "أضف +" : "Add +"}
      </button>
      <button onclick="window.toggleWishlist({id: ${item.id}, name: '${item.name.replace(/'/g, "\\'")}'})" class="btn-icon" aria-label="Remove" style="width: 28px; height: 28px; color: var(--ink-3); cursor: pointer;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  `,
        )
        .join("");
}

// Global State for Checkout Promo Code
let checkoutAppliedPromo = null;

// Apply Promo Code via AJAX
async function applyPromoCode() {
    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    const input = document.getElementById("promo_code_input");
    const feedbackEl = document.getElementById("promo-feedback-msg");
    const btn = document.getElementById("apply-promo-btn");
    const btnText = document.getElementById("apply-promo-btn-text");
    const btnSpinner = document.getElementById("apply-promo-btn-spinner");
    const appliedBadge = document.getElementById("promo-applied-badge");
    const appliedText = document.getElementById("promo-applied-text");
    const inputGroup = document.getElementById("promo-input-group");
    const hiddenCode = document.getElementById("applied_promo_code");

    if (!input) return;

    const code = input.value.trim().toUpperCase();
    if (!code) {
        if (feedbackEl) {
            feedbackEl.style.display = "block";
            feedbackEl.style.color = "#ef4444";
            feedbackEl.textContent = isAr
                ? "يرجى إدخال كود الخصم أولاً."
                : "Please enter a promo code first.";
        }
        input.focus();
        return;
    }

    const subtotal = cart.reduce(
        (acc, item) =>
            acc + sanitizePrice(item.price) * (parseInt(item.quantity) || 1),
        0,
    );

    if (subtotal <= 0) {
        if (feedbackEl) {
            feedbackEl.style.display = "block";
            feedbackEl.style.color = "#ef4444";
            feedbackEl.textContent = isAr
                ? "حقيبة التسوق فارغة."
                : "Your shopping bag is empty.";
        }
        return;
    }

    if (btn) {
        btn.disabled = true;
        if (btnText) btnText.style.display = "none";
        if (btnSpinner) btnSpinner.style.display = "inline-block";
    }
    if (feedbackEl) feedbackEl.style.display = "none";

    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    const emailInput = document.getElementById("customer_email") || document.querySelector('input[name="customer_email"]');
    const customerEmail = emailInput ? emailInput.value.trim() : "";

    try {
        const res = await fetch("/api/promo/validate", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
            body: JSON.stringify({
                code: code,
                subtotal: subtotal,
                email: customerEmail,
            }),
        });

        const data = await res.json();

        if (res.ok && data.valid) {
            checkoutAppliedPromo = data;
            if (hiddenCode) hiddenCode.value = data.code;
            if (inputGroup) inputGroup.style.display = "none";
            if (appliedBadge) {
                appliedBadge.style.display = "flex";
                if (appliedText) {
                    appliedText.textContent = `${data.code} (-${data.discount_percent}%) · ${data.title}`;
                }
            }
            if (feedbackEl) {
                feedbackEl.style.display = "block";
                feedbackEl.style.color = "#10b981";
                feedbackEl.textContent = data.message;
            }

            // Recalculate totals on the spot
            updateCheckoutSummary();

            if (typeof gooeyToast !== "undefined") {
                gooeyToast.success(data.message);
            }
        } else {
            checkoutAppliedPromo = null;
            if (hiddenCode) hiddenCode.value = "";
            if (feedbackEl) {
                feedbackEl.style.display = "block";
                feedbackEl.style.color = "#ef4444";
                feedbackEl.textContent =
                    data.message ||
                    (isAr
                        ? "كود الخصم غير صالح أو منتهي الصلاحية."
                        : "Invalid or expired promo code.");
            }
            input.style.borderColor = "#ef4444";
            setTimeout(() => {
                input.style.borderColor = "";
            }, 2500);
        }
    } catch (err) {
        if (feedbackEl) {
            feedbackEl.style.display = "block";
            feedbackEl.style.color = "#ef4444";
            feedbackEl.textContent = isAr
                ? "تعذر التحقق من كود الخصم. يرجى المحاولة مرة أخرى."
                : "Unable to validate promo code. Please try again.";
        }
    } finally {
        if (btn) {
            btn.disabled = false;
            if (btnText) btnText.style.display = "inline-block";
            if (btnSpinner) btnSpinner.style.display = "none";
        }
    }
}

// Remove Promo Code
function removePromoCode() {
    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    const input = document.getElementById("promo_code_input");
    const feedbackEl = document.getElementById("promo-feedback-msg");
    const appliedBadge = document.getElementById("promo-applied-badge");
    const inputGroup = document.getElementById("promo-input-group");
    const hiddenCode = document.getElementById("applied_promo_code");

    checkoutAppliedPromo = null;
    if (hiddenCode) hiddenCode.value = "";
    if (input) input.value = "";
    if (appliedBadge) appliedBadge.style.display = "none";
    if (inputGroup) inputGroup.style.display = "flex";
    if (feedbackEl) {
        feedbackEl.style.display = "none";
        feedbackEl.textContent = "";
    }

    updateCheckoutSummary();

    if (typeof gooeyToast !== "undefined") {
        gooeyToast.info(
            isAr ? "تمت إزالة كود الخصم." : "Promo code removed.",
        );
    }
}

window.applyPromoCode = applyPromoCode;
window.removePromoCode = removePromoCode;

// Update Checkout Summary & Form Hidden Inputs with Interactive Item Controls
function updateCheckoutSummary() {
    const isAr =
        (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale === "ar" ||
        document.documentElement.lang === "ar";
    const checkoutList = document.getElementById("checkout-items-list");
    const checkoutHidden = document.getElementById("checkout-hidden-inputs");
    const subtotalEl = document.getElementById("checkout-subtotal");
    const discountRow = document.getElementById("checkout-discount-row");
    const discountEl = document.getElementById("checkout-discount");
    const discountLabel = document.getElementById("checkout-discount-label");
    const shippingEl = document.getElementById("checkout-shipping");
    const totalEl = document.getElementById("checkout-total");
    const submitBtn = document.getElementById("place-order-btn");
    const clearBtn = document.getElementById("checkout-clear-btn");
    const appliedText = document.getElementById("promo-applied-text");
    const hiddenCode = document.getElementById("applied_promo_code");

    if (!checkoutList || !checkoutHidden) return;

    // Sanitize
    cart = cart.map(sanitizeItem).filter(Boolean);

    const subtotal = cart.reduce(
        (acc, item) =>
            acc + sanitizePrice(item.price) * (parseInt(item.quantity) || 1),
        0,
    );

    // Dynamic Delivery Fee Calculation based on selected governorate & store policy
    const govSelect = document.getElementById("governorate");
    const selectedGov = govSelect ? govSelect.value : "Cairo";
    const shippingConfig = window.EBADAH_SHIPPING_CONFIG || {
        default_fee: 75,
        free_threshold: 1000,
        enable_free_shipping: true,
        rates: {},
    };

    const govRate =
        shippingConfig.rates && shippingConfig.rates[selectedGov]
            ? shippingConfig.rates[selectedGov]
            : null;

    const baseShippingFee =
        govRate && govRate.is_active !== false
            ? parseFloat(govRate.fee)
            : parseFloat(shippingConfig.default_fee) || 75;

    const freeThreshold =
        parseFloat(shippingConfig.free_threshold) || 1000;
    const enableFreeShipping =
        shippingConfig.enable_free_shipping !== false;

    let shippingFee = baseShippingFee;
    let isFreeShipping = false;

    if (enableFreeShipping && subtotal >= freeThreshold && subtotal > 0) {
        shippingFee = 0;
        isFreeShipping = true;
    } else if (subtotal === 0) {
        shippingFee = 0;
    }

    // Promo code discount calculation
    let discount = 0;
    if (checkoutAppliedPromo && checkoutAppliedPromo.valid && subtotal > 0) {
        const percent = parseInt(checkoutAppliedPromo.discount_percent) || 0;
        discount = Math.round(subtotal * (percent / 100) * 100) / 100;

        if (discountRow) {
            discountRow.style.display = "flex";
            if (discountEl) {
                discountEl.textContent = `-EGP ${discount.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
            if (discountLabel) {
                discountLabel.textContent = isAr
                    ? `خصم كود الترويجي (${checkoutAppliedPromo.code} -${percent}%)`
                    : `Promo Discount (${checkoutAppliedPromo.code} -${percent}%)`;
            }
        }
        if (appliedText) {
            appliedText.textContent = `${checkoutAppliedPromo.code} (-${percent}% · -EGP ${discount.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })})`;
        }
        if (hiddenCode) {
            hiddenCode.value = checkoutAppliedPromo.code;
        }
    } else {
        if (discountRow) discountRow.style.display = "none";
        if (hiddenCode) hiddenCode.value = "";
    }

    const total = Math.max(0, subtotal - discount + shippingFee);

    if (clearBtn) {
        clearBtn.style.display = cart.length > 0 ? "inline-block" : "none";
    }

    if (subtotalEl) {
        subtotalEl.textContent = `EGP ${subtotal.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }
    if (shippingEl) {
        if (subtotal === 0) {
            shippingEl.textContent = `EGP 0.00`;
            shippingEl.style.color = "";
            shippingEl.style.fontWeight = "";
        } else if (isFreeShipping) {
            shippingEl.textContent = isAr
                ? `مجاني (طلب أكثر من ${freeThreshold.toLocaleString()} ج.م)`
                : `FREE (Orders over EGP ${freeThreshold.toLocaleString()})`;
            shippingEl.style.color = "#10b981";
            shippingEl.style.fontWeight = "600";
        } else {
            shippingEl.textContent = `EGP ${shippingFee.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            shippingEl.style.color = "";
            shippingEl.style.fontWeight = "";
        }
    }
    if (totalEl) {
        totalEl.textContent = `EGP ${total.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    if (cart.length === 0) {
        checkoutList.innerHTML = `
      <div style="text-align: center; padding: 2.5rem 1rem; color: var(--ink-3);">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🛍</div>
        <p style="font-weight: 600; color: var(--ink); margin-bottom: 0.25rem;">
          ${isAr ? "حقيبة التسوق فارغة حالياً" : "Your shopping bag is empty"}
        </p>
        <p style="font-size: 0.8125rem; margin-bottom: 1rem;">
          ${isAr ? "يرجى إضافة منتجات إلى الحقيبة قبل تأكيد الطلب." : "Please add items to your bag before checking out."}
        </p>
        <a href="${isAr ? "/ar/products" : "/products"}" class="btn btn-secondary btn-sm" style="display: inline-flex;">
          ${isAr ? "تصفح الكتالوج" : "Browse Catalog"}
        </a>
      </div>
    `;
        checkoutHidden.innerHTML = "";
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = "0.5";
            submitBtn.style.cursor = "not-allowed";
        }
        return;
    }

    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = "1";
        submitBtn.style.cursor = "pointer";
    }

    checkoutList.innerHTML = cart
        .map(
            (item) => `
    <div class="checkout-item-row" style="display: flex; gap: 0.75rem; padding: 0.875rem 0; border-bottom: 1px solid var(--border-subtle); align-items: center;">
      <img src="${item.image}" alt="${item.name}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544233726-9f1d2b27be8b?auto=format&fit=crop&w=120&q=80'" class="checkout-item-img" style="width: 52px; height: 52px; object-fit: cover; border-radius: 0.5rem; background: var(--bg-alt);">
      <div style="flex: 1; min-width: 0;">
        <div style="font-weight: 600; font-size: 0.875rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink);">${item.name}</div>
        <div style="font-size: 0.75rem; color: var(--ink-3);" class="tabular">
          EGP ${sanitizePrice(item.price).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
        </div>
        <div style="display: flex; align-items: center; gap: 0.4rem; margin-top: 0.35rem;">
          <button type="button" onclick="window.updateCartQty(${item.id}, -1)" style="width: 20px; height: 20px; border-radius: 3px; border: 1px solid var(--border); background: var(--surface); color: var(--ink); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer;">−</button>
          <span class="tabular" style="font-size: 0.8125rem; font-weight: 600; min-width: 1.25rem; text-align: center;">${item.quantity}</span>
          <button type="button" onclick="window.updateCartQty(${item.id}, 1)" style="width: 20px; height: 20px; border-radius: 3px; border: 1px solid var(--border); background: var(--surface); color: var(--ink); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer;">+</button>
          <button type="button" onclick="window.removeFromCart(${item.id})" style="background: none; border: none; color: #ef4444; font-size: 0.75rem; margin-inline-start: 0.5rem; cursor: pointer;" title="${isAr ? "حذف" : "Remove"}">✕</button>
        </div>
      </div>
      <div class="tabular" style="font-weight: 700; font-size: 0.875rem; color: var(--ink);">
        EGP ${(sanitizePrice(item.price) * (parseInt(item.quantity) || 1)).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
      </div>
    </div>
  `,
        )
        .join("");

    checkoutHidden.innerHTML = cart
        .map(
            (item, idx) => `
    <input type="hidden" name="items[${idx}][id]" value="${item.id}">
    <input type="hidden" name="items[${idx}][quantity]" value="${item.quantity}">
  `,
        )
        .join("");
}

// Intercept checkout form submission to handle AJAX order placement and double-submit prevention
document.addEventListener("DOMContentLoaded", () => {
    const checkoutForm = document.getElementById("checkout-form");
    if (checkoutForm) {
        // Attach governorate listener
        const govSelect = document.getElementById("governorate");
        if (govSelect) {
            govSelect.addEventListener("change", () => {
                updateCheckoutSummary();
            });
        }

        // Attach Saved Address Picker listener
        const savedAddressPicker = document.getElementById("saved_address_picker");
        if (savedAddressPicker) {
            savedAddressPicker.addEventListener("change", () => {
                const selectedOpt = savedAddressPicker.selectedOptions[0];
                if (selectedOpt && selectedOpt.value) {
                    const nameInput = document.getElementById("customer_name");
                    const phoneInput = document.getElementById("customer_phone");
                    const addressInput = document.getElementById("shipping_address");
                    const cityInput = document.getElementById("city");
                    const govSelectEl = document.getElementById("governorate");

                    if (nameInput && selectedOpt.dataset.name) nameInput.value = selectedOpt.dataset.name;
                    if (phoneInput && selectedOpt.dataset.phone) phoneInput.value = selectedOpt.dataset.phone;
                    if (addressInput && selectedOpt.dataset.address) addressInput.value = selectedOpt.dataset.address;
                    if (cityInput && selectedOpt.dataset.city) cityInput.value = selectedOpt.dataset.city;
                    if (govSelectEl && selectedOpt.dataset.governorate) {
                        govSelectEl.value = selectedOpt.dataset.governorate;
                        govSelectEl.dispatchEvent(new Event("change"));
                    }

                    const isAr = document.documentElement.lang === "ar";
                    const statusEl = document.getElementById("address-sync-status");
                    if (statusEl) {
                        statusEl.innerHTML = `<span style="color: #10b981;">✓</span> <span>${isAr ? "تم تطبيق العنوان المختار بنجاح." : "Saved address applied successfully."}</span>`;
                    }
                }
            });
        }

        // Attach Manual / Auto Save Address button
        const saveAddressBtn = document.getElementById("save-address-btn");
        const saveAddressBtnText = document.getElementById("save-address-btn-text");
        const addressSyncStatus = document.getElementById("address-sync-status");

        const saveCheckoutAddress = async (showToast = true) => {
            const name = document.getElementById("customer_name")?.value.trim() || "";
            const phone = document.getElementById("customer_phone")?.value.trim() || "";
            const address = document.getElementById("shipping_address")?.value.trim() || "";
            const city = document.getElementById("city")?.value.trim() || "";
            const governorate = document.getElementById("governorate")?.value || "Cairo";

            if (!name || !phone || !address || !city) return;

            const isAr = document.documentElement.lang === "ar";
            if (saveAddressBtnText) saveAddressBtnText.textContent = isAr ? "جاري الحفظ..." : "Saving...";

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
                const res = await fetch("/api/checkout/address/save", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                    body: JSON.stringify({
                        customer_name: name,
                        customer_phone: phone,
                        shipping_address: address,
                        city: city,
                        governorate: governorate,
                    }),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    if (addressSyncStatus) {
                        addressSyncStatus.innerHTML = `<span style="color: #10b981;">✓</span> <span>${data.message || (isAr ? "تم حفظ العنوان بنجاح." : "Address saved successfully.")}</span>`;
                    }
                    if (showToast && typeof gooeyToast !== "undefined") {
                        gooeyToast.success(data.message);
                    }
                }
            } catch (err) {
                console.error("Error saving address:", err);
            } finally {
                if (saveAddressBtnText) saveAddressBtnText.textContent = isAr ? "حفظ وتحديث العنوان الآن" : "Save / Update Address Now";
            }
        };

        if (saveAddressBtn) {
            saveAddressBtn.addEventListener("click", (e) => {
                e.preventDefault();
                saveCheckoutAddress(true);
            });
        }

        // Attach promo listeners
        const applyPromoBtn = document.getElementById("apply-promo-btn");
        const promoInput = document.getElementById("promo_code_input");
        const removePromoBtn = document.getElementById("remove-promo-btn");

        if (applyPromoBtn) {
            applyPromoBtn.addEventListener("click", (e) => {
                e.preventDefault();
                applyPromoCode();
            });
        }

        if (promoInput) {
            promoInput.addEventListener("keydown", (e) => {
                if (e.key === "Enter") {
                    e.preventDefault();
                    applyPromoCode();
                }
            });
        }

        if (removePromoBtn) {
            removePromoBtn.addEventListener("click", (e) => {
                e.preventDefault();
                removePromoCode();
            });
        }

        checkoutForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            if (cart.length === 0) {
                const isAr =
                    (window.EBADAH_AUTH || window.MAISON_AUTH)?.locale ===
                        "ar" || document.documentElement.lang === "ar";
                gooeyToast.warning(
                    isAr
                        ? "حقيبة التسوق فارغة."
                        : "Your shopping bag is empty.",
                );
                return;
            }

            const submitBtn = document.getElementById("place-order-btn");
            const originalText = submitBtn ? submitBtn.innerHTML : "";

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = "0.7";
                submitBtn.innerHTML = `<span>${document.documentElement.lang === "ar" ? "جاري تأكيد وتسجيل طلبك..." : "Confirming your order..."}</span>`;
            }

            try {
                const formData = new FormData(checkoutForm);
                const res = await fetch(checkoutForm.action, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    // Clear cart immediately on successful order placement
                    cart = [];
                    try {
                        localStorage.removeItem("ebadah_cart");
                        localStorage.removeItem("maison_cart");
                    } catch (e) {}
                    renderCart();

                    // Redirect to confirmation receipt page
                    window.location.href = data.redirect_url;
                } else {
                    throw new Error(
                        data.message || "Unable to complete order.",
                    );
                }
            } catch (err) {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = "1";
                    submitBtn.innerHTML = originalText;
                }
                gooeyToast.error(
                    err.message ||
                        "Order confirmation failed. Please check your details and try again.",
                );
            }
        });
    }
});

// Global scope attachments for inline onclick triggers
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.clearCart = clearCart;
window.updateCartQty = updateCartQty;
window.toggleWishlist = toggleWishlist;
window.moveWishlistToBag = moveWishlistToBag;

/* ============================================================
   5. DRAWER TOGGLE CONTROLLERS
   ============================================================ */
const cartBackdrop = document.getElementById("cart-drawer-backdrop");
const wishlistBackdrop = document.getElementById("wishlist-drawer-backdrop");
const burgerBackdrop = document.getElementById("mobile-nav-backdrop");
const searchBackdrop = document.getElementById("search-modal-backdrop");
const quickViewBackdrop = document.getElementById("quick-view-backdrop");
const mobileFilterBackdrop = document.getElementById("mobile-filter-backdrop");

export function openCartDrawer() {
    if (!isCustomer()) {
        requireAuthPrompt("cart");
        return;
    }
    closeAllDrawers();
    cartBackdrop?.classList.add("open");
    document.body.style.overflow = "hidden";
    try {
        lenis?.stop();
    } catch (e) {}
}

export function closeCartDrawer() {
    cartBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
    try {
        lenis?.start();
    } catch (e) {}
}

export function openWishlistDrawer() {
    if (!isCustomer()) {
        requireAuthPrompt("wishlist");
        return;
    }
    closeAllDrawers();
    wishlistBackdrop?.classList.add("open");
    document.body.style.overflow = "hidden";
    try {
        lenis?.stop();
    } catch (e) {}
}

export function closeWishlistDrawer() {
    wishlistBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
    try {
        lenis?.start();
    } catch (e) {}
}

export function openBurgerDrawer() {
    closeAllDrawers();
    burgerBackdrop?.classList.add("open");
    document.body.style.overflow = "hidden";
    try {
        lenis?.stop();
    } catch (e) {}
}

export function closeBurgerDrawer() {
    burgerBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
    try {
        lenis?.start();
    } catch (e) {}
}

export function closeAllDrawers() {
    cartBackdrop?.classList.remove("open");
    wishlistBackdrop?.classList.remove("open");
    burgerBackdrop?.classList.remove("open");
    searchBackdrop?.classList.remove("open");
    quickViewBackdrop?.classList.remove("open");
    mobileFilterBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
    try {
        lenis?.start();
    } catch (e) {}
}

// Event Listeners for Drawers
document
    .querySelectorAll(".cart-open-btn")
    .forEach((b) => b.addEventListener("click", openCartDrawer));
document
    .getElementById("cart-close-btn")
    ?.addEventListener("click", closeCartDrawer);
cartBackdrop?.addEventListener("click", (e) => {
    if (e.target === cartBackdrop) closeCartDrawer();
});

document
    .querySelectorAll(".wishlist-open-btn")
    .forEach((b) => b.addEventListener("click", openWishlistDrawer));
document
    .getElementById("wishlist-close-btn")
    ?.addEventListener("click", closeWishlistDrawer);
wishlistBackdrop?.addEventListener("click", (e) => {
    if (e.target === wishlistBackdrop) closeWishlistDrawer();
});
document
    .getElementById("wishlist-add-all-btn")
    ?.addEventListener("click", moveWishlistToBag);

document
    .getElementById("menu-toggle")
    ?.addEventListener("click", openBurgerDrawer);
document
    .getElementById("menu-close-btn")
    ?.addEventListener("click", closeBurgerDrawer);
burgerBackdrop?.addEventListener("click", (e) => {
    if (e.target === burgerBackdrop) closeBurgerDrawer();
});

// Quick View Modal
document.getElementById("quick-view-close")?.addEventListener("click", () => {
    quickViewBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
    try {
        lenis?.start();
    } catch (e) {}
});
quickViewBackdrop?.addEventListener("click", (e) => {
    if (e.target === quickViewBackdrop) {
        quickViewBackdrop.classList.remove("open");
        document.body.style.overflow = "";
        try {
            lenis?.start();
        } catch (e) {}
    }
});

// Mobile Filter Drawer
document
    .getElementById("mobile-filter-open-btn")
    ?.addEventListener("click", () => {
        const desktopSidebar = document.getElementById("sidebar-filter-form");
        const mobileBody = document.getElementById("mobile-filter-body");
        if (desktopSidebar && mobileBody) {
            mobileBody.innerHTML = desktopSidebar.innerHTML;
        }
        mobileFilterBackdrop?.classList.add("open");
        document.body.style.overflow = "hidden";
        try {
            lenis?.stop();
        } catch (e) {}
    });
document
    .getElementById("mobile-filter-close-btn")
    ?.addEventListener("click", () => {
        mobileFilterBackdrop?.classList.remove("open");
        document.body.style.overflow = "";
        try {
            lenis?.start();
        } catch (e) {}
    });

/* ============================================================
   6. DYNAMIC QUICK VIEW API FETCH
   ============================================================ */
document.addEventListener("click", async (e) => {
    const btn = e.target.closest(".card-quick-view-btn");
    if (!btn) return;

    const productId = btn.dataset.id;
    if (!productId) return;

    try {
        const res = await fetch(`/api/products/quick-view/${productId}`);
        if (!res.ok) throw new Error("Product not found");
        const p = await res.json();

        document.getElementById("qv-img-main").src = p.image;
        document.getElementById("qv-category").textContent = p.category_name;
        document.getElementById("qv-title").textContent = p.name;
        document.getElementById("qv-brand").textContent = p.brand;
        document.getElementById("qv-material").textContent = p.material;
        document.getElementById("qv-stars").textContent =
            "★".repeat(Math.round(p.rating)) +
            "☆".repeat(5 - Math.round(p.rating));
        document.getElementById("qv-rating-text").textContent =
            `★ ${p.rating} (${p.review_count} reviews)`;
        document.getElementById("qv-price-curr").textContent =
            `EGP ${p.effective_price.toLocaleString("en-US")}`;

        const oldPriceEl = document.getElementById("qv-price-old");
        const discountEl = document.getElementById("qv-discount-pill");
        if (p.is_on_sale) {
            oldPriceEl.textContent = `EGP ${p.price.toLocaleString("en-US")}`;
            oldPriceEl.style.display = "inline";
            discountEl.textContent = `Save ${p.discount_percentage}%`;
            discountEl.style.display = "inline";
        } else {
            oldPriceEl.style.display = "none";
            discountEl.style.display = "none";
        }

        document.getElementById("qv-desc").textContent = p.description;

        const addBtn = document.getElementById("qv-add-cart-btn");
        addBtn.onclick = () => {
            const qty =
                parseInt(document.getElementById("qv-qty-val").textContent) ||
                1;
            addToCart(p, qty);
            quickViewBackdrop?.classList.remove("open");
        };

        const wishBtn = document.getElementById("qv-wishlist-btn");
        wishBtn.onclick = () => {
            toggleWishlist(p);
        };

        quickViewBackdrop?.classList.add("open");
        document.body.style.overflow = "hidden";
    } catch (err) {
        gooeyToast.error("Unable to load product quick view.");
    }
});

// Card Add To Bag Quick Action Click Delegator
document.addEventListener("click", async (e) => {
    const addBtn = e.target.closest(".add-cart-btn");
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
document.addEventListener("click", async (e) => {
    const wishBtn = e.target.closest(".card-wishlist-toggle");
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
document.getElementById("qv-qty-inc")?.addEventListener("click", () => {
    const el = document.getElementById("qv-qty-val");
    if (el) el.textContent = parseInt(el.textContent) + 1;
});
document.getElementById("qv-qty-dec")?.addEventListener("click", () => {
    const el = document.getElementById("qv-qty-val");
    if (el && parseInt(el.textContent) > 1)
        el.textContent = parseInt(el.textContent) - 1;
});
document.getElementById("page-qty-inc")?.addEventListener("click", () => {
    const el = document.getElementById("page-qty-val");
    if (el) el.textContent = parseInt(el.textContent) + 1;
});
document.getElementById("page-qty-dec")?.addEventListener("click", () => {
    const el = document.getElementById("page-qty-val");
    if (el && parseInt(el.textContent) > 1)
        el.textContent = parseInt(el.textContent) - 1;
});

/* ============================================================
   7. LIVE SEARCH MODAL ENGINE
   ============================================================ */
const searchInput = document.getElementById("search-input");
const searchResultsBox = document.getElementById("search-results-box");

// Grid Density Switcher (Catalog & Search Results Pages)
document.querySelectorAll(".density-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
        document
            .querySelectorAll(".density-btn")
            .forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const cols = btn.dataset.grid;
        const grid = document.getElementById("products-grid");
        if (grid) {
            grid.classList.remove("grid-cols-2", "grid-cols-3");
            grid.classList.add(`grid-cols-${cols}`);
        }
    });
});

document.querySelectorAll(".search-open-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
        closeAllDrawers();
        searchBackdrop?.classList.add("open");
        document.body.style.overflow = "hidden";
        setTimeout(() => searchInput?.focus(), 100);
    });
});

document.getElementById("search-close-btn")?.addEventListener("click", () => {
    searchBackdrop?.classList.remove("open");
    document.body.style.overflow = "";
});
searchBackdrop?.addEventListener("click", (e) => {
    if (e.target === searchBackdrop) {
        searchBackdrop.classList.remove("open");
        document.body.style.overflow = "";
    }
});

// Search Keyboard shortcut `/` to open search
document.addEventListener("keydown", (e) => {
    if (
        e.key === "/" &&
        !["INPUT", "TEXTAREA"].includes(document.activeElement.tagName)
    ) {
        e.preventDefault();
        searchBackdrop?.classList.add("open");
        document.body.style.overflow = "hidden";
        setTimeout(() => searchInput?.focus(), 100);
    }
    if (e.key === "Escape") {
        closeAllDrawers();
    }
});

let searchDebounce = null;
searchInput?.addEventListener("input", (e) => {
    clearTimeout(searchDebounce);
    const q = e.target.value.trim();
    const searchBaseUrl =
        window.MAISON_AUTH?.searchUrl ||
        (window.MAISON_AUTH?.locale === "ar" ? "/ar/search" : "/search");
    const isAr = window.MAISON_AUTH?.locale === "ar";

    if (q.length < 2) {
        if (searchResultsBox) searchResultsBox.innerHTML = "";
        return;
    }

    searchDebounce = setTimeout(async () => {
        try {
            const res = await fetch(
                `/api/products/search?q=${encodeURIComponent(q)}`,
            );
            const data = await res.json();
            if (!searchResultsBox) return;

            if (data.results.length === 0) {
                searchResultsBox.innerHTML = `
          <div class="search-modal-empty" style="text-align: center; padding: 2.25rem 1rem; color: var(--ink-2);">
            <p style="font-weight: 600; font-size: 0.9375rem; margin-bottom: 0.5rem; color: var(--ink);">
              ${isAr ? "لم نتمكن من إيجاد نتائج فورية لـ" : "No quick results found for"} "${q}"
            </p>
            <p style="font-size: 0.8125rem; color: var(--ink-3); margin-bottom: 1rem;">
              ${isAr ? "جرّب البحث في الكتالوج بالكامل أو بمصطلحات أكثر شمولاً" : "Try searching our full kitchenware catalog with broader keywords"}
            </p>
            <a href="${searchBaseUrl}?q=${encodeURIComponent(q)}" class="btn btn-primary btn-sm" style="display: inline-flex;">
              ${isAr ? "عرض نتائج البحث بالكامل" : "View full search results"} ${isAr ? "&larr;" : "&rarr;"}
            </a>
          </div>
        `;
                return;
            }

            const resultsHtml = data.results
                .map(
                    (r) => `
        <a href="${r.url}" class="search-result-card" style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; border-radius: 0.5rem; text-decoration: none; color: inherit; transition: background 0.2s;">
          <img src="${r.image}" alt="${r.name}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 0.35rem; border: 1px solid var(--border-subtle);">
          <div style="flex: 1; min-width: 0;">
            <div style="font-weight: 600; font-size: 0.875rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${r.name}</div>
            <div style="font-size: 0.75rem; color: var(--ink-3);">${r.category}</div>
          </div>
          <div class="tabular" style="font-weight: 700; color: var(--gold); font-size: 0.875rem; white-space: nowrap;">
            EGP ${Number(r.price).toLocaleString("en-US")}
          </div>
        </a>
      `,
                )
                .join("");

            const footerHtml = `
        <div class="search-modal-footer-action" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border); text-align: center;">
          <a href="${searchBaseUrl}?q=${encodeURIComponent(q)}" class="search-see-all-link" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; padding: 0.625rem 1rem; border-radius: 0.5rem; background: var(--surface-2); color: var(--ink); font-weight: 600; font-size: 0.875rem; text-decoration: none; transition: all 0.2s;">
            <span>${isAr ? "عرض كافة النتائج لـ" : "View all results for"} "${q}"</span>
            <span style="color: var(--gold); font-weight: 700;">${isAr ? "←" : "→"}</span>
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
document.querySelectorAll(".viewer-tab-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".viewer-tab-btn").forEach((b) => {
            b.classList.remove("active");
            b.setAttribute("aria-selected", "false");
        });
        btn.classList.add("active");
        btn.setAttribute("aria-selected", "true");

        const index = parseInt(btn.dataset.index) || 0;
        const products = window.ATELIER_PRODUCTS || [];
        const p = products[index];
        if (!p) return;

        const imgEl = document.getElementById("viewer-active-img");
        const titleEl = document.getElementById("viewer-info-title");
        const descEl = document.getElementById("viewer-info-desc");
        const catEl = document.getElementById("viewer-info-cat");
        const priceEl = document.getElementById("viewer-price-val");
        const skuEl = document.getElementById("viewer-sku-val");
        const addBtn = document.getElementById("viewer-add-cart-btn");

        if (imgEl) imgEl.src = p.image_url || p.image;
        if (titleEl) titleEl.textContent = p.name || p.name_en;
        if (descEl) descEl.textContent = p.description || p.description_en;
        if (catEl) catEl.textContent = p.category?.name || "Cookware";
        if (priceEl)
            priceEl.textContent = `EGP ${Number(p.effective_price || p.price).toLocaleString("en-US")}`;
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
const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-revealed");
                revealObserver.unobserve(entry.target);
            }
        });
    },
    {
        threshold: 0.12,
        rootMargin: "0px 0px -40px 0px",
    },
);

document
    .querySelectorAll(
        ".reveal-up, .reveal-fade, .reveal-scale, .reveal-left, .reveal-right, .stagger-group",
    )
    .forEach((el) => {
        revealObserver.observe(el);
    });

// Initial Cart & Wishlist hydration on page load
document.addEventListener("DOMContentLoaded", () => {
    renderCart();
    renderWishlist();
    updateCheckoutSummary();
    syncCartWithServer();
    updateNavbarOnScroll();
    initFcm();
    initInstantStarRatings();
    if (isAdminPage) {
        refreshNotificationBell();
    }
});

/* ============================================================
   10. NAVBAR SCROLL BACKGROUND CONTROLLER
   ============================================================ */
const navbar = document.getElementById("navbar");

function updateNavbarOnScroll() {
    if (!navbar) return;
    const scrollY =
        window.scrollY || window.pageYOffset || (lenis ? lenis.scroll : 0);
    if (scrollY > 15) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
}

window.addEventListener("scroll", updateNavbarOnScroll, { passive: true });
if (lenis) {
    lenis.on("scroll", updateNavbarOnScroll);
}
updateNavbarOnScroll();

/* ============================================================
   11. CULINARY TRANSPARENT POT PRELOADER ENGINE
   ============================================================ */
export const CulinaryLoader = {
    getEl() {
        return document.getElementById("page-loader");
    },

    show(customSubtext = null) {
        const el = this.getEl();
        if (!el) return;
        if (customSubtext) {
            const subEl = el.querySelector(".loader-dots-pulse span");
            if (subEl) subEl.textContent = customSubtext;
        }
        el.classList.remove("page-loaded");
        el.style.display = "flex";
    },

    hide() {
        const el = this.getEl();
        if (!el) return;
        el.classList.add("page-loaded");
    },
};

window.CulinaryLoader = CulinaryLoader;
window.showPageLoader = (msg) => CulinaryLoader.show(msg);
window.hidePageLoader = () => CulinaryLoader.hide();

function initPageLoader() {
    const loader = document.getElementById("page-loader");
    if (!loader) return;

    const dismiss = () => {
        setTimeout(() => {
            CulinaryLoader.hide();
        }, 280);
    };

    if (document.readyState === "complete") {
        dismiss();
    } else {
        window.addEventListener("load", dismiss, { once: true });
        // Safety fallback timeout
        setTimeout(dismiss, 1600);
    }
}

// Initialize loader as early as possible
if (typeof document !== "undefined") {
    initPageLoader();
    document.addEventListener("DOMContentLoaded", initPageLoader);
}

/* ============================================================
   12. SIMPLIFIED INSTANT STAR RATING ENGINE (1-5 STARS)
   ============================================================ */
export function initInstantStarRatings() {
    document
        .querySelectorAll(".instant-rating-inline:not([data-initialized])")
        .forEach((container) => {
            container.setAttribute("data-initialized", "true");
            const productId = container.dataset.productId;
            const isAuth = container.dataset.isAuth === "1";
            const starBtns = container.querySelectorAll(".instant-star-btn");
            const feedbackEl = container.querySelector(
                ".instant-rating-feedback",
            );
            let currentRating =
                parseInt(container.dataset.currentRating, 10) || 0;
            let isSaving = false;

            function renderStars(val) {
                starBtns.forEach((btn) => {
                    const starVal = parseInt(btn.dataset.star, 10);
                    if (starVal <= val) {
                        btn.classList.add("is-active");
                    } else {
                        btn.classList.remove("is-active");
                    }
                });
            }

            function updateFeedbackText(val) {
                if (!feedbackEl) return;
                const isAr = document.documentElement.lang === "ar";
                if (val > 0) {
                    feedbackEl.innerHTML = `<span class="rating-text-active">${isAr ? "تقييمك:" : "Your Rating:"} <strong class="rating-num tabular">${val}★</strong></span>`;
                } else {
                    feedbackEl.innerHTML = `<span class="rating-text-prompt">${isAr ? "انقر للتقييم فوراً" : "Click a star to rate"}</span>`;
                }
            }

            renderStars(currentRating);

            starBtns.forEach((btn) => {
                btn.addEventListener("mouseenter", () => {
                    if (isSaving) return;
                    const hoverVal = parseInt(btn.dataset.star, 10);
                    renderStars(hoverVal);
                });

                btn.addEventListener("mouseleave", () => {
                    if (isSaving) return;
                    renderStars(currentRating);
                });

                btn.addEventListener("click", async (e) => {
                    e.preventDefault();
                    e.stopPropagation();

                    if (!isAuth) {
                        const isAr = document.documentElement.lang === "ar";
                        const msg = isAr
                            ? "يرجى تسجيل الدخول أولاً لتتمكن من تقييم المنتج."
                            : "Please sign in to rate this product.";
                        if (window.gooeyToast) {
                            window.gooeyToast.info(msg);
                        } else {
                            alert(msg);
                        }
                        return;
                    }

                    const selectedRating = parseInt(btn.dataset.star, 10);
                    if (
                        !selectedRating ||
                        selectedRating < 1 ||
                        selectedRating > 5
                    )
                        return;

                    const previousRating = currentRating;
                    currentRating = selectedRating;
                    container.dataset.currentRating = selectedRating;
                    renderStars(selectedRating);
                    updateFeedbackText(selectedRating);

                    btn.classList.add("star-pop");
                    setTimeout(() => btn.classList.remove("star-pop"), 400);

                    // Sync all other controls on this page for this product
                    document
                        .querySelectorAll(
                            `.instant-rating-inline[data-product-id="${productId}"]`,
                        )
                        .forEach((other) => {
                            if (other !== container) {
                                other.dataset.currentRating = selectedRating;
                                other
                                    .querySelectorAll(".instant-star-btn")
                                    .forEach((ob) => {
                                        const ov = parseInt(
                                            ob.dataset.star,
                                            10,
                                        );
                                        if (ov <= selectedRating)
                                            ob.classList.add("is-active");
                                        else ob.classList.remove("is-active");
                                    });
                                const otherFeedback = other.querySelector(
                                    ".instant-rating-feedback",
                                );
                                if (otherFeedback) {
                                    const isAr =
                                        document.documentElement.lang === "ar";
                                    otherFeedback.innerHTML = `<span class="rating-text-active">${isAr ? "تقييمك:" : "Your Rating:"} <strong class="rating-num tabular">${selectedRating}★</strong></span>`;
                                }
                            }
                        });

                    isSaving = true;
                    container.classList.add("is-saving");

                    try {
                        const csrfToken = document.querySelector(
                            'meta[name="csrf-token"]',
                        )?.content;
                        const res = await fetch(
                            `/products/${productId}/reviews`,
                            {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    Accept: "application/json",
                                    "X-CSRF-TOKEN": csrfToken || "",
                                },
                                body: JSON.stringify({
                                    rating: selectedRating,
                                }),
                            },
                        );

                        const data = await res.json();

                        if (res.ok && data.success) {
                            const avgRatingEl =
                                document.getElementById("detail-avg-rating");
                            const reviewCountEl = document.getElementById(
                                "detail-review-count",
                            );
                            if (avgRatingEl && data.product_rating) {
                                avgRatingEl.textContent = Number(
                                    data.product_rating,
                                ).toFixed(1);
                            }
                            if (
                                reviewCountEl &&
                                data.review_count !== undefined
                            ) {
                                const isAr =
                                    document.documentElement.lang === "ar";
                                reviewCountEl.textContent = `(${data.review_count} ${isAr ? "تقييم" : "reviews"})`;
                            }

                            if (window.gooeyToast) {
                                window.gooeyToast.success(
                                    data.message ||
                                        (document.documentElement.lang === "ar"
                                            ? "تم حفظ التقييم بنجاح"
                                            : "Rating saved successfully"),
                                );
                            }
                        } else {
                            throw new Error(
                                data.message || "Failed to save rating",
                            );
                        }
                    } catch (err) {
                        console.error("Instant rating error:", err);
                        // Rollback to previous rating
                        currentRating = previousRating;
                        container.dataset.currentRating = previousRating;
                        renderStars(previousRating);
                        updateFeedbackText(previousRating);

                        const isAr = document.documentElement.lang === "ar";
                        const errMsg = isAr
                            ? "تعذر حفظ التقييم. يرجى التحقق من اتصالك والمحاولة مجدداً."
                            : "Unable to save rating. Please try again.";
                        if (window.gooeyToast) {
                            window.gooeyToast.error(errMsg);
                        } else {
                            alert(errMsg);
                        }
                    } finally {
                        isSaving = false;
                        container.classList.remove("is-saving");
                    }
                });
            });
        });
}

window.initInstantStarRatings = initInstantStarRatings;
