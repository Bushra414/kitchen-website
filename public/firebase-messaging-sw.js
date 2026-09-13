// Firebase Cloud Messaging Service Worker for Ebadah Store
// Configuration is passed dynamically via Service Worker URL query parameters (Zero hardcoded secrets)

importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-messaging-compat.js');

const swUrlParams = new URLSearchParams(self.location.search);

const firebaseConfig = {
  apiKey: swUrlParams.get('apiKey'),
  authDomain: swUrlParams.get('authDomain'),
  projectId: swUrlParams.get('projectId'),
  storageBucket: swUrlParams.get('storageBucket'),
  messagingSenderId: swUrlParams.get('messagingSenderId'),
  appId: swUrlParams.get('appId'),
  measurementId: swUrlParams.get('measurementId')
};

if (firebaseConfig.apiKey && firebaseConfig.projectId) {
  firebase.initializeApp(firebaseConfig);

  const messaging = firebase.messaging();

  // Handle background push messages
  messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Background message received:', payload);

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
}

// Handle notification click to navigate to the relevant page
self.addEventListener('notificationclick', function(event) {
  event.notification.close();

  const clickUrl = event.notification.data?.click_url || '/';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function(clientList) {
      for (let i = 0; i < clientList.length; i++) {
        const client = clientList[i];
        if (client.url && 'focus' in client) {
          if (client.url.includes(clickUrl) || client.url === clickUrl) {
            return client.focus();
          }
        }
      }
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
