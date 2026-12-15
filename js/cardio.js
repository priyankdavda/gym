/* Cardio: log a session (activity, how hard, minutes), see the calories as an estimate, the 150 min weekly target,
   heart-rate zones from age, and what the plan asks for today.
   Data: one key per day, gp-cd-<yyyy-mm-dd> = [{a: activity, l: level 0-2, m: minutes, k: calories above resting}].
   The calories are a rough guide (the MET method, about ±20%), not a measurement. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all, iso = GP.iso;
  function T(s) { return window.T ? window.T(s) : s; }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  /* MET = how many times resting energy use: [light, medium, hard]. Values follow the Compendium of Physical Activities;
     the incline walk figures come from the ACSM walking equation (5 / 5.5 / 6 km/h at 6 / 8 / 10 %). */
  var ACT = [
    { k: 'walk', n: 'Tez walk', p: 'Walking_Treadmill', met: [3.0, 4.3, 5.0], sp: ['~4 km/h', '~5.5 km/h', '~6.5 km/h'] },
    { k: 'incline', n: 'Incline walk', p: 'Walking_Treadmill', met: [5.9, 7.4, 9.0], sp: ['5 km/h, 6% incline', '5.5 km/h, 8% incline', '6 km/h, 10% incline'] },
    { k: 'bike', n: 'Cycle', p: 'Bicycling_Stationary', met: [5.5, 6.8, 8.8], sp: ['halka resistance', 'medium resistance', 'bhaari resistance'] },
    { k: 'ellip', n: 'Cross-trainer', p: 'Elliptical_Trainer', met: [4.5, 5.5, 8.0], sp: ['halki speed', 'medium speed', 'tez speed'] },
    { k: 'row', n: 'Rowing machine', p: 'Rowing_Stationary', met: [4.8, 7.0, 8.5], sp: ['halka', 'medium', 'tez'] },
    { k: 'stair', n: 'Stair climber', p: 'Stairmaster', met: [6.0, 9.0, 10.5], sp: ['dheemi', 'medium', 'tez'] },
    { k: 'swim', n: 'Swimming', p: '', met: [5.0, 5.8, 9.8], sp: ['aaram se', 'laps, medium', 'laps, tez'] },
    { k: 'jog', n: 'Jogging / run', p: 'Jogging_Treadmill', met: [8.3, 9.8, 11.0], sp: ['~8 km/h', '~9.7 km/h', '~11 km/h'], hi: 1 },
    { k: 'rope', n: 'Skipping rope', p: 'Rope_Jumping', met: [8.8, 11.8, 12.3], sp: ['dheeme', 'medium', 'tez'], hi: 1 },
    { k: 'hiit', n: 'HIIT / circuit', p: 'Mountain_Climbers', met: [4.3, 6.0, 8.0], sp: ['halka', 'medium', 'tez'], hi: 1 }
  ];
  var LV = ['Halka', 'Madhyam', 'Tez'];
  var LVN = ['Aaram se baat kar sakein', 'Baat kar sakein, gaana nahi', 'Mushkil se kuch shabd'];
  var TARGET = 150;   // minutes a week (WHO: 150–300 of moderate activity)
  var sel = { a: 'walk', l: 1 };

  function act(k) { for (var i = 0; i < ACT.length; i++) if (ACT[i].k === k) return ACT[i]; return ACT[0]; }
  function today() { return iso(new Date()); }
  function addDays(d, n) { var x = new Date(d.getFullYear(), d.getMonth(), d.getDate() + n); return x; }
  function weight() {
    var log = GP.jget('gp-log', []), w = 0, d = '';
    if (Array.isArray(log)) log.forEach(function (x) { if (x && x.w > 0 && x.d >= d) { d = x.d; w = x.w; } });
    if (!w) w = +(GP.jget('gp-calc', {}).w) || 0;
    return w >= 30 && w <= 300 ? w : 100;
  }
  function age() { var a = +(GP.jget('gp-calc', {}).age); return a >= 14 && a <= 90 ? a : 29; }
  function day(i) { var v = GP.jget('gp-cd-' + i, []); return Array.isArray(v) ? v : []; }
  function saveDay(i, arr) { if (arr.length) GP.store('gp-cd-' + i, JSON.stringify(arr)); else GP.store('gp-cd-' + i, ''); }
  function calc(a, l, m) {   // kcal = MET × kg × hours; "net" leaves out what the body burns at rest anyway
    var met = act(a).met[l], w = weight();
    return { net: Math.round((met - 1) * w * m / 60), gross: Math.round(met * w * m / 60), met: met, w: w };
  }
  function fmtDate(i) { var d = GP.parseISO(i); return d ? d.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short' }) : i; }

  /* ---------- this week ---------- */
  function weekRange() { var n = new Date(), mon = addDays(n, -((n.getDay() + 6) % 7)); var o = []; for (var i = 0; i < 7; i++) o.push(iso(addDays(mon, i))); return o; }
  function renderWeek() {
    var mins = 0, kc = 0, n = 0;
    weekRange().forEach(function (i) { day(i).forEach(function (s) { mins += +s.m || 0; kc += +s.k || 0; n++; }); });
    var pct = Math.min(100, Math.round(mins * 100 / TARGET));
    $('#cd-wk').textContent = mins + ' min'; $('#cd-wkc').textContent = kc ? '~' + kc : '0'; $('#cd-wks').textContent = String(n);
    $('#cd-bar').style.width = pct + '%';
    $('#cd-pct').textContent = mins >= TARGET ? 'Is hafte ka target ' + TARGET + ' min poora ✓' : TARGET + ' min ke target mein ' + (TARGET - mins) + ' min baaki';
  }

  /* ---------- what the plan asks for ---------- */
  function renderPlan() {
    var el = $('#cd-plan'); if (!el) return;
    var P = GP.plan, t = P && P.typeFor ? P.typeFor(new Date()) : null, w = 0, ph = 'p1';
    try { w = P.currentWeek(); ph = P.phaseOfWeek(w); } catch (e) {}
    var a = {
      A: 'Aaj upper body ka din hai. Cardio zaroori nahi; chahein to weights ke <strong>baad</strong> 10–15 min halka walk ya cycle (Zone 1–2).',
      B: 'Aaj back ka din hai. Cardio zaroori nahi; chahein to weights ke <strong>baad</strong> 10–15 min halka walk ya cycle (Zone 1–2).',
      C: 'Aaj legs ka din hai. Cardio sirf weights ke <strong>baad</strong> aur halka rakhein (10 min cycle ya walk). Legs se pehle thakane wala cardio na karein.',
      walk: 'Aaj walk ka din hai: <strong>30–40 min tez walk</strong> (Zone 2, baat kar sakein). Treadmill ho ya bahar, dono theek.',
      rest: 'Aaj rest hai. 20–30 min halka walk recovery mein madad karta hai, par zaroori nahi.',
      pre: 'Plan abhi shuru nahi hua. Tab tak roz thoda walk karte rahein.'
    }[t] || 'Plan ki tareekh set karne par yahan aaj ka suggestion dikhega. Tab tak: hafte mein kam se kam 150 min halka-medium cardio ka target rakhein.';
    var p = {
      p1: 'Abhi shuruaati hafte hain (hafta 1–2): sirf walk (30–40 min, hafte mein 3 baar). Jogging ya HIIT abhi nahi, body ko aadat daalne dein.',
      p2: 'Hafta 3–6: hafte mein <strong>2 baar 20–30 min incline walk ya cycle</strong> (Zone 2), weights ke baad ya alag din.',
      p3: 'Hafta 7+: hafte mein <strong>2–3 baar 25–40 min Zone 2</strong>. Chahein to ek session intervals ka: 4 min tez + 3 min halka, 4 baar, cycle ya incline walk par.'
    }[ph];
    el.innerHTML = '<p>' + a + '</p><p class="muted2">' + p + '</p>' + (weight() >= 90 ? '<p class="muted2">' + Math.round(weight()) + ' kg par ghutne aur ankle ka dhyan rakhein: jogging, rope aur HIIT ki jagah incline walk, cycle, cross-trainer ya rowing behtar hain.</p>' : '');
  }

  /* ---------- heart-rate zones ---------- */
  function renderZones() {
    var el = $('#cd-zones'); if (!el) return;
    var hr = Math.round(208 - 0.7 * age());   // Tanaka formula
    var Z = [[1, .5, .6, 'Bahut halka', 'Warm-up, recovery'], [2, .6, .7, 'Aaram se baat kar sakein', 'Fat-friendly, roz kar sakte hain'], [3, .7, .8, 'Chhote vakya', 'Tez par sustainable'], [4, .8, .9, 'Mushkil se kuch shabd', 'Tez intervals'], [5, .9, 1, 'Bol nahi sakte', 'Sprint, bahut chhota']];
    el.innerHTML = '<p class="muted2">Max heart rate (andaza): <strong>' + hr + ' bpm</strong> (umar ' + age() + ' se: 208 − 0.7 × umar).</p><div class="tablewrap"><table class="gt"><thead><tr><th>Zone</th><th>bpm</th><th>Kaisa lagta hai</th></tr></thead><tbody>' +
      Z.map(function (z) { return '<tr' + (z[0] === 2 ? ' class="cdz2"' : '') + '><td>Z' + z[0] + '</td><td>' + Math.round(hr * z[1]) + '–' + Math.round(hr * z[2]) + '</td><td>' + z[3] + '<small> · ' + z[4] + '</small></td></tr>'; }).join('') + '</tbody></table></div>';
  }

  /* ---------- the form ---------- */
  function renderActs() {
    var box = $('#cd-acts'); if (!box) return;
    box.innerHTML = ACT.map(function (a) {
      return '<button type="button" class="cdact" data-cd-a="' + a.k + '" aria-pressed="' + (a.k === sel.a ? 'true' : 'false') + '">' +
        (a.p ? '<img src="img/lib/' + a.p + '-0.jpg" alt="" loading="lazy" width="56" height="42">' : '<span class="cdno" aria-hidden="true">' + a.n.charAt(0) + '</span>') +
        '<span>' + esc(a.n) + (a.hi ? '<small>jhatke wala</small>' : '') + '</span></button>';
    }).join('');
  }
  function renderLevel() {
    var a = act(sel.a);
    $all('[data-cd-l]').forEach(function (b) { b.setAttribute('aria-pressed', +b.getAttribute('data-cd-l') === sel.l ? 'true' : 'false'); });
    $('#cd-lvh').textContent = LV[sel.l] + ': ' + a.sp[sel.l] + ' · ' + LVN[sel.l];
    var warn = $('#cd-warn');
    if (warn) { warn.hidden = !(a.hi && weight() >= 90); warn.textContent = a.hi && weight() >= 90 ? 'Ye jhatke wala hai. ' + Math.round(weight()) + ' kg par ghutne aur ankle par bojh padta hai. Shuru mein cycle ya incline walk behtar hai.' : ''; }
  }
  function mins() { var m = Math.round(+($('#cd-min').value) || 0); return m >= 1 && m <= 300 ? m : 0; }
  function renderEst() {
    var m = mins(), el = $('#cd-est'); if (!el) return;
    if (!m) { el.textContent = 'Minutes daalein (1 se 300).'; return; }
    var c = calc(sel.a, sel.l, m);
    el.innerHTML = '<strong>~' + c.net + ' kcal</strong> extra jalenge <small>(resting hata kar; kul ~' + c.gross + ' kcal · ' + c.w + ' kg · MET ' + c.met + ')</small>';
  }
  function renderList() {
    var box = $('#cd-list'); if (!box) return;
    var rows = [], i, k, keys = [];
    try { for (i = 0; i < localStorage.length; i++) { k = localStorage.key(i); if (k && k.indexOf('gp-cd-') === 0) keys.push(k.slice(6)); } } catch (e) {}
    keys.sort().reverse();
    keys.forEach(function (d) {
      day(d).forEach(function (s, idx) {
        rows.push({ d: d, i: idx, s: s });
      });
    });
    rows = rows.slice(0, 12);
    box.innerHTML = rows.length ? rows.map(function (r) {
      var a = act(r.s.a);
      return '<li><span class="cdd">' + esc(fmtDate(r.d)) + '</span><span class="cdn"><strong>' + esc(a.n) + '</strong><small>' + (LV[r.s.l] || '') + ' · ' + (+r.s.m || 0) + ' min · ~' + (+r.s.k || 0) + ' kcal</small></span><button type="button" class="cdx" data-cd-del="' + r.d + '|' + r.i + '" aria-label="Ye session hatayein">✕</button></li>';
    }).join('') : '<li class="empty">Abhi koi cardio log nahi hua.</li>';
  }
  function renderDyn() { renderWeek(); renderPlan(); renderZones(); renderList(); renderLevel(); renderEst(); }
  function renderAll() {
    var dt = $('#cd-date'); if (dt) { dt.max = today(); if (!dt.value) dt.value = today(); }
    renderActs(); renderDyn();
  }

  function save() {
    var m = mins(), d = $('#cd-date').value || today(), msg = $('#cd-msg');
    msg.classList.remove('bad');
    if (!m) { msg.textContent = 'Minutes 1 se 300 ke beech daalein.'; msg.classList.add('bad'); return; }
    if (!/^\d{4}-\d{2}-\d{2}$/.test(d) || d > today()) { msg.textContent = 'Aane wali date par cardio save nahi hota.'; msg.classList.add('bad'); return; }
    var c = calc(sel.a, sel.l, m), arr = day(d);
    arr.push({ a: sel.a, l: sel.l, m: m, k: c.net });
    saveDay(d, arr);
    msg.textContent = 'Save ho gaya: ' + act(sel.a).n + ', ' + m + ' min, ~' + c.net + ' kcal.';
    if (GP.snack) GP.snack(T('Cardio save ho gaya'), 'ok');
    renderDyn();
  }

  function open() {   // jump to this panel (Home tile, Advanced tab)
    GP.show('track', false, true);
    setTimeout(function () { var p = $('#cdpanel'); if (p && p.scrollIntoView) p.scrollIntoView({ block: 'start' }); }, 80);
  }
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if (t.closest && t.closest('[data-cd-open]')) { open(); return; }
    if (!t.closest || !t.closest('#cdpanel')) return;
    if ((b = t.closest('[data-cd-a]'))) { sel.a = b.getAttribute('data-cd-a'); $all('[data-cd-a]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); renderLevel(); renderEst(); return; }
    if ((b = t.closest('[data-cd-l]'))) { sel.l = +b.getAttribute('data-cd-l'); renderLevel(); renderEst(); return; }
    if ((b = t.closest('[data-cd-m]'))) { $('#cd-min').value = b.getAttribute('data-cd-m'); renderEst(); return; }
    if (t.closest('#cd-save')) { save(); return; }
    if ((b = t.closest('[data-cd-del]'))) {
      var p = b.getAttribute('data-cd-del').split('|'), arr = day(p[0]); arr.splice(+p[1], 1); saveDay(p[0], arr);
      if (GP.snack) GP.snack(T('Session hata diya'), 'ok');
      renderDyn();
    }
  });
  document.addEventListener('input', function (e) { if (e.target && e.target.id === 'cd-min') renderEst(); });

  GP.cardio = { open: open, render: renderAll, calc: calc, ACT: ACT, weekMins: function () { var m = 0; weekRange().forEach(function (i) { day(i).forEach(function (s) { m += +s.m || 0; }); }); return m; } };
  GP.hooks = GP.hooks || [];
  GP.hooks.push(function (id) { if (id === 'track') renderAll(); });
  if (window.GPSync && GPSync.on) GPSync.on(function (kind) { if (kind === 'ok' || kind === 'me') renderAll(); });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', renderAll); else renderAll();
})();
