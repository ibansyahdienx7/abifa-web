/**
 * PWA Service Worker - Abifa Teknik Indonesia
 * Enables installability on Android, desktop, tablets, and iOS
 */
const CACHE_NAME = 'abifa-pwa-v1';
const STATIC_ASSETS = [
  '/favicon.ico',
  '/favicon-32x32.png',
  '/favicon-16x16.png',
  '/apple-touch-icon.png',
  '/android-chrome-192x192.png',
  '/android-chrome-512x512.png',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.mode !== 'navigate') return;
  event.respondWith(
    fetch(event.request).catch(() =>
      caches.match(event.request).then(
        (r) =>
          r ||
          caches.match('/').then(
            (c) =>
              c ||
              new Response(
                '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Offline</title></head><body><p>Koneksi offline. Periksa jaringan Anda.</p></body></html>',
                { headers: { 'Content-Type': 'text/html' } }
              )
          )
      )
    )
  );
});
