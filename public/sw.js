/* menüiste panel service worker — PWA kurulumu + sipariş/çağrı push bildirimleri */
const VERSION = 'v2';

self.addEventListener('install', (e) => { self.skipWaiting(); });
self.addEventListener('activate', (e) => { e.waitUntil(self.clients.claim()); });

// Push geldiğinde (yüksüz "tik") — bildirimi göster.
self.addEventListener('push', (event) => {
  let title = 'menüiste — yeni hareket';
  let body = 'Masadan yeni bir sipariş veya çağrı var. Panele bakın.';
  try {
    if (event.data) {
      const d = event.data.json();
      if (d.title) title = d.title;
      if (d.body) body = d.body;
    }
  } catch (e) { /* yüksüz push — varsayılan metin */ }
  event.waitUntil(
    self.registration.showNotification(title, {
      body: body,
      icon: '/icon-192.png',
      badge: '/icon-192.png',
      tag: 'menuiste-order',
      renotify: true,
      vibrate: [120, 60, 120],
      data: { url: '/panel/siparisler' }
    })
  );
});

// Bildirime tıklayınca — açık panel varsa odakla, yoksa aç.
self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  const url = (event.notification.data && event.notification.data.url) || '/panel/siparisler';
  event.waitUntil(
    self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
      for (const c of list) {
        if (c.url.includes('/panel') && 'focus' in c) { c.navigate(url); return c.focus(); }
      }
      if (self.clients.openWindow) return self.clients.openWindow(url);
    })
  );
});
