const CACHE_NAME = 'sicmu-cache-v1';
const ASSETS_TO_CACHE = [
  '/',
  '/offline.html',
  '../../assets/css/app.css',       // adapte si besoin
  '../../assets/js/app.js',         // adapte si besoin
  '/images/icons/sicmu.png',
  '/images/icons/sicmu.png'
];

// Install - précache
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(ASSETS_TO_CACHE))
      .then(() => self.skipWaiting())
  );
});

// Activate - nettoyage ancien cache
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.map(key => {
        if (key !== CACHE_NAME) return caches.delete(key);
      }))
    ).then(() => self.clients.claim())
  );
});

// Fetch - stratégie cache-first avec fallback offline
self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;

  event.respondWith(
    caches.match(event.request).then(cachedResp => {
      if (cachedResp) return cachedResp;
      return fetch(event.request).then(networkResp => {
        // sauvegarde la réponse dans le cache (clone nécessaire)
        return caches.open(CACHE_NAME).then(cache => {
          try {
            cache.put(event.request, networkResp.clone());
          } catch (e) {
            // certains requests cross-origin peuvent échouer au cache
          }
          return networkResp;
        });
      }).catch(() => {
        // si fetch echoue, retourner page offline pour navigation HTML
        if (event.request.mode === 'navigate') {
          return caches.match('/offline.html');
        }
      });
    })
  );
});
