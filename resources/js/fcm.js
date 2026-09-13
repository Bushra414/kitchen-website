import { initializeApp } from 'firebase/app';
import { getMessaging, getToken, onMessage, isSupported } from 'firebase/messaging';

// Secure Firebase Configuration strictly loaded from Vite environment variables (.env)
const firebaseConfig = {
  apiKey: import.meta.env.VITE_FIREBASE_API_KEY || '',
  authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN || '',
  projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID || '',
  storageBucket: import.meta.env.VITE_FIREBASE_STORAGE_BUCKET || '',
  messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID || '',
  appId: import.meta.env.VITE_FIREBASE_APP_ID || '',
  measurementId: import.meta.env.VITE_FIREBASE_MEASUREMENT_ID || ''
};

const vapidKey = import.meta.env.VITE_FIREBASE_VAPID_KEY || '';

let app = null;
let messaging = null;
let swRegistration = null;

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

/**
 * Register FCM token with backend API (never exposed or logged in plain text)
 */
async function sendTokenToBackend(token) {
  try {
    const res = await fetch('/api/fcm/register', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json',
      },
      body: JSON.stringify({
        token: token,
        device_type: 'web',
      }),
    });
    const data = await res.json();
    if (data.success) {
      console.log('[FCM] Push token securely registered with encrypted backend.');
      try {
        sessionStorage.setItem('ebadah_fcm_registered', '1');
      } catch (e) {}
    }
  } catch (err) {
    console.warn('[FCM] Token backend registration fallback:', err);
  }
}

/**
 * Request desktop notification permission and register FCM token
 */
export async function requestNotificationPermission() {
  if (!('Notification' in window)) {
    window.gooeyToast?.warning('Push notifications are not supported in this browser.');
    return false;
  }

  try {
    const permission = await Notification.requestPermission();
    if (permission === 'granted') {
      const isAr = document.documentElement.lang === 'ar';
      window.gooeyToast?.success(isAr ? 'تم تفعيل الإشعارات الفورية بنجاح!' : 'Real-time notifications enabled!');
      updateNotificationPermissionUI('granted');
      await retrieveAndRegisterToken();
      return true;
    } else if (permission === 'denied') {
      const isAr = document.documentElement.lang === 'ar';
      window.gooeyToast?.warning(isAr ? 'تم رفض إذن الإشعارات من إعدادات المتصفح.' : 'Notifications permission was blocked in browser settings.');
      updateNotificationPermissionUI('denied');
      return false;
    }
  } catch (err) {
    console.error('[FCM] Permission request error:', err);
    return false;
  }
}

/**
 * Retrieve FCM token and send to backend
 */
async function retrieveAndRegisterToken() {
  if (!messaging || !swRegistration) return;

  try {
    const currentToken = await getToken(messaging, {
      serviceWorkerRegistration: swRegistration,
      vapidKey: vapidKey,
    });

    if (currentToken) {
      await sendTokenToBackend(currentToken);
    } else {
      console.warn('[FCM] No registration token available. Request permission to generate one.');
    }
  } catch (err) {
    console.warn('[FCM] An error occurred while retrieving token:', err);
  }
}

/**
 * Update Notification button UI state if present
 */
function updateNotificationPermissionUI(permission) {
  const permBtns = document.querySelectorAll('.fcm-enable-btn');
  permBtns.forEach(btn => {
    if (permission === 'granted') {
      btn.style.display = 'none';
    } else {
      btn.style.display = 'inline-flex';
    }
  });

  const statusBadge = document.getElementById('account-push-status-badge');
  if (statusBadge) {
    const isAr = document.documentElement.lang === 'ar';
    if (permission === 'granted') {
      statusBadge.innerHTML = `<span class="badge badge-success" style="font-size: 0.75rem; background: rgba(34,197,94,0.15); color: #22c55e; border: 1px solid rgba(34,197,94,0.3); font-weight: 600;">✓ ${isAr ? 'مفعلة وتعمل بنجاح' : 'Active & Connected'}</span>`;
    } else if (permission === 'denied') {
      statusBadge.innerHTML = `<span class="badge badge-danger" style="font-size: 0.75rem;">${isAr ? 'محظورة في المتصفح' : 'Blocked in Browser'}</span>`;
    } else {
      statusBadge.innerHTML = `<span class="badge badge-pending" style="font-size: 0.75rem;">${isAr ? 'متاحة للتفعيل' : 'Ready to Enable'}</span>`;
    }
  }
}

/**
 * Initialize Firebase Cloud Messaging client
 */
