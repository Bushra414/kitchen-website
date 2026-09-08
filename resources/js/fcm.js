import { initializeApp } from 'firebase/app';
import { getMessaging, getToken, onMessage, isSupported } from 'firebase/messaging';

// Firebase Configuration from Vite environment variables or defaults
const firebaseConfig = {
  apiKey: import.meta.env.VITE_FIREBASE_API_KEY || "AIzaSyDTfUR2bUrknsXlZCv1enP_6jA0_cTEc3s",
  authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN || "kitchen-store-47fe2.firebaseapp.com",
  projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID || "kitchen-store-47fe2",
  storageBucket: import.meta.env.VITE_FIREBASE_STORAGE_BUCKET || "kitchen-store-47fe2.firebasestorage.app",
  messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID || "1066739994534",
  appId: import.meta.env.VITE_FIREBASE_APP_ID || "1:1066739994534:web:f51dd16e7914c25747c967",
  measurementId: import.meta.env.VITE_FIREBASE_MEASUREMENT_ID || "G-S59W7W6CK5"
};

const vapidKey = import.meta.env.VITE_FIREBASE_VAPID_KEY || "BJZ2TPpjPABAinQaz028KSvvX_0rJxjV2CaxWRkrTKRn0sgbMlpycOPygk1wS4QOoHOP4OBs7nzT1LIZKSGLyP4";

let app = null;
let messaging = null;
let swRegistration = null;

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

/**
 * Register FCM token with backend API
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
      console.log('[FCM] Device token registered successfully on backend.');
      localStorage.setItem('ebadah_fcm_token', token);
    }
  } catch (err) {
    console.warn('[FCM] Failed to send token to backend:', err);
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
}

/**
 * Initialize Firebase Cloud Messaging client
 */
export async function initFcm() {
  if (typeof window === 'undefined' || !('serviceWorker' in navigator)) {
    return;
  }

  try {
    const supported = await isSupported();
    if (!supported) {
      console.log('[FCM] Firebase messaging is not supported in this browser environment.');
      return;
    }

    // Register Service Worker
    swRegistration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
    console.log('[FCM] Service Worker registered with scope:', swRegistration.scope);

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
 * Fetch notifications for bell dropdown
 */
export async function refreshNotificationBell() {
  const bellBadge = document.getElementById('admin-notif-badge');
  const bellList = document.getElementById('admin-notif-list');
  const emptyState = document.getElementById('admin-notif-empty');

  if (!bellBadge && !bellList) return;

  try {
    const res = await fetch('/api/notifications', {
      headers: {
        'Accept': 'application/json',
      }
    });

    if (!res.ok) return;

    const data = await res.json();
    if (!data.success) return;

    // Update unread badge
    const count = data.unread_count || 0;
    if (bellBadge) {
      bellBadge.textContent = count;
      bellBadge.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    // Render list
    if (bellList) {
      if (!data.notifications || data.notifications.length === 0) {
        if (emptyState) emptyState.style.display = 'block';
        bellList.innerHTML = '';
      } else {
        if (emptyState) emptyState.style.display = 'none';
        const isAr = document.documentElement.lang === 'ar';
        bellList.innerHTML = data.notifications.map(item => `
          <div class="admin-notif-item ${item.is_read ? 'read' : 'unread'}" data-id="${item.id}" onclick="window.handleNotificationClick(${item.id}, '${item.click_url || ''}')">
            <div class="admin-notif-icon">✦</div>
            <div class="admin-notif-content">
              <div class="admin-notif-title">${item.title}</div>
              <div class="admin-notif-body">${item.body}</div>
              <div class="admin-notif-time">${item.time_ago}</div>
            </div>
            ${!item.is_read ? '<span class="admin-notif-dot"></span>' : ''}
          </div>
        `).join('');
      }
    }
  } catch (err) {
    console.warn('[FCM] Error fetching notifications:', err);
  }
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
 * Mark all notifications as read
 */
export async function markAllNotificationsRead() {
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
      window.gooeyToast?.success(isAr ? 'تم تحديد جميع الإشعارات كمقروءة.' : 'All notifications marked as read.');
    }
  } catch (e) {}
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

// Attach to window object for Blade HTML inline interaction
window.requestNotificationPermission = requestNotificationPermission;
window.refreshNotificationBell = refreshNotificationBell;
window.handleNotificationClick = handleNotificationClick;
window.markAllNotificationsRead = markAllNotificationsRead;
window.sendTestNotification = sendTestNotification;
