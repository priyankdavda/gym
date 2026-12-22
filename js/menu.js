/* Menu (top right): language, theme, PIN / password / email, sync, logout, delete account.
   Account changes call the server directly (no dependence on other scripts), show a success screen + message,
   and show the server's own reason (with its code) when something is refused. */
(function () {
  'use strict';
  var GP = window.GP, S = window.GPSync;
  if (!GP) return;
  var $ = GP.$, menu = $('#menu'); if (!menu) return;
  function T(s) { return window.T ? window.T(s) : s; }
  var VIEWS = ['#mn-main', '#mn-ok', '#mn-f-pin', '#mn-f-pw', '#mn-f-email'], forceLogout = false, ovr = {};

  /* ---------- tiny API client ---------- */
  function call(action, body) {
    return fetch('api/api.php?action=' + action, { method: 'POST', credentials: 'same-origin', cache: 'no-store', headers: { 'Content-Type': 'application/json', 'X-GP': '1' }, body: JSON.stringify(body || {}) })
      .then(function (r) {
        return r.text().then(function (txt) {
          var j = null; try { j = JSON.parse(txt); } catch (e) {}
          if (!j) { var e1 = new Error('badreply'); e1.code = 'badreply'; e1.status = r.status; throw e1; }
          if (!r.ok) { var e2 = new Error(j.error || 'error'); e2.code = j.error || 'error'; e2.status = r.status; e2.msg = j.message; throw e2; }
          return j;
        });
      });
  }
  function errText(e) {
    if (!e) return T('Kuch gadbad hui.');
    if (e.code === 'unsynced') return T('Kuch badlav abhi server tak nahi pahunche (internet?). Phir bhi logout karna hai to "Logout" dobara dabayein, ye badlav is device se hat jayenge.');
    if (e.code === 'badreply') return T('Server ne sahi jawab nahi diya') + ' (' + (e.status || '?') + ')';
    if (e.code === 'auth' || e.status === 401 && e.code === 'auth') return T('Pehle login karein.');
    if (e instanceof TypeError || e.message === 'Failed to fetch') return T('Internet ya server nahi mil raha.');
    return T(e.msg || 'Kuch gadbad hui. Dobara try karein.');
  }
  function errCode(e) { return e && e.code && e.code !== 'badreply' ? e.code + (e.status ? ' · ' + e.status : '') : ''; }

  /* ---------- messages ---------- */
  var snackT = null;
  function snack(text, kind, sub) {
    var el = $('#snack'); if (!el) return;
    el.className = 'snack' + (kind === 'bad' ? ' bad' : '');
    el.innerHTML = '<span class="si" aria-hidden="true">' + (kind === 'bad' ? '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 7v6M12 17h.01"/></svg>' : '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>') + '</span><span class="stx"></span><button type="button" aria-label="Band karein">✕</button>';
    el.querySelector('.stx').textContent = text;
    if (sub) { var sm = document.createElement('small'); sm.textContent = sub; el.querySelector('.stx').appendChild(sm); }
    el.querySelector('button').onclick = function () { el.hidden = true; };
    el.hidden = false; clearTimeout(snackT); snackT = setTimeout(function () { el.hidden = true; }, kind === 'bad' ? 7000 : 4500);
    try { if (kind !== 'bad' && navigator.vibrate) navigator.vibrate(18); } catch (e) {}
  }
  GP.snack = snack;
  function say(id, t, bad, code) {
    var m = $(id); if (!m) return; m.textContent = t || ''; m.classList.toggle('bad', !!bad);
    if (bad && code) { var s = document.createElement('small'); s.textContent = code; m.appendChild(s); }
    if (bad && t) { var f = m.closest('form'); if (f) { f.classList.remove('shake'); void f.offsetWidth; f.classList.add('shake'); } }
  }
  function fail(id, e) { var t = errText(e); say(id, t, true, errCode(e)); snack(t, 'bad', errCode(e)); }
  function done(title, sub) {
    $('#mn-ok-t').textContent = T(title); $('#mn-ok-s').textContent = T(sub);
    view('#mn-ok'); snack(T(title), 'ok'); render();
  }

  /* ---------- state ---------- */
  function user() { var s = S ? S.status() : {}; return Object.assign({}, (window.__GP_BOOT && window.__GP_BOOT.user) || {}, s.user || {}, ovr); }
  function refresh(patch) { Object.assign(ovr, patch || {}); if (S && S.refreshMe) S.refreshMe().then(function () { ovr = {}; render(); }, function () {}); render(); }
  function ago(ms) { if (!ms) return T('abhi tak nahi'); var s = Math.round((Date.now() - ms) / 1000); if (s < 60) return T('abhi'); if (s < 3600) return T(Math.round(s / 60) + ' min pehle'); if (s < 86400) return T(Math.round(s / 3600) + ' ghante pehle'); return T(Math.round(s / 86400) + ' din pehle'); }
  function lastSync(st) { return T('Aakhri sync:').replace(/\s*$/, ' ') + ago(st.lastSync); }
  function view(sel) {
    VIEWS.forEach(function (v) { var el = $(v); if (el) el.hidden = v !== sel; });
    ['#mn-msg', '#mn-pin-msg', '#mn-pw-msg', '#mn-em-msg'].forEach(function (m) { say(m, ''); });
    var f = $(sel + ' input'); if (f && /^#mn-f-/.test(sel)) setTimeout(function () { f.focus(); }, 60);
    $('.mn-body', menu).scrollTop = 0;
  }
  function render() {
    var u = user(), s = S ? S.status() : {}, em = u.email || '';
    var ini = (em.charAt(0) || 'G').toUpperCase();
    $('#mn-av').textContent = ini; if ($('#ab-av')) $('#ab-av').textContent = ini;
    $('#mn-email').textContent = em;
    $('#mn-last').textContent = lastSync(s) + (s.dirty ? ' · ' + s.dirty + ' ' + T('badlav baaki') : '');
    $('#mn-pin-t').textContent = T(u.has_pin ? 'PIN badlein' : 'PIN set karein');
    $('#mn-pin-s').textContent = T(u.has_pin ? 'PIN set hai: sirf PIN se login hota hai' : 'Sirf PIN se login, email nahi chahiye');
    $('#mn-pin-h').textContent = T(u.has_pin ? 'PIN badlein' : 'PIN set karein');
    $('#mn-pin-off').hidden = !u.has_pin;
    $('#mn-sync-s').textContent = s.busy ? T('Sync ho raha hai...') : lastSync(s);
  }

  /* ---------- open / close (shares the Back button with other overlays) ---------- */
  var isOpen = false;
  function open() {
    if (isOpen) return;
    isOpen = true; render(); view('#mn-main'); menu.hidden = false; document.body.classList.add('nosroll');
    GP.openOv('menu', function () { isOpen = false; menu.hidden = true; document.body.classList.remove('nosroll'); });
  }
  function close(after) {
    if (!isOpen) { if (after) after(); return; }
    GP.closeOv('menu');
    if (after) setTimeout(after, 160);
  }
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if (t.closest('#menu-open, [data-open-menu]')) { open(); return; }
    if (t.closest('[data-menu-close]')) { close(); return; }
    if ((b = t.closest('[data-mn-go]'))) { var spec = b.getAttribute('data-mn-go'); close(function () { if (GP.goto) GP.goto(spec); }); return; }
    if ((b = t.closest('.eye'))) { var i = b.parentNode.querySelector('input'); if (i) { i.type = i.type === 'password' ? 'text' : 'password'; b.setAttribute('aria-pressed', i.type === 'text' ? 'true' : 'false'); } return; }
    if ((b = t.closest('[data-mn]'))) {
      var k = b.getAttribute('data-mn');
      if (k === 'main') view('#mn-main');
      else if (k === 'pin') { ['#mn-pin-new', '#mn-pin-new2', '#mn-pin-cur'].forEach(function (x) { $(x).value = ''; }); view('#mn-f-pin'); }
      else if (k === 'pw') { $('#mn-pw-old').value = ''; $('#mn-pw-new').value = ''; $('#mn-pw-bar').style.width = '0'; view('#mn-f-pw'); }
      else if (k === 'email') { $('#mn-em-new').value = ''; $('#mn-em-pw').value = ''; view('#mn-f-email'); }
      else if (k === 'sync') {
        say('#mn-msg', T('Sync ho raha hai...'));
        (S ? S.sync() : Promise.resolve(0)).then(function (n) { var t2 = n > 0 ? n + ' ' + T('badlav server se aaye.') : T('Sab sync hai.'); say('#mn-msg', t2); snack(t2, 'ok'); }).catch(function (er) { fail('#mn-msg', er); }).then(render);
      }
    }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen) close(); });
  if (S && S.on) S.on(function () { if (isOpen) render(); else { var a = $('#ab-av'), em = user().email; if (a && em) a.textContent = em.charAt(0).toUpperCase(); } });
  window.addEventListener('gp-lang', function () {
    if (isOpen) render();
    var act = document.querySelector('.panel-tab.active'), sp = act && document.querySelector('#bnav [data-go="' + act.id + '"] span');   // keep the tab title in the chosen language
    document.title = act && sp && act.id !== 'overview' ? 'Gym Plan · ' + sp.textContent : T('Gym Plan 6 Din');
  });

  /* ---------- show/hide buttons on every password-type field of the menu ---------- */
  Array.prototype.forEach.call(menu.querySelectorAll('.pwbox input[type="password"]'), function (i) {
    var b = document.createElement('button'); b.type = 'button'; b.className = 'eye'; b.setAttribute('aria-label', 'Dikhayein'); b.setAttribute('aria-pressed', 'false');
    b.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    i.parentNode.appendChild(b);
  });

  /* ---------- PIN: set / change (confirm with current PIN or password) ---------- */
  function pinProblem(p) {
    if (!/^\d{6,8}$/.test(p)) return 'PIN 6 se 8 ank ka hona chahiye (sirf ank).';
    if (/^(\d)\1+$/.test(p)) return 'PIN mein sabhi ank ek jaise na rakhein.';
    var up = true, down = true; for (var i = 1; i < p.length; i++) { var d = +p[i] - +p[i - 1]; up = up && d === 1; down = down && d === -1; }
    if (up || down) return 'PIN 1234 ya 4321 jaisa seedha na rakhein.';
    return null;
  }
  function withProof(action, extra, cur, hasPin) {
    var asPin = hasPin && /^\d{4,8}$/.test(cur);
    var first = Object.assign({}, extra, asPin ? { current_pin: cur } : { password: cur });
    return call(action, first).catch(function (er) {
      if (asPin && er && er.code === 'bad_login') return call(action, Object.assign({}, extra, { password: cur }));   // the digits were the password
      throw er;
    });
  }
  $('#mn-f-pin').addEventListener('submit', function (e) {
    e.preventDefault();
    var p1 = $('#mn-pin-new').value.trim(), p2 = $('#mn-pin-new2').value.trim(), cur = $('#mn-pin-cur').value, u = user(), id = '#mn-pin-msg', btn = $('#mn-pin-save');
    var why = pinProblem(p1); if (why) { say(id, T(why), true); return; }
    if (p1 !== p2) { say(id, T('Dono PIN same nahi hain.'), true); return; }
    if (!cur) { say(id, T(u.has_pin ? 'Abhi ka PIN ya password daalein.' : 'Apna password daalein.'), true); return; }
    btn.disabled = true; say(id, T('Ek second...'));
    withProof('set_pin', { pin: p1 }, cur, u.has_pin).then(function () {
      btn.disabled = false; refresh({ has_pin: true });
      done(u.has_pin ? 'PIN badal gaya' : 'PIN set ho gaya', 'Ab login page par sirf is PIN se login ho jayega.');
    }).catch(function (er) { btn.disabled = false; fail(id, er && er.code === 'bad_login' ? { code: er.code, status: er.status, msg: 'Abhi ka PIN ya password galat hai.' } : er); });
  });
  $('#mn-pin-off').addEventListener('click', function () {
    var cur = $('#mn-pin-cur').value, id = '#mn-pin-msg';
    if (!cur) { say(id, T('PIN hatane ke liye abhi ka PIN ya password daalein.'), true); $('#mn-pin-cur').focus(); return; }
    withProof('remove_pin', {}, cur, true).then(function () { refresh({ has_pin: false }); done('PIN hata diya', 'Ab email aur password se login karein.'); })
      .catch(function (er) { fail(id, er && er.code === 'bad_login' ? { code: er.code, status: er.status, msg: 'Abhi ka PIN ya password galat hai.' } : er); });
  });

  /* ---------- password ---------- */
  $('#mn-pw-new').addEventListener('input', function () {
    var v = this.value, sc = Math.min(4, (v.length >= 8) + (v.length >= 12) + (/[A-Z]/.test(v) && /[a-z]/.test(v)) + (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)));
    $('#mn-pw-bar').style.width = (v ? 12 + sc * 22 : 0) + '%';
  });
  $('#mn-f-pw').addEventListener('submit', function (e) {
    e.preventDefault();
    var o = $('#mn-pw-old').value, n = $('#mn-pw-new').value, id = '#mn-pw-msg', btn = this.querySelector('[type=submit]');
    if (!o || !n) { say(id, T('Dono password daalein.'), true); return; }
    if (n.length < 8) { say(id, T('Naya password kam se kam 8 akshar ka rakhein.'), true); return; }
    if (n === o) { say(id, T('Naya password purane se alag rakhein.'), true); return; }
    btn.disabled = true; say(id, T('Ek second...'));
    call('change_password', { old: o, 'new': n }).then(function () { btn.disabled = false; done('Password badal gaya', 'Ab agli baar naye password se login karein. Doosre devices par dobara login karna padega.'); })
      .catch(function (er) { btn.disabled = false; fail(id, er); });
  });

  /* ---------- email ---------- */
  $('#mn-f-email').addEventListener('submit', function (e) {
    e.preventDefault();
    var em = $('#mn-em-new').value.trim(), pw = $('#mn-em-pw').value, id = '#mn-em-msg', btn = this.querySelector('[type=submit]');
    if (!em || !pw) { say(id, T('Naya email aur password daalein.'), true); return; }
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em)) { say(id, T('Email sahi nahi lag raha.'), true); return; }
    btn.disabled = true; say(id, T('Ek second...'));
    call('change_email', { email: em, password: pw }).then(function (j) {
      btn.disabled = false; try { localStorage.setItem('gp-_email', j.email); } catch (x) {}
      refresh({ email: j.email }); done('Email badal gaya', j.email);
    }).catch(function (er) { btn.disabled = false; fail(id, er); });
  });

  /* ---------- logout and delete ---------- */
  $('#mn-logout').addEventListener('click', function () {
    say('#mn-msg', T('Logout ho raha hai...'));
    var run = S ? S.logout(forceLogout) : call('logout').then(function () { location.replace('./'); });
    run.catch(function (e) { if (e && e.code === 'unsynced') forceLogout = true; fail('#mn-msg', e); });
  });
  $('#mn-del-go').addEventListener('click', function () {
    var pw = $('#mn-del-pw').value; if (!pw) { say('#mn-msg', T('Password daalein.'), true); return; }
    (S ? S.deleteAccount(pw) : call('delete_account', { password: pw }).then(function () { location.replace('./'); })).catch(function (e) { fail('#mn-msg', e); });
  });

  setTimeout(function () {
    try {
      var u = user(); if (u.email && u.has_pin === false) {
        var last = +localStorage.getItem('gp-_pinhint') || 0;
        if (Date.now() - last > 3 * 864e5) { localStorage.setItem('gp-_pinhint', String(Date.now())); snack(T('PIN set karke agli baar sirf PIN se login karein. Menu > PIN set karein.'), 'ok'); }
      }
    } catch (e) {}
  }, 2500);
  render();
})();