export async function initFcm() {
  if (typeof window === 'undefined' || !('serviceWorker' in navigator)) {
    return;
  }

  try {
    if (!firebaseConfig.apiKey || !firebaseConfig.projectId) {
      return;
    }

    const supported = await isSupported();
    if (!supported) {
      return;
    }

    // Register Service Worker with dynamically passed configuration (no hardcoded keys on disk)
    const swParams = new URLSearchParams({
      apiKey: firebaseConfig.apiKey,
      authDomain: firebaseConfig.authDomain,
      projectId: firebaseConfig.projectId,
      storageBucket: firebaseConfig.storageBucket,
      messagingSenderId: firebaseConfig.messagingSenderId,
      appId: firebaseConfig.appId,
      measurementId: firebaseConfig.measurementId
    }).toString();

    swRegistration = await navigator.serviceWorker.register(`/firebase-messaging-sw.js?${swParams}`);

    // Initialize Firebase
    app = initializeApp(firebaseConfig);
    messaging = getMessaging(app);

    // If permission already granted, refresh/register token silently
    if (Notification.permission === 'granted') {
      updateNotificationPermissionUI('granted');
      retrieveAndRegisterToken();
    } else {
      updateNotificationPermissionUI(Notification.permission);
    }

    // Handle Foreground Messages (app is open and active)
    onMessage(messaging, (payload) => {
      console.log('[FCM] Foreground message received:', payload);

      const title = payload.notification?.title || payload.data?.title || 'Ebadah Store';
      const body = payload.notification?.body || payload.data?.body || 'New notification';
      const clickUrl = payload.data?.click_url || payload.fcmOptions?.link;

      // Show rich visual toast
      if (window.gooeyToast) {
        window.gooeyToast.show(`<strong>${title}</strong><br><span style="font-size:0.8125rem;">${body}</span>`, 'info', 6000);
      }

      // Play gentle notification sound if available
      try {
        const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
        audio.volume = 0.4;
        audio.play().catch(() => {});
      } catch (e) {}

      // Refresh admin notification bell if on admin dashboard
      refreshNotificationBell();
    });

  } catch (err) {
    console.warn('[FCM] Initialization error:', err);
  }
}

/**
 * Fetch notifications for bell dropdown (supports both Customer and Admin navbars)
 */
export async function refreshNotificationBell() {
  const adminBadge = document.getElementById('admin-notif-badge');
  const adminList = document.getElementById('admin-notif-list');
  const adminEmpty = document.getElementById('admin-notif-empty');

  const custBadge = document.getElementById('customer-notif-badge');
  const custList = document.getElementById('customer-notif-list');
  const custEmpty = document.getElementById('customer-notif-empty');

  if (!adminBadge && !adminList && !custBadge && !custList) return;

  try {
    const res = await fetch('/api/notifications', {
      headers: {
        'Accept': 'application/json',
      }
    });

    if (!res.ok) return;

    const data = await res.json();
    if (!data.success) return;

    const count = data.unread_count || 0;
    const notifications = data.notifications || [];
    const isAr = document.documentElement.lang === 'ar';

    // Update Admin Navbar elements
    if (adminBadge) {
      adminBadge.textContent = count;
      adminBadge.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    if (adminList) {
      if (notifications.length === 0) {
        if (adminEmpty) adminEmpty.style.display = 'block';
        adminList.innerHTML = '';
      } else {
        if (adminEmpty) adminEmpty.style.display = 'none';
        adminList.innerHTML = notifications.map(item => `
          <div class="admin-notif-item ${item.is_read ? 'read' : 'unread'}" data-id="${item.id}" onclick="window.handleNotificationClick(${item.id}, '${item.click_url || ''}')">
            <div class="admin-notif-icon">✦</div>
            <div class="admin-notif-content">
              <div class="admin-notif-title">${item.title}</div>
              <div class="admin-notif-body">${item.body}</div>
              <div class="admin-notif-time">${item.time_ago}</div>
            </div>
            <button type="button" class="admin-notif-dismiss" title="${isAr ? 'مسح الإشعار' : 'Dismiss'}" onclick="window.dismissSingleNotification(event, ${item.id})">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
            </button>
          </div>
        `).join('');
      }
    }

    // Update Customer Navbar elements
    if (custBadge) {
      custBadge.textContent = count;
      custBadge.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    if (custList) {
      if (notifications.length === 0) {
        if (custEmpty) custEmpty.style.display = 'block';
        custList.innerHTML = '';
      } else {
        if (custEmpty) custEmpty.style.display = 'none';
        custList.innerHTML = notifications.map(item => `
          <div class="admin-notif-item ${item.is_read ? 'read' : 'unread'}" data-id="${item.id}" onclick="window.handleNotificationClick(${item.id}, '${item.click_url || ''}')">
            <div class="admin-notif-icon">📦</div>
            <div class="admin-notif-content">
              <div class="admin-notif-title">${item.title}</div>
              <div class="admin-notif-body">${item.body}</div>
              <div class="admin-notif-time">${item.time_ago}</div>
            </div>
            <button type="button" class="admin-notif-dismiss" title="${isAr ? 'مسح الإشعار' : 'Dismiss'}" onclick="window.dismissSingleNotification(event, ${item.id})">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
            </button>
          </div>
        `).join('');
      }
    }

  } catch (err) {
    console.warn('[FCM] Error fetching notifications:', err);
  }
}

/**
 * Dismiss / remove a single notification
 */
export async function dismissSingleNotification(event, id) {
  if (event) event.stopPropagation();

  // Optimistically animate out
  const itemNode = event?.target?.closest('.admin-notif-item');
  if (itemNode) {
    itemNode.style.transition = 'all 0.2s ease';
    itemNode.style.opacity = '0';
    itemNode.style.transform = 'scale(0.95)';
    setTimeout(() => {
      itemNode.remove();
      const adminList = document.getElementById('admin-notif-list');
      const adminEmpty = document.getElementById('admin-notif-empty');
      if (adminList && adminList.children.length === 0 && adminEmpty) {
        adminEmpty.style.display = 'block';
      }
      const custList = document.getElementById('customer-notif-list');
      const custEmpty = document.getElementById('customer-notif-empty');
      if (custList && custList.children.length === 0 && custEmpty) {
        custEmpty.style.display = 'block';
      }
    }, 200);
  }

  try {
    await fetch(`/api/notifications/${id}/read`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json',
      }
    });
    refreshNotificationBell();
  } catch (e) {}
}

