/* Login page only (nothing of the plan is loaded here): PIN only (keypad), Email + password, or a new account. */
(function () {
  'use strict';
  var API = 'api/api.php';
  function $(s) { return document.querySelector(s); }
  function lget(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function lset(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  function T(s) { return window.T ? window.T(s) : s; }
  var cfg = { register: false, code: false };
  try { cfg = JSON.parse($('#login-cfg').textContent); } catch (e) {}

  /* ---- theme: Auto (follows the phone) / Light / Dark ---- */
  var root = document.documentElement, mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  function applyTheme(t) {
    if (t !== 'light' && t !== 'dark') t = 'auto';
    if (t === 'auto') root.removeAttribute('data-theme'); else root.setAttribute('data-theme', t);
    Array.prototype.forEach.call(document.querySelectorAll('[data-theme-set]'), function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-theme-set') === t ? 'true' : 'false'); });
    var m = document.querySelector('meta[name="theme-color"]'); if (m) m.setAttribute('content', (t === 'dark' || (t === 'auto' && mq && mq.matches)) ? '#0a0a0a' : '#f7f6f4');
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-theme-set]'); if (!b) return;
    var t = b.getAttribute('data-theme-set');
    try { if (t === 'auto') localStorage.removeItem('gp-theme'); else localStorage.setItem('gp-theme', t); } catch (x) {}
    applyTheme(t);
  });
  if (mq && mq.addEventListener) mq.addEventListener('change', function () { applyTheme(lget('gp-theme')); });
  applyTheme(lget('gp-theme'));

  var mode = 'pin', form = $('#l-form'), pinBox = $('#l-pin-box'), msg = $('#l-msg'), btn = $('#l-submit'), pin = '', busy = false;
  var dots = $('#l-dots'), MAXP = 8, MINP = 4;

  function setLabel() { var bt = btn.querySelector('.bt'); if (bt) bt.textContent = T(mode === 'reg' ? 'Account banayein' : 'Login'); }
  function say(t, bad) { msg.textContent = t ? T(t) : ''; msg.classList.toggle('bad', !!bad); }
  function drawDots() {
    var n = Math.max(6, pin.length), h = '';
    for (var i = 0; i < n; i++) h += '<i' + (i < pin.length ? ' class="on"' : '') + '></i>';
    dots.innerHTML = h;
  }
  function setMode(m) {
    mode = m;
    Array.prototype.forEach.call(document.querySelectorAll('#l-modes [data-m]'), function (b) { b.classList.toggle('on', b.getAttribute('data-m') === m); });
    pinBox.hidden = m !== 'pin'; form.hidden = m === 'pin';
    var code = $('#l-code-row'); if (code) code.hidden = m !== 'reg';
    $('#l-pass').autocomplete = m === 'reg' ? 'new-password' : 'current-password';
    setLabel();
    $('#l-hint').hidden = m !== 'pin';
    say(''); $('#l-pwlink').hidden = true;
    if (m !== 'pin') { var f = $('#l-email').value ? $('#l-pass') : $('#l-email'); if (f) f.focus(); }
  }

  function request(action, body) {
    return fetch(API + '?action=' + action, { method: 'POST', credentials: 'same-origin', cache: 'no-store', headers: { 'Content-Type': 'application/json', 'X-GP': '1' }, body: JSON.stringify(body) })
      .then(function (r) {
        var ct = r.headers.get('content-type') || '';
        if (ct.indexOf('json') < 0) throw { text: 'Server abhi jawab nahi de raha. Thodi der baad try karein.' };
        return r.json().then(function (j) { if (!r.ok) throw { text: j.message || 'Kuch gadbad hui.', code: j.error }; return j; });
      });
  }
  function done() { say('Ho gaya...'); location.replace('./'); }
  function fail(err) {
    var noPin = err && err.code === 'bad_pin';
    say(noPin ? 'PIN galat hai, ya is account mein PIN abhi set nahi hai. Pehli baar Password se login karke Menu mein PIN set karein.' : ((err && err.text) || 'Internet ya server nahi mil raha.'), true);
    $('#l-pwlink').hidden = !noPin; busy = false; btn.disabled = false;
  }

  /* ---- PIN keypad ---- */
  function pinGo() {
    if (busy) return;
    if (pin.length < MINP) { say('PIN poora daalein.', true); return; }
    busy = true; say('Ek second...');
    request('login_pin', { pin: pin }).then(function () { lset('gp-_mode', 'pin'); done(); }).catch(function (err) {
      dots.classList.remove('shake'); void dots.offsetWidth; dots.classList.add('shake');
      pin = ''; drawDots(); fail(err);
    });
  }
  function pinKey(k) {
    if (busy) return;
    if (k === 'go') { pinGo(); return; }
    say('');
    if (k === 'del') pin = pin.slice(0, -1); else if (/^\d$/.test(k) && pin.length < MAXP) pin += k;
    drawDots();
  }
  $('#l-keys').addEventListener('click', function (e) { var b = e.target.closest('[data-k]'); if (b) pinKey(b.getAttribute('data-k')); });
  document.addEventListener('keydown', function (e) {
    if (mode !== 'pin' || e.ctrlKey || e.metaKey || e.altKey) return;
    var t = e.target; if (t && /^(INPUT|TEXTAREA|SELECT)$/.test(t.nodeName) && t.id !== 'l-pin') return;
    if (/^\d$/.test(e.key)) { pinKey(e.key); e.preventDefault(); }
    else if (e.key === 'Backspace') { pinKey('del'); e.preventDefault(); }
    else if (e.key === 'Enter') { pinKey('go'); e.preventDefault(); }
  });

  /* ---- email + password / new account ---- */
  var saved = lget('gp-_email'); if (saved) $('#l-email').value = saved;
  $('#l-gopw').addEventListener('click', function () { setMode('pw'); });
  $('#l-eye').addEventListener('click', function () { var i = $('#l-pass'); i.type = i.type === 'password' ? 'text' : 'password'; });
  Array.prototype.forEach.call(document.querySelectorAll('#l-modes [data-m]'), function (b) { b.addEventListener('click', function () { setMode(b.getAttribute('data-m')); }); });
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var email = $('#l-email').value.trim(), pass = $('#l-pass').value;
    if (!email) { say('Email daalein.', true); return; }
    if (!pass) { say('Password daalein.', true); return; }
    var body = { email: email, password: pass };
    if (mode === 'reg' && $('#l-code')) body.code = $('#l-code').value.trim();
    btn.disabled = true; say('Ek second...');
    request(mode === 'reg' ? 'register' : 'login', body).then(function () { lset('gp-_email', email); lset('gp-_mode', 'pw'); done(); }).catch(function (err) { $('#l-pass').value = ''; fail(err); });
  });

  /* ---- forgot PIN / password: email + new value (no verification) ---- */
  var rform = $('#l-reset'), rmode = 'pin';
  function pinProblem(p) {
    if (!/^\d{6,8}$/.test(p)) return 'PIN 6 se 8 ank ka hona chahiye (sirf ank).';
    if (/^(\d)\1+$/.test(p)) return 'PIN mein sabhi ank ek jaise na rakhein.';
    var up = true, down = true; for (var i = 1; i < p.length; i++) { var d = +p[i] - +p[i - 1]; up = up && d === 1; down = down && d === -1; }
    return up || down ? 'PIN 1234 ya 4321 jaisa seedha na rakhein.' : null;
  }
  function showReset(on) {
    $('#l-modes').hidden = on; $('#l-forgot-wrap').hidden = on; rform.hidden = !on;
    if (on) { pinBox.hidden = true; form.hidden = true; $('#l-hint').hidden = true; $('#l-pwlink').hidden = true; say(''); if ($('#l-email').value && !$('#r-email').value) $('#r-email').value = $('#l-email').value; $('#r-email').focus(); }
    else setMode(mode);
  }
  function setRMode(m) {
    rmode = m;
    Array.prototype.forEach.call(document.querySelectorAll('#l-rmodes [data-r]'), function (b) { b.classList.toggle('on', b.getAttribute('data-r') === m); });
    $('#r-pin-row').hidden = $('#r-pin2-row').hidden = m !== 'pin'; $('#r-pw-row').hidden = m !== 'pw';
    say('');
  }
  Array.prototype.forEach.call(document.querySelectorAll('.js-forgot'), function (b) { b.addEventListener('click', function () { showReset(true); }); });
  $('#r-back').addEventListener('click', function () { showReset(false); });
  Array.prototype.forEach.call(document.querySelectorAll('#l-rmodes [data-r]'), function (b) { b.addEventListener('click', function () { setRMode(b.getAttribute('data-r')); }); });
  rform.addEventListener('submit', function (e) {
    e.preventDefault();
    var em = $('#r-email').value.trim(), body = { email: em }, action;
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em)) { say('Email sahi nahi lag raha.', true); return; }
    if (rmode === 'pin') {
      var p1 = $('#r-pin').value.trim(), p2 = $('#r-pin2').value.trim(), why = pinProblem(p1);
      if (why) { say(why, true); return; }
      if (p1 !== p2) { say('Dono PIN same nahi hain.', true); return; }
      action = 'reset_pin'; body.pin = p1;
    } else {
      var pw = $('#r-pw').value; if (pw.length < 8) { say('Naya password kam se kam 8 akshar ka rakhein.', true); return; }
      action = 'reset_password'; body.password = pw;
    }
    var go = $('#r-go'); go.disabled = true; say('Ek second...');
    request(action, body).then(function () {
      go.disabled = false; ['#r-pin', '#r-pin2', '#r-pw'].forEach(function (i) { $(i).value = ''; });
      $('#l-email').value = em; mode = rmode === 'pin' ? 'pin' : 'pw'; showReset(false);
      say(rmode === 'pin' ? 'PIN badal gaya. Ab naye PIN se login karein.' : 'Password badal gaya. Ab naye password se login karein.');
      msg.classList.remove('bad');
    }).catch(function (err) { go.disabled = false; say((err && err.text) || 'Internet ya server nahi mil raha.', true); });
  });

  window.addEventListener('gp-lang', function () { setLabel(); say(''); });
  drawDots();
  setMode(lget('gp-_mode') === 'pw' ? 'pw' : 'pin');
})();
