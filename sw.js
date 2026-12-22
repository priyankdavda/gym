/* Offline support. The page itself is only served to logged-in users (index.php), so:
   - a copy of the page is kept only when the server marks it as logged-in (header X-GP-Auth),
   - everything is wiped on logout (sync.js calls caches.delete),
   - login/sync (api/) is never cached.
   Photos, diagrams and the exercise list are cache-first, CSS/JS network-first. Needs https (or localhost). */
var CACHE = 'gym-plan-v27';
var V = '?v=32';   // same number as in private/app.php and private/login.php
var STATIC = ['css/style.css', 'js/i18n.js', 'js/i18n-more.js', 'js/sync.js', 'js/app.js', 'js/prep.js', 'js/track.js', 'js/workout.js', 'js/cardio.js', 'js/dash.js', 'js/check.js', 'js/menu.js', 'js/extra.js', 'js/bodymap.js', 'js/library.js', 'js/best.js', 'js/ppl.js']
  .map(function (f) { return f + V; }).concat(['manifest.webmanifest', 'icons/icon-192.png', 'data/library.json?v=1', 'data/best.json?v=1', 'data/ppl.json?v=1']);
var SHELL = 'app-shell';

function keep(req, res) {   // only good replies: a saved 404/503 would stay broken
  if (!res.ok) return;
  var copy = res.clone(); caches.open(CACHE).then(function (c) { c.put(req, copy); });
}

self.addEventListener('install', function (e) {
  e.waitUntil(caches.open(CACHE).then(function (c) {
    return c.addAll(STATIC).then(function () {
      // the page was loaded before this worker existed, so fetch a copy now: offline works after the first visit
      return fetch('./', { credentials: 'same-origin', cache: 'no-store' }).then(function (res) {
        if (res.ok && res.headers.get('X-GP-Auth') === '1') return c.put(SHELL, res);
      }).catch(function () {});
    });
  }).then(function () { return self.skipWaiting(); }));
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
  if (/\/(img|mus|icons|data)\//.test(url.pathname)) {
    e.respondWith(caches.match(req).then(function (hit) {
      return hit || fetch(req).then(function (res) { keep(req, res); return res; });
    }));
    return;
  }
  e.respondWith(fetch(req).then(function (res) {
    keep(req, res); return res;
  }).catch(function () { return caches.match(req); }));
});