/**
 * Mark notification as read and navigate
 */
export async function handleNotificationClick(id, clickUrl) {
  try {
    await fetch(`/api/notifications/${id}/read`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json',
      }
    });
    refreshNotificationBell();
  } catch (e) {}

  if (clickUrl && clickUrl !== 'null' && clickUrl !== '') {
    window.location.href = clickUrl;
  }
}

/**
 * Mark all notifications as read and remove them from the panel
 */
export async function markAllNotificationsRead() {
  const adminBadge = document.getElementById('admin-notif-badge');
  const adminList = document.getElementById('admin-notif-list');
  const adminEmpty = document.getElementById('admin-notif-empty');

  const custBadge = document.getElementById('customer-notif-badge');
  const custList = document.getElementById('customer-notif-list');
  const custEmpty = document.getElementById('customer-notif-empty');

  // Optimistically clear the UI
  if (adminBadge) { adminBadge.textContent = '0'; adminBadge.style.display = 'none'; }
  if (adminList) { adminList.innerHTML = ''; }
  if (adminEmpty) { adminEmpty.style.display = 'block'; }

  if (custBadge) { custBadge.textContent = '0'; custBadge.style.display = 'none'; }
  if (custList) { custList.innerHTML = ''; }
  if (custEmpty) { custEmpty.style.display = 'block'; }

  try {
    const res = await fetch('/api/notifications/read-all', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json',
      }
    });
    if (res.ok) {
      refreshNotificationBell();
      const isAr = document.documentElement.lang === 'ar';
      window.gooeyToast?.success(isAr ? 'تم قراءة ومسح جميع الإشعارات.' : 'All notifications marked as read and removed.');
    }
  } catch (e) {
    refreshNotificationBell();
  }
}

/**
 * Trigger test notification (Admin)
 */
