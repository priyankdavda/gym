/* Account + cloud sync (talks to api/api.php, MySQL on the server).
   Loaded first: it watches every localStorage change of the app ("gp-" keys) so that nothing has to be wired by hand. */
(function () {
  'use strict';
  var API = 'api/api.php';
  var LS, origSet, origRem;
  try { LS = window.localStorage; origSet = Storage.prototype.setItem; origRem = Storage.prototype.removeItem; } catch (e) { window.GPSync = null; return; }

  var applying = false, ts = {}, dirty = {}, since = 0, offset = 0, user = null;
  var apiOk = null, busy = false, lastSync = 0, timer = null, listeners = [], saveT = null, lastErr = null;

  function rawGet(k) { try { return LS.getItem(k); } catch (e) { return null; } }
  function rawSet(k, v) { try { origSet.call(LS, k, v); } catch (e) {} }
  function rawRem(k) { try { origRem.call(LS, k); } catch (e) {} }
  function jparse(s, d) { try { return s ? JSON.parse(s) : d; } catch (e) { return d; } }
  function now() { return Date.now() + offset; }
  function eligible(k) {
    return typeof k === 'string' && k.indexOf('gp-') === 0 && k.indexOf('gp-_') !== 0 && k !== 'gp-tab' && k !== 'gp-theme' && k !== 'gp-lang' && k !== 'gp-motion' && k !== 'gp-compact' && k !== 'gp-rail' && /^gp-[A-Za-z0-9_.:\-]{1,100}$/.test(k);
  }
  function emit(kind, data) { listeners.forEach(function (f) { try { f(kind, data); } catch (e) {} }); }

  /* ---- persistent sync state (internal keys start with gp-_ and are never synced) ---- */
  ts = jparse(rawGet('gp-_ts'), {}); dirty = jparse(rawGet('gp-_dirty'), {});
  since = +rawGet('gp-_since') || 0; offset = +rawGet('gp-_off') || 0; user = jparse(rawGet('gp-_user'), null); lastSync = +rawGet('gp-_last') || 0;
  function flushState() { clearTimeout(saveT); rawSet('gp-_ts', JSON.stringify(ts)); rawSet('gp-_dirty', JSON.stringify(dirty)); }
  function saveState() { clearTimeout(saveT); saveT = setTimeout(flushState, 300); }
  // gp-_owner = account whose data is in this browser. It stays when the session ends; only wipeLocal() removes it.
  function keepUser() { rawSet('gp-_user', JSON.stringify(user)); if (user.id) rawSet('gp-_owner', String(user.id)); }
  function setUser(u) { user = u || null; if (user) keepUser(); else { rawRem('gp-_user'); since = 0; rawSet('gp-_since', '0'); } }

  /* ---- remove everything of the app from this browser (logout, other account) ---- */
  function wipeLocal() {
    applying = true;
    try {
      var ks = [];
      for (var i = 0; i < LS.length; i++) {
        var k = LS.key(i);
        if (k && ((k.indexOf('gp-') === 0 && k !== 'gp-theme' && k !== 'gp-lang' && k !== 'gp-motion' && k !== 'gp-compact' && k !== 'gp-rail' && k !== 'gp-_email' && k !== 'gp-_mode') || /^w-ex-/.test(k))) ks.push(k);
      }
      ks.forEach(function (k) { rawRem(k); });
    } finally { applying = false; }
    ts = {}; dirty = {}; since = 0; user = null;
  }

  /* ---- watch localStorage ---- */
  function mark(k) {
    if (applying || !eligible(k)) return;
    ts[k] = now(); dirty[k] = 1; saveState();
    if (user) schedule(4000);
  }
  Storage.prototype.setItem = function (k, v) { origSet.call(this, k, v); if (this === LS) mark(k); };
  Storage.prototype.removeItem = function (k) { origRem.call(this, k); if (this === LS) mark(k); };

  /* ---- network ---- */
  function api(action, body) {
    return fetch(API + '?action=' + action, {
      method: 'POST', credentials: 'same-origin', cache: 'no-store',
      headers: { 'Content-Type': 'application/json', 'X-GP': '1' },
      body: JSON.stringify(body || {})
    }).then(function (r) {
      var ct = r.headers.get('content-type') || '';
      if (ct.indexOf('json') < 0) { var e0 = new Error('noapi'); e0.code = 'noapi'; e0.status = r.status; throw e0; }
      return r.json().then(function (j) {
        if (!r.ok) { var e1 = new Error(j.error || 'error'); e1.code = j.error || 'error'; e1.status = r.status; e1.msg = j.message; throw e1; }
        return j;
      });
    });
  }

  /* ---- merge rules ---- */
  function isMerge(k) { return k === 'gp-log' || k.indexOf('gp-hist-') === 0; }
  function mergeList(a, b, remoteNewer) {
    var A = jparse(a, []), B = jparse(b, []), by = {};
    if (!Array.isArray(A) || !Array.isArray(B)) return remoteNewer ? b : a;
    A.forEach(function (e) { if (e && e.d) by[e.d] = e; });
    B.forEach(function (e) { if (e && e.d && (!by[e.d] || remoteNewer)) by[e.d] = e; });
    return JSON.stringify(Object.keys(by).sort().map(function (d) { return by[d]; }));
  }
  function applyRemote(changes) {
    var n = 0; applying = true;
    try {
      changes.forEach(function (c) {
        if (!c || !eligible(c.k)) return;
        var local = rawGet(c.k), lts = ts[c.k] || 0, ctsn = +c.ts || 0;
        if (c.del) {
          if (ctsn > lts) { if (local != null) { rawRem(c.k); n++; } ts[c.k] = ctsn; delete dirty[c.k]; }
          return;
        }
        if (local === c.v) { ts[c.k] = Math.max(lts, ctsn); delete dirty[c.k]; return; }
        if (local != null && isMerge(c.k) && dirty[c.k]) {
          rawSet(c.k, mergeList(local, c.v, ctsn > lts)); ts[c.k] = now(); dirty[c.k] = 1; n++; return;
        }
        if (local == null || ctsn >= lts) { rawSet(c.k, c.v); ts[c.k] = ctsn; delete dirty[c.k]; n++; }
      });
    } finally { applying = false; }
    flushState();
    return n;
  }

  /* ---- first load on a new device or another account: the page already carries the user's data ---- */
  (function applyBoot() {
    var boot = window.__GP_BOOT;
    if (!boot || !boot.user || !boot.user.email) return;
    var owner = rawGet('gp-_owner');
    var other = (owner && boot.user.id) ? owner !== String(boot.user.id) : !!(user && user.email !== boot.user.email);
    if (!other && user && since) { user = boot.user; keepUser(); return; }
    if (other) { wipeLocal(); }   // another account was used on this browser: nothing of it stays
    else if (!user) {
      // first login on this browser: keep what is already here (earlier tracking) and send it to the account
      for (var i = 0; i < LS.length; i++) { var lk = LS.key(i); if (eligible(lk)) { if (!ts[lk]) ts[lk] = 1; dirty[lk] = 1; } }
    }
    applying = true;
    try {
      (boot.data || []).forEach(function (r) {
        if (!r || !eligible(r.k) || typeof r.v !== 'string') return;
        var local = rawGet(r.k), rts = +r.ts || 1;
        if (local == null) { rawSet(r.k, r.v); ts[r.k] = rts; }
        else if (local !== r.v && isMerge(r.k) && dirty[r.k]) { rawSet(r.k, mergeList(local, r.v, rts > (ts[r.k] || 0))); ts[r.k] = Date.now(); dirty[r.k] = 1; }
        else if (local !== r.v && rts > (ts[r.k] || 0) && !dirty[r.k]) { rawSet(r.k, r.v); ts[r.k] = rts; }
      });
    } finally { applying = false; }
    user = boot.user; since = +boot.cursor || 0;
    if (boot.now) { offset = boot.now - Date.now(); rawSet('gp-_off', String(offset)); }
    keepUser(); rawSet('gp-_since', String(since)); flushState();
  })();

  /* ---- sync ---- */
  function schedule(ms) { clearTimeout(timer); timer = setTimeout(function () { sync().catch(function () {}); }, ms); }
  function localKeys() { var out = []; try { for (var i = 0; i < LS.length; i++) { var k = LS.key(i); if (eligible(k)) out.push(k); } } catch (e) {} return out; }
  function sync(opts, depth) {
    depth = depth || 0;
    if (!user) return Promise.resolve(0);
    if (busy) return Promise.resolve(0);
    busy = true; lastErr = null; emit('syncing');
    var keys = Object.keys(dirty).filter(eligible);
    if (opts && opts.full) localKeys().forEach(function (k) { if (keys.indexOf(k) < 0) keys.push(k); });
    keys = keys.slice(0, 800);
    var changes = keys.map(function (k) { var v = rawGet(k); return { k: k, v: v, ts: ts[k] || 1, del: v == null ? 1 : 0 }; });
    return api('sync', { since: since, changes: changes }).then(function (j) {
      if (typeof j.now === 'number') { offset = j.now - Date.now(); rawSet('gp-_off', String(offset)); }
      var applied = applyRemote(j.changes || []);
      var acc = {}; (j.accepted || []).forEach(function (k) { acc[k] = 1; });
      changes.forEach(function (c) { if (acc[c.k] && dirty[c.k] && ts[c.k] === c.ts) delete dirty[c.k]; });
      since = +j.cursor || since; rawSet('gp-_since', String(since));
      lastSync = Date.now(); rawSet('gp-_last', String(lastSync)); flushState();
      busy = false; apiOk = true; emit('ok', applied);
      if (j.more) return sync(null, depth).then(function (m) { return applied + m; });
      // changes the server refused because another device edited the same key first are retried now (after merging)
      if (Object.keys(dirty).length && depth < 2) return sync(null, depth + 1).then(function (m) { return applied + m; });
      return applied;
    }).catch(function (e) {
      busy = false; lastErr = e;
      if (e && e.status === 401) { setUser(null); clearCaches().then(reloadToLogin); }
      emit('err', e); throw e;
    });
  }

  function reloadToLogin() {
    try { var last = +sessionStorage.getItem('gp-_rl') || 0; if (Date.now() - last < 8000) return; sessionStorage.setItem('gp-_rl', String(Date.now())); } catch (e) {}
    location.reload();
  }
  function init() {
    return api('me', {}).then(function (j) {
      apiOk = true; setUser(j.user); emit('me');
      if (!user) { clearCaches().then(reloadToLogin); return; }
      schedule(1200);
    }).catch(function (e) {
      apiOk = (e && e.code === 'noapi') ? false : (e && e.status ? true : null);
      emit('me');
    });
  }
  function afterAuth(j) { setUser(j.user); return sync({ full: true }).then(function (n) { return { user: user, applied: n }; }); }

  function whenIdle(ms) {   // wait for a sync that is already running
    return new Promise(function (res) { var t0 = Date.now(); (function chk() { if (!busy || Date.now() - t0 > ms) res(); else setTimeout(chk, 100); })(); });
  }
  function clearCaches() {
    if (!window.caches) return Promise.resolve();
    return caches.keys().then(function (ks) { return Promise.all(ks.map(function (k) { return caches.delete(k); })); }).catch(function () {});
  }
  function leave() {   // wipe this browser, then back to the gate (login page)
    wipeLocal();
    var done = false, go = function () { if (!done) { done = true; location.replace('./'); } };
    clearCaches().then(go); setTimeout(go, 1500);
  }
  window.GPSync = {
    init: init,
    // Pushes unsynced changes first. Without force it refuses to log out if some could not be sent (e.g. offline).
    logout: function (force) {
      var pending = whenIdle(10000).then(function () { return Object.keys(dirty).length ? sync().catch(function () {}) : null; });
      return pending.then(function () {
        if (!force && Object.keys(dirty).length) { var e = new Error('unsynced'); e.code = 'unsynced'; e.count = Object.keys(dirty).length; throw e; }
        return api('logout', {}).catch(function () {
          var e2 = new Error('logout_failed'); e2.code = 'logout_failed';
          e2.msg = 'Logout nahi hua: server tak pahunch nahi paye. Internet aane par dobara Logout dabayein.';
          throw e2;
        });
      }).then(leave);
    },
    setPin: function (pin, proof) { return api('set_pin', Object.assign({ pin: pin }, proof || {})).then(function (j) { if (user) { user.has_pin = true; rawSet('gp-_user', JSON.stringify(user)); } emit('me'); return j; }); },
    removePin: function (proof) { return api('remove_pin', proof || {}).then(function (j) { if (user) { user.has_pin = false; rawSet('gp-_user', JSON.stringify(user)); } emit('me'); return j; }); },
    changeEmail: function (email, password) { return api('change_email', { email: email, password: password }).then(function (j) { if (user) { user.email = j.email; rawSet('gp-_user', JSON.stringify(user)); } rawSet('gp-_email', j.email); emit('me'); return j; }); },
    changePassword: function (oldPw, newPw) { return api('change_password', { old: oldPw, 'new': newPw }); },
    deleteAccount: function (password) { return api('delete_account', { password: password }).then(leave); },
    refreshMe: function () { return api('me', {}).then(function (j) { if (j.user) { setUser(j.user); rawSet('gp-_email', j.user.email); } emit('me'); return j.user; }); },
    sync: function () { return sync(); },
    on: function (f) { listeners.push(f); },
    status: function () { return { apiOk: apiOk, user: user, lastSync: lastSync, dirty: Object.keys(dirty).length, busy: busy, error: lastErr }; }
  };

  /* ---- automatic triggers ---- */
  document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'visible' && user) schedule(800); });
  window.addEventListener('online', function () { if (user) schedule(500); });
  setInterval(function () { if (user && document.visibilityState === 'visible' && (Object.keys(dirty).length || Date.now() - lastSync > 5 * 60 * 1000)) sync().catch(function () {}); }, 60000);
  window.addEventListener('pagehide', flushState);
  var booted = false;
  function boot() { if (booted) return; booted = true; init(); }
  document.addEventListener('DOMContentLoaded', boot);
  if (document.readyState !== 'loading') boot();
})();
