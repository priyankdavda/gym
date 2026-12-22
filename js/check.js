/* System check (Track tab): one tap checks the things that depend on your server and phone, and gives a short report to copy.
   It is safe to run: it only writes one temporary key (removed again) and never shows passwords. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, run = $('#sc-run'), out = $('#sc-out'), copyBtn = $('#sc-copy'), sum = $('#sc-sum');
  if (!run) return;

  var jsErrors = [], cspHits = 0;
  window.addEventListener('error', function (e) { jsErrors.push(String(e.message || 'error').slice(0, 80)); });
  window.addEventListener('unhandledrejection', function (e) { jsErrors.push(String((e.reason && e.reason.message) || e.reason || 'promise').slice(0, 80)); });
  document.addEventListener('securitypolicyviolation', function () { cspHits++; });

  function post(action, body) {
    var t0 = Date.now();
    return fetch('api/api.php?action=' + action, { method: 'POST', credentials: 'same-origin', cache: 'no-store', headers: { 'Content-Type': 'application/json', 'X-GP': '1' }, body: JSON.stringify(body || {}) })
      .then(function (r) { return r.json().then(function (j) { j.__status = r.status; j.__ms = Date.now() - t0; return j; }); });
  }
  function mask(e) { var p = String(e || '').split('@'); return p.length === 2 ? p[0].charAt(0) + '***@' + p[1] : '?'; }
  function wait(ms) { return new Promise(function (r) { setTimeout(r, ms); }); }
  function L(t) { return window.T ? window.T(t) : t; }   // the details are written in the language chosen now

  var CHECKS = [
    ['Login session', function () {
      return post('me').then(function (j) { return j.user ? [true, mask(j.user.email) + (j.user.has_pin ? L(', PIN set') : L(', PIN nahi')) + ' (' + j.__ms + ' ms)'] : [false, L('session nahi mila')]; });
    }],
    ['Server (PHP + MySQL)', function () {
      return fetch('api/api.php?action=health', { cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (j) {
        var tbl = j.tables ? Object.keys(j.tables).filter(function (k) { return j.tables[k]; }).length : 0;
        return [!!j.ok, 'PHP ' + j.php + ', https ' + (j.https ? L('haan') : L('NAHI')) + ', db ' + j.db + ', tables ' + tbl + '/4, PIN columns ' + (j.pin_columns ? L('haan') : L('NAHI'))];
      });
    }],
    ['Browser storage', function () {
      try { localStorage.setItem('gp-_selfcheck', '1'); var v = localStorage.getItem('gp-_selfcheck'); localStorage.removeItem('gp-_selfcheck'); return [v === '1', L('likh/padh sakte hain')]; } catch (e) { return [false, L('localStorage band hai (private mode?)')]; }
    }],
    ['Cloud sync (server tak aana-jaana)', function () {
      var key = 'gp-selfcheck-tmp', val = 'ok-' + Date.now();
      if (!window.GPSync) return [false, L('sync script nahi chali')];
      var t0 = Date.now();
      localStorage.setItem(key, val);
      return GPSync.sync().then(function () { return post('sync', { since: 0, changes: [] }); }).then(function (j) {
        var row = (j.changes || []).filter(function (c) { return c.k === key; })[0];
        var onServer = !!row && row.v === val && !row.del;
        var skew = typeof j.now === 'number' ? Math.round((j.now - Date.now()) / 1000) : null;
        localStorage.removeItem(key);
        return GPSync.sync().then(function () { return post('sync', { since: 0, changes: [] }); }).then(function (j2) {
          var row2 = (j2.changes || []).filter(function (c) { return c.k === key; })[0];
          var gone = !row2 || !!row2.del;
          return [onServer && gone, (onServer ? L('server par pahunch gaya') : L('server par NAHI pahuncha')) + L(', hat bhi gaya: ') + (gone ? L('haan') : L('NAHI')) + ', ' + (Date.now() - t0) + ' ms' + (skew !== null ? L(', phone-server samay ka farq ') + skew + ' sec' : '') + (skew !== null && Math.abs(skew) > 120 ? L(' (PHONE KI GHADI GALAT HAI)') : '')];
        });
      });
    }],
    ['Light / Dark theme', function () {
      var root = document.documentElement, prev = root.getAttribute('data-theme'), bgs = {};
      ['dark', 'light'].forEach(function (t) { root.setAttribute('data-theme', t); bgs[t] = getComputedStyle(document.body).backgroundColor; });
      if (prev) root.setAttribute('data-theme', prev); else root.removeAttribute('data-theme');
      var btn = document.querySelector('#menu [data-theme-set]');
      var lum = function (c) { var m = String(c).match(/\d+/g) || [255, 255, 255]; return (+m[0] + +m[1] + +m[2]) / 3; };
      return [lum(bgs.dark) < 40 && lum(bgs.light) > 200 && !!btn, 'dark ' + bgs.dark + ', light ' + bgs.light + ', buttons ' + (btn ? L('hain') : L('NAHI'))];
    }],
    ['Menu, bhasha aur PIN login', function () {
      var m = document.querySelector('#menu'), langs = document.querySelectorAll('#menu [data-lang]').length, btn = document.querySelector('#menu-open');
      return post('me').then(function (j) {
        return [!!m && !!btn && langs === 3 && !!window.GPI && !!document.querySelector('#mn-logout'), 'menu ' + (m && btn ? L('hai') : L('NAHI')) + L(', bhasha ') + langs + '/3' + L(' (abhi: ') + (window.GPI ? GPI.get() : '?') + '), logout button ' + (document.querySelector('#mn-logout') ? L('hai') : L('NAHI')) + ', PIN ' + (j.user && j.user.has_pin ? L('set hai') : L('set nahi hai'))];
      });
    }],
    ['Naye features (plan badlo, muscle focus, din ka record)', function () {
      var qn = document.querySelectorAll('#d-qa button').length, okQa = qn >= 6, sheets = ['plansheet', 'dayrec', 'focus', 'wsheet'].every(function (id) { return !!document.getElementById(id); });
      var fns = !!(GP.workout && GP.workout.openList && GP.openFocus && GP.plan && GP.plan.setAlt && GP.plan.addMiss), swipe = !!document.getElementById('wm-stage'), big = !!document.getElementById('wm-go');
      var n = 0; try { n = JSON.parse(document.getElementById('plan-data').textContent).ex.length; } catch (e) {}
      return [okQa && sheets && fns && swipe && big && n >= 60, 'quick actions ' + (okQa ? qn : L('KAM')) + ', screens ' + (sheets ? L('hain') : L('NAHI')) + ', swipe ' + (swipe ? L('haan') : L('NAHI')) + ', Set done button ' + (big ? L('haan') : L('NAHI')) + ', exercises ' + n];
    }],
    ['Saare tabs', function () {
      var ids = ['overview', 'din-a', 'din-b', 'din-c', 'muscle', 'diet', 'track', 'advanced'], cur = (document.querySelector('.panel-tab.active') || {}).id || 'track', bad = [];
      ids.forEach(function (id) { GP.show(id, false, false); var a = document.querySelector('.panel-tab.active'); if (!a || a.id !== id || a.innerText.length < 150) bad.push(id); });
      GP.show(cur, false, false);
      return [!bad.length, bad.length ? L('khali/band: ') + bad.join(', ') : ids.length + L(' mein se ') + ids.length + L(' khulte hain')];
    }],
    ['Dashboard', function () {
      var t = document.querySelectorAll('#d-stats .dtile').length, w = document.querySelectorAll('#d-week .dday').length, p = document.querySelectorAll('#d-profile div').length;
      return [t === 6 && w === 7 && p >= 7, 'tiles ' + t + '/6' + L(', hafte ke din ') + w + '/7' + L(', details ') + p];
    }],
    ['Exercises aur photos', function () {
      var n = document.querySelectorAll('.ex').length;
      return Promise.all(['img/Leg_Press_0.jpg', 'mus/body_front.svg', 'icons/icon-192.png'].map(function (u) { return fetch(u, { method: 'HEAD', cache: 'no-store' }).then(function (r) { return r.ok; }).catch(function () { return false; }); }))
        .then(function (r) { return [n >= 60 && r.every(Boolean), n + ' exercise cards, photo/diagram/icon ' + r.map(function (x) { return x ? 'ok' : L('NAHI'); }).join('/')]; });
    }],
    ['Offline mode (service worker)', function () {
      if (!('serviceWorker' in navigator)) return [false, L('browser support nahi')];
      return navigator.serviceWorker.getRegistrations().then(function (regs) {
        return (window.caches ? caches.keys() : Promise.resolve([])).then(function (ks) { return [regs.length > 0 && ks.length > 0, regs.length ? 'registered, cache: ' + ks.join(', ') : L('register nahi hua (https chahiye)')]; });
      });
    }],
    ['Screen on rakhna (Wake Lock)', function () {
      if (!('wakeLock' in navigator)) return [false, L('is phone/browser mein nahi hai (screen khud lock ho sakti hai)')];
      return navigator.wakeLock.request('screen').then(function (s) { return s.release().then(function () { return [true, L('chal raha hai')]; }); }).catch(function (e) { return [false, L('mana kiya: ') + (e && e.name)]; });
    }],
    ['Rest timer ki awaaz / vibration', function () {
      var a = !!(window.AudioContext || window.webkitAudioContext), v = 'vibrate' in navigator;
      return [a, 'beep ' + (a ? L('haan') : L('NAHI')) + ', vibration ' + (v ? L('haan') : L('nahi (iPhone par nahi hota)'))];
    }],
    ['Page errors', function () {
      return [!jsErrors.length && !cspHits, 'JS error ' + jsErrors.length + (jsErrors.length ? ' (' + jsErrors.slice(0, 2).join(' | ') + ')' : '') + L(', security-policy rok ') + cspHits];
    }]
  ];

  var report = '';
  function row(ok, name, detail) { return '<li class="' + (ok ? 'ok' : 'bad') + '"><b>' + (ok ? '✓' : '✗') + '</b><span><strong>' + name + '</strong><small>' + String(detail).replace(/[&<>]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]; }) + '</small></span></li>'; }

  function runAll() {
    run.disabled = true; run.textContent = L('Check ho raha hai...'); out.innerHTML = ''; copyBtn.hidden = true; sum.textContent = '';
    var lines = [], pass = 0, i = 0;
    function next() {
      if (i >= CHECKS.length) {
        var head = pass + ' / ' + CHECKS.length + L(' theek');
        sum.textContent = head; sum.className = 'scsum ' + (pass === CHECKS.length ? 'ok' : 'bad');
        report = 'Gym Plan system check, ' + new Date().toISOString().slice(0, 16).replace('T', ' ') + ' UTC\n' + head + '\n' + lines.join('\n') + '\nBrowser: ' + navigator.userAgent.slice(0, 120);
        copyBtn.hidden = false; run.disabled = false; run.textContent = L('Dobara check karein');
        return;
      }
      var c = CHECKS[i++], name = L(c[0]);
      Promise.resolve().then(c[1]).then(function (r) { return r; }, function (e) { return [false, 'error: ' + (e && e.message || e)]; }).then(function (r) {
        if (r[0]) pass++;
        lines.push((r[0] ? 'OK   ' : 'FAIL ') + name + ' - ' + r[1]);
        out.insertAdjacentHTML('beforeend', row(r[0], name, r[1]));
        return wait(60);
      }).then(next);
    }
    next();
  }
  run.addEventListener('click', runAll);
  copyBtn.addEventListener('click', function () {
    function fallback() { var ta = document.createElement('textarea'); ta.value = report; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); var ok = false; try { ok = document.execCommand('copy'); } catch (e) {} ta.remove(); copyBtn.textContent = ok ? L('Copy ho gaya') : L('Copy nahi hua, screen se likh kar bhejein'); }
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(report).then(function () { copyBtn.textContent = L('Copy ho gaya'); }, fallback); else fallback();
  });
})();
