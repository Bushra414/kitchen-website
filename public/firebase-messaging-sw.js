// Firebase Cloud Messaging Service Worker for Ebadah Store
// Handles background push notifications when the browser/tab is closed or in background

importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-messaging-compat.js');

const firebaseConfig = {
  apiKey: "AIzaSyDTfUR2bUrknsXlZCv1enP_6jA0_cTEc3s",
  authDomain: "kitchen-store-47fe2.firebaseapp.com",
  projectId: "kitchen-store-47fe2",
  storageBucket: "kitchen-store-47fe2.firebasestorage.app",
  messagingSenderId: "1066739994534",
  appId: "1:1066739994534:web:f51dd16e7914c25747c967",
  measurementId: "G-S59W7W6CK5"
};

firebase.initializeApp(firebaseConfig);

const messaging = firebase.messaging();

// Handle background push messages
messaging.onBackgroundMessage(function(payload) {
  console.log('[firebase-messaging-sw.js] Received background message:', payload);

  const title = payload.notification?.title || payload.data?.title || 'Ebadah Store';
  const body = payload.notification?.body || payload.data?.body || 'New notification received.';
  const clickUrl = payload.data?.click_url || payload.fcmOptions?.link || '/';
  const icon = payload.notification?.icon || payload.data?.icon || '/favicon.ico';

  const notificationOptions = {
    body: body,
    icon: icon,
    badge: '/favicon.ico',
    tag: payload.data?.type || 'ebadah-notification',
    renotify: true,
    requireInteraction: true,
    data: {
      click_url: clickUrl,
      ...payload.data
    }
  };

  return self.registration.showNotification(title, notificationOptions);
});

// Handle notification click to navigate to the relevant page
self.addEventListener('notificationclick', function(event) {
  event.notification.close();

  const clickUrl = event.notification.data?.click_url || '/';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function(clientList) {
      // Check if there is already a window open with the matching URL
      for (let i = 0; i < clientList.length; i++) {
        const client = clientList[i];
        if (client.url && 'focus' in client) {
          if (client.url.includes(clickUrl) || client.url === clickUrl) {
            return client.focus();
          }
        }
      }
      // If none matching, focus the first window or open a new window
      if (clientList.length > 0 && 'navigate' in clientList[0]) {
        clientList[0].navigate(clickUrl);
        return clientList[0].focus();
      }
      if (clients.openWindow) {
        return clients.openWindow(clickUrl);
      }
    })
  );
});
