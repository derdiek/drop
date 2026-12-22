// Drop – Service Worker
// Nimmt Inhalte aus dem Android-Teilen-Menü entgegen, legt sie kurz im Cache ab
// und leitet zur App weiter, die sie dann normal (angemeldet) hochlädt.
const SHARE_CACHE = 'drop-share';

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(self.clients.claim()));

self.addEventListener('fetch', e => {
  const url = new URL(e.request.url);
  if (e.request.method !== 'POST' || url.searchParams.get('action') !== 'share') return;

  e.respondWith((async () => {
    try {
      const fd = await e.request.formData();
      const cache = await caches.open(SHARE_CACHE);
      const stamp = Date.now();
      let n = 0;
      for (const f of fd.getAll('files')) {
        if (f && typeof f !== 'string' && f.size) {
          await cache.put(new Request('./__share/' + stamp + '-' + (n++)), new Response(f, {
            headers: { 'X-Name': encodeURIComponent(f.name || 'datei'), 'Content-Type': f.type || 'application/octet-stream' }
          }));
        }
      }
      const parts = [];
      for (const k of ['title', 'text', 'url']) {
        const v = (fd.get(k) || '').toString().trim();
        if (v && !parts.some(p => p.includes(v))) parts.push(v);
      }
      if (parts.length) {
        await cache.put(new Request('./__share/' + stamp + '-' + (n++) + '-text'),
          new Response(parts.join('\n'), { headers: { 'X-Text': '1', 'Content-Type': 'text/plain; charset=utf-8' } }));
      }
    } catch (err) { /* nichts zu tun – App öffnet trotzdem */ }
    return Response.redirect(new URL('./?shared=1', self.registration.scope).href, 303);
  })());
});
