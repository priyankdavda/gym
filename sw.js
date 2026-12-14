/* Offline support. The page itself is only served to logged-in users (index.php), so:
   - a copy of the page is kept only when the server marks it as logged-in (header X-GP-Auth),
   - everything is wiped on logout (sync.js calls caches.delete),
   - login/sync (api/) is never cached.
   Photos and diagrams are cache-first, CSS/JS network-first. Needs https (or localhost). */
var CACHE = 'gym-plan-v11';
var STATIC = ['css/style.css', 'js/sync.js', 'js/app.js', 'js/track.js', 'js/workout.js', 'js/dash.js', 'js/check.js', 'js/i18n.js', 'js/menu.js', 'js/extra.js', 'manifest.webmanifest', 'icons/icon-192.png'];
var SHELL = 'app-shell';

self.addEventListener('install', function (e) {
  e.waitUntil(caches.open(CACHE).then(function (c) { return c.addAll(STATIC); }).then(function () { return self.skipWaiting(); }));
});
self.addEventListener('activate', function (e) {
  e.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k !== CACHE; }).map(function (k) { return caches.delete(k); }));
  }).then(function () { return self.clients.claim(); }));
});
self.addEventListener('fetch', function (e) {
  var req = e.request;
  if (req.method !== 'GET') return;
  var url = new URL(req.url);
  if (url.origin !== location.origin) return;
  if (url.pathname.indexOf('/api/') >= 0 || /\/setup\.php$/.test(url.pathname)) return;

  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).then(function (res) {
      if (res.ok && res.headers.get('X-GP-Auth') === '1') { var copy = res.clone(); caches.open(CACHE).then(function (c) { c.put(SHELL, copy); }); }
      return res;
    }).catch(function () { return caches.match(SHELL).then(function (hit) { return hit || new Response('Offline hain. Internet aane par dobara kholein.', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } }); }); }));
    return;
  }
  if (/\/(img|mus|icons)\//.test(url.pathname)) {
    e.respondWith(caches.match(req).then(function (hit) {
      return hit || fetch(req).then(function (res) { var copy = res.clone(); caches.open(CACHE).then(function (c) { c.put(req, copy); }); return res; });
    }));
    return;
  }
  e.respondWith(fetch(req).then(function (res) {
    var copy = res.clone(); caches.open(CACHE).then(function (c) { c.put(req, copy); }); return res;
  }).catch(function () { return caches.match(req); }));
});