export async function sendTestNotification() {
  const isAr = document.documentElement.lang === 'ar';
  try {
    window.gooeyToast?.info(isAr ? 'جاري إرسال إشعار تجريبي...' : 'Dispatching test notification...');
    const res = await fetch('/admin/fcm/test', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json',
      }
    });
    const data = await res.json();
    if (data.success) {
      window.gooeyToast?.success(isAr ? `تم إرسال الإشعار إلى ${data.sent_count} جهاز!` : `Notification sent to ${data.sent_count} device(s)!`);
      setTimeout(refreshNotificationBell, 1000);
    } else {
      window.gooeyToast?.error(data.message || 'Failed to dispatch test notification.');
    }
  } catch (err) {
    window.gooeyToast?.error('Error dispatching test notification.');
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// NAVBAR REAL-TIME ORDER PUSH NOTIFICATIONS NUDGE
// Limited strictly to the nav bar notification icon until accepted.
// New users who sign in for the first time can accept at any time.
// ─────────────────────────────────────────────────────────────────────────────

function shouldShowNudgeDot() {
  // Must be an authenticated non-admin customer
  if (!window.EBADAH_AUTH?.isAuthenticated || window.EBADAH_AUTH?.isAdmin) return false;
  // Browser must support notifications
  if (!('Notification' in window)) return false;
  // Already granted — push notifications are accepted
  if (Notification.permission === 'granted') return false;
  // Browser permanently blocked in settings
  if (Notification.permission === 'denied') return false;
  
  return true;
}

function initNavNudgeDot() {
  const dot = document.getElementById('nav-push-nudge-dot');
  const card = document.getElementById('nav-push-permission-card');

  if (shouldShowNudgeDot()) {
    if (dot) dot.style.display = 'block';
    if (card) card.style.display = 'block';
  } else {
    if (dot) dot.style.display = 'none';
    if (card) card.style.display = 'none';
  }

  // Pre-fetch customer notifications if authenticated
  if (window.EBADAH_AUTH?.isAuthenticated) {
    refreshNotificationBell();
  }
}

export function toggleCustomerNotifPopover(event) {
  if (event) event.stopPropagation();
  const pop = document.getElementById('nav-push-nudge-popover');
  if (!pop) return;

  const isVisible = pop.classList.contains('show');
  if (isVisible) {
    pop.classList.remove('show');
    pop.style.display = '';
  } else {
    pop.classList.add('show');
    pop.style.display = 'flex';
    refreshNotificationBell();
  }
}

export function toggleAdminNotifPopover(event) {
  if (event) event.stopPropagation();
  const pop = document.getElementById('admin-notif-dropdown');
  if (!pop) return;

  const isVisible = pop.classList.contains('show');
  if (isVisible) {
    pop.classList.remove('show');
    pop.style.display = '';
  } else {
    pop.classList.add('show');
    pop.style.display = 'flex';
    refreshNotificationBell();
  }
}

export function dismissPushNudge() {
  const pop = document.getElementById('nav-push-nudge-popover');
  if (pop) {
    pop.classList.remove('show');
    pop.style.display = '';
  }
}

export async function acceptPushFromNudge() {
  const granted = await requestNotificationPermission();
  if (granted || Notification.permission === 'granted') {
    const dot = document.getElementById('nav-push-nudge-dot');
    const card = document.getElementById('nav-push-permission-card');
    if (dot) dot.style.display = 'none';
    if (card) card.style.display = 'none';
    refreshNotificationBell();
  }
}

// Close popovers when clicking outside
document.addEventListener('click', (e) => {
  const custPop = document.getElementById('nav-push-nudge-popover');
  const custWrap = document.querySelector('.customer-notif-wrapper');
  if (custPop && custWrap && !custWrap.contains(e.target)) {
    custPop.classList.remove('show');
    custPop.style.display = '';
  }

  const adminPop = document.getElementById('admin-notif-dropdown');
  const adminWrap = document.getElementById('admin-notif-wrapper');
  if (adminPop && adminWrap && !adminWrap.contains(e.target)) {
    adminPop.classList.remove('show');
    adminPop.style.display = '';
  }
});

// Close popovers on Escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    const custPop = document.getElementById('nav-push-nudge-popover');
    if (custPop && custPop.classList.contains('show')) {
      custPop.classList.remove('show');
      custPop.style.display = '';
    }
    const adminPop = document.getElementById('admin-notif-dropdown');
    if (adminPop && adminPop.classList.contains('show')) {
      adminPop.classList.remove('show');
      adminPop.style.display = '';
    }
  }
});

// Admin notification bell toggle and auto-refresh
document.addEventListener('DOMContentLoaded', () => {
  const adminBtn = document.getElementById('admin-notif-btn');
  const adminDropdown = document.getElementById('admin-notif-dropdown');
  if (adminBtn && adminDropdown) {
    if (!adminBtn.getAttribute('onclick')) {
      adminBtn.addEventListener('click', toggleAdminNotifPopover);
    }

    // Auto-fetch unread count on page load for administrators
    refreshNotificationBell();

    // Poll every 30 seconds for live new order alerts
    setInterval(refreshNotificationBell, 30000);
  }

  initNavNudgeDot();
});

// Attach to window object for Blade HTML inline interaction
window.requestNotificationPermission = requestNotificationPermission;
window.refreshNotificationBell = refreshNotificationBell;
window.handleNotificationClick = handleNotificationClick;
window.markAllNotificationsRead = markAllNotificationsRead;
window.sendTestNotification = sendTestNotification;
window.toggleCustomerNotifPopover = toggleCustomerNotifPopover;
window.toggleAdminNotifPopover = toggleAdminNotifPopover;
window.dismissPushNudge = dismissPushNudge;
window.acceptPushFromNudge = acceptPushFromNudge;
window.dismissSingleNotification = dismissSingleNotification;

