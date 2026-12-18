const CACHE_NAME = 'academia-express-v1.0.3';
const CORE = ['./','assets/css/app.css','assets/js/app.js','favicon.ico','favicon.svg','apple-touch-icon.png','icon-192.png','icon-512.png','assets/img/favicon.svg','assets/img/icon-192.png','assets/img/icon-512.png'];
self.addEventListener('install', event => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(CORE)).catch(()=>{}));
});
self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))));
});
self.addEventListener('fetch', event => {
  if(event.request.method !== 'GET') return;
  event.respondWith(fetch(event.request).catch(() => caches.match(event.request)));
});
