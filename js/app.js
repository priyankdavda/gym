/* Core UI: tabs + browser history, theme, rest timer, sets, plan schedule (phase/rotation/missed day/deload),
   wake lock, overlays. Other scripts (track.js, workout.js) build on window.GP. */
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('js');
  var GP = window.GP = { hooks: [] };

  /* ---------- helpers ---------- */
  function store(k, v) { try { if (v === '' || v == null) localStorage.removeItem(k); else localStorage.setItem(k, v); } catch (e) {} }
  function load(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function jget(k, d) { try { var v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch (e) { return d; } }
  function $(s, c) { return (c || document).querySelector(s); }
  function $all(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
  function pad(n) { return n < 10 ? '0' + n : '' + n; }
  function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function today() { var d = new Date(); return d.getFullYear() + '-' + (d.getMonth() + 1) + '-' + d.getDate(); }   // key format used for set ticks
  function parseISO(s) { var p = (s || '').split('-'); return p.length === 3 ? new Date(+p[0], +p[1] - 1, +p[2]) : null; }
  function dn(d) { return Math.floor(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()) / 864e5); }   // day number, DST-safe
  function fromDn(n) { var d = new Date(n * 864e5); return new Date(d.getUTCFullYear(), d.getUTCMonth(), d.getUTCDate()); }
  function dowOf(d) { return (d.getDay() + 6) % 7; }   // Monday = 0
  GP.store = store; GP.load = load; GP.jget = jget; GP.$ = $; GP.$all = $all; GP.iso = iso; GP.pad = pad; GP.parseISO = parseISO;

  /* ---------- overlays share the browser back button ---------- */
  var ovStack = [];
  GP.openOv = function (id, closeFn) {
    ovStack.push({ id: id, close: closeFn });
    try { history.pushState({ ov: id }, '', location.href); } catch (e) {}
  };
  GP.closeOv = function (id) {
    var top = ovStack[ovStack.length - 1];
    if (!top || top.id !== id) return;
    if (history.state && history.state.ov === id) { history.back(); }
    else { ovStack.pop(); top.close(); }
  };
  GP.ovOpen = function () { return ovStack.length > 0; };

  /* ---------- tabs with history (Android back button goes to the previous tab) ---------- */
  var panels = $all('.panel-tab');
  var navBtns = $all('#tabs button, #bnav button');
  var TABS = ['overview', 'din-a', 'din-b', 'din-c', 'muscle', 'body', 'best', 'diet', 'track', 'advanced'];
  var curTab = null;

  function show(id, scroll, push) {
    if (TABS.indexOf(id) < 0) id = 'overview';
    var changed = id !== curTab;
    curTab = id;
    panels.forEach(function (p) { p.classList.toggle('active', p.getAttribute('data-tab') === id); });
    navBtns.forEach(function (b) {
      var on = b.getAttribute('data-go') === id;
      b.classList.toggle('on', on);
      if (on) b.setAttribute('aria-current', 'page'); else b.removeAttribute('aria-current');
    });
    document.body.setAttribute('data-tab', id);
    var tb = $('#tabs button.on');
    if (tb && tb.scrollIntoView) { try { tb.scrollIntoView({ inline: 'center', block: 'nearest' }); } catch (e) {} }
    store('gp-tab', id);
    if (push && changed) { try { history.pushState({ tab: id }, '', '#' + id); } catch (e) {} }
    if (scroll) window.scrollTo({ top: 0, behavior: 'auto' });
    (GP.hooks || []).forEach(function (f) { try { f(id); } catch (e) {} });
    var tt = function (x) { return window.T ? window.T(x) : x; };   // the tab title follows the chosen language
    document.title = (id === 'overview' ? tt('Gym Plan 6 Din') : $('#bnav [data-go="' + id + '"] span') ? 'Gym Plan · ' + $('#bnav [data-go="' + id + '"] span').textContent : tt('Gym Plan 6 Din'));
  }
  GP.show = show;
  window.addEventListener('popstate', function (e) {
    var ovId = e.state && e.state.ov;   // an overlay opened over another overlay (e.g. the exercise picker over the day record) closes alone
    if (ovStack.length && (!ovId || ovStack[ovStack.length - 1].id !== ovId)) { var t = ovStack.pop(); t.close(); return; }
    var id = (e.state && e.state.tab) || (location.hash || '').replace('#', '');
    show(id, false, false);
  });

  /* ---------- screen wake lock (screen stays on during a workout) ---------- */
  var wl = null, wantWake = false, lastAct = 0;
  function reqWake() {
    if (!('wakeLock' in navigator) || wl) return;
    navigator.wakeLock.request('screen').then(function (s) { wl = s; s.addEventListener('release', function () { wl = null; }); }).catch(function () {});
  }
  GP.keepAwake = function () { wantWake = true; lastAct = Date.now(); reqWake(); };
  GP.awake = function () { return !!wl; };
  setInterval(function () {
    if (wantWake && Date.now() - lastAct > 2 * 3600 * 1000) { wantWake = false; if (wl) { try { wl.release(); } catch (e) {} } }
  }, 60000);

  /* ---------- rest timer ---------- */
  var rt = $('#rt'), rtt = $('#rtt'), rtl = $('#rtl');
  var rtEnd = 0, rtInt = null, audioCtx = null, rtFired = true;
  function fmt(s) { s = Math.max(0, Math.ceil(s)); return Math.floor(s / 60) + ':' + pad(s % 60); }
  function beep() {
    try {
      var C = window.AudioContext || window.webkitAudioContext;
      if (C) {
        audioCtx = audioCtx || new C();
        [0, 0.25, 0.5].forEach(function (t) {
          var o = audioCtx.createOscillator(), g = audioCtx.createGain();
          o.frequency.value = 880; o.connect(g); g.connect(audioCtx.destination);
          g.gain.setValueAtTime(0.0001, audioCtx.currentTime + t);
          g.gain.exponentialRampToValueAtTime(0.25, audioCtx.currentTime + t + 0.02);
          g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + t + 0.18);
          o.start(audioCtx.currentTime + t); o.stop(audioCtx.currentTime + t + 0.2);
        });
      }
    } catch (e) {}
    try { if (navigator.vibrate) navigator.vibrate([200, 100, 200]); } catch (e) {}
  }
  GP.beep = beep;
  function tick() {
    if (!rtInt && rtFired) return;
    var left = (rtEnd - Date.now()) / 1000;
    if (left <= 0) {
      clearInterval(rtInt); rtInt = null;
      if (!rtFired) { rtFired = true; rtt.textContent = 'Ho gaya'; rt.classList.add('done'); beep(); }
      setTimeout(function () { if (!rtInt) { rt.hidden = true; rt.classList.remove('done'); } }, 5000);
      return;
    }
    rtt.textContent = fmt(left);
  }
  function startTimer(sec, label) {
    try { var C = window.AudioContext || window.webkitAudioContext; if (C) { audioCtx = audioCtx || new C(); if (audioCtx.state === 'suspended') audioCtx.resume(); } } catch (e) {}
    GP.keepAwake();
    rtEnd = Date.now() + sec * 1000; rtFired = false;
    if (rtl) rtl.textContent = label || 'Rest';
    rt.hidden = false; rt.classList.remove('done');
    clearInterval(rtInt); rtInt = setInterval(tick, 250); tick();
  }
  function stopTimer() { clearInterval(rtInt); rtInt = null; rtFired = true; rt.hidden = true; rt.classList.remove('done'); }
  GP.startTimer = startTimer; GP.stopTimer = stopTimer;
  document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'visible') { if (wantWake) reqWake(); tick(); } });

  /* ---------- plan schedule: phase, rotation, missed days, deload ---------- */
  var CYCLE = ['A', 'B', 'C'];
  var TRAIN = { p1: [0, 2, 4], p2: [0, 1, 2, 4, 5], p3: [0, 1, 2, 3, 4, 5] };
  var WALK = { p1: [1, 3, 5], p2: [], p3: [] };
  var PH_NAME = { p1: 'Phase 1 (3 din)', p2: 'Phase 2 (5 din)', p3: 'Phase 3 (6 din)' };
  var LABEL = { A: 'Chest + Triceps', B: 'Back + Biceps', C: 'Legs + Shoulders' };
  var SLUG = { A: 'din-a', B: 'din-b', C: 'din-c' };
  var WDN = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

  function phaseOfWeek(w) { return w <= 2 ? 'p1' : (w <= 6 ? 'p2' : 'p3'); }
  function startDate() { return parseISO(load('gp-start')); }
  function weekIdxDn(x, sNum) {   // 1-based week of day number x, weeks are Monday-Sunday, week 1 = week of the start date
    var sMon = sNum - dowOf(fromDn(sNum)), xMon = x - dowOf(fromDn(x));
    return Math.floor((xMon - sMon) / 7) + 1;
  }
  function missList() { var a = jget('gp-miss', []); return Array.isArray(a) ? a : []; }
  function trainIndexBefore(dNum, sNum) {
    var n = 0;
    for (var x = sNum; x < dNum; x++) { var ph = phaseOfWeek(weekIdxDn(x, sNum)); if (TRAIN[ph].indexOf(dowOf(fromDn(x))) >= 0) n++; }
    return n;
  }
  function altMap() { var o = jget('gp-alt', {}); return o && typeof o === 'object' && !Array.isArray(o) ? o : {}; }
  function typeFor(date) {   // 'A'|'B'|'C'|'walk'|'rest'|'pre' (needs a start date, otherwise null)
    var alt = altMap(), key = iso(date), st = startDate();
    if (!st) return CYCLE.indexOf(alt[key]) >= 0 ? alt[key] : null;
    var d = dn(date), s0 = dn(st);
    if (d < s0) return 'pre';
    if (CYCLE.indexOf(alt[key]) >= 0) return alt[key];              // "today I do something else"
    var ph = phaseOfWeek(weekIdxDn(d, s0)), wd = dowOf(date);
    if (TRAIN[ph].indexOf(wd) < 0) return WALK[ph].indexOf(wd) >= 0 ? 'walk' : 'rest';
    // the cycle moves one step for every trained day (planned or switched); a missed day does not move it
    var miss = missList(), idx = 0;
    for (var x = s0; x < d; x++) {
      var xd = fromDn(x), k = iso(xd), a2 = alt[k];
      if (CYCLE.indexOf(a2) >= 0) { idx = (CYCLE.indexOf(a2) + 1) % 3; continue; }
      if (TRAIN[phaseOfWeek(weekIdxDn(x, s0))].indexOf(dowOf(xd)) >= 0 && miss.indexOf(k) < 0) idx = (idx + 1) % 3;
    }
    return CYCLE[idx];
  }
  function currentWeek() { var st = startDate(); return st ? weekIdxDn(dn(new Date()), dn(st)) : 0; }
  function isDeloadWeek(w) { return w >= 8 && w % 8 === 0; }
  GP.plan = { alt: altMap, typeFor: typeFor, currentWeek: currentWeek, startDate: startDate, label: LABEL, phaseName: PH_NAME, phaseOfWeek: phaseOfWeek, train: TRAIN, cycle: CYCLE, dn: dn, fromDn: fromDn };

  /* ---------- sets and progress ---------- */
  var curPhase = 'p1', deload = false;
  function cap() { return (curPhase === 'p1' || deload) ? 2 : 99; }
  function effSets(ex) { return ex.hasAttribute('data-nocap') ? +ex.getAttribute('data-sets') : Math.min(+ex.getAttribute('data-sets'), cap()); }
  GP.effSets = effSets;
  function setKey(ex, n) { return 'gp-s-' + ex.getAttribute('data-id') + '-' + n; }
  function refreshEx(ex) {
    var total = effSets(ex), done = 0;
    $all('.setb', ex).forEach(function (b) {
      var on = +b.getAttribute('data-n') <= total && load(setKey(ex, b.getAttribute('data-n'))) === today();
      b.classList.toggle('on', on); b.setAttribute('aria-pressed', on ? 'true' : 'false');
      if (on) done++;
    });
    ex.classList.toggle('complete', done >= total);
    return done;
  }
  function refreshDay(sec) {
    var done = 0, total = 0;
    $all(':scope > .ex', sec).forEach(function (ex) {
      var d = refreshEx(ex), t = effSets(ex);
      done += d; total += t;
      var row = sec.querySelector('[data-jump="' + ex.id + '"]');
      if (row) row.classList.toggle('done', d >= t);
    });
    var pt = $('.ptxt', sec), bar = $('.bar i', sec);
    if (pt) pt.textContent = done + ' / ' + total + ' sets' + (done >= total && total ? ' ✓' : '');
    if (bar) bar.style.width = (total ? Math.round(done * 100 / total) : 0) + '%';
    $all('.opt .ex', sec).forEach(refreshEx);
  }
  function refreshAll() { panels.forEach(function (p) { if (p.hasAttribute('data-key')) refreshDay(p); }); }
  GP.refreshAll = refreshAll; GP.refreshEx = refreshEx;

  function dayComplete(sec) {
    var all = $all(':scope > .ex', sec);
    return all.every(function (ex) { return refreshEx(ex) >= effSets(ex); });
  }

  /* ---------- week grid + today card ---------- */
  var TPL = {};
  function captureTemplates() {
    var set = $('[data-phase-set="p3"]'); if (!set) return;
    $all('.wd.work', set).forEach(function (c) {
      var key = c.getAttribute('data-go') === 'din-a' ? 'A' : c.getAttribute('data-go') === 'din-b' ? 'B' : 'C';
      if (!TPL[key]) TPL[key] = c.outerHTML;
    });
  }
  function cardFor(type, wd, isToday) {
    var h;
    if (CYCLE.indexOf(type) >= 0 && TPL[type]) h = TPL[type].replace(/<span class="wdn">[^<]*<\/span>/, '<span class="wdn">' + WDN[wd] + '</span>');
    else {
      var title = type === 'walk' ? 'Walk' : (type === 'pre' ? '–' : 'Rest');
      var note = type === 'walk' ? 'Halki walk, 8,000+ steps' : (type === 'pre' ? 'Shuru hone se pehle' : 'Poora rest, 8,000+ steps');
      h = '<div class="wd off"><span class="wdn">' + WDN[wd] + '</span><strong>' + title + '</strong><span class="go">' + note + '</span></div>';
    }
    if (isToday) h = h.replace('class="wd ', 'class="wd today ');
    return h;
  }
  function weekTypes(viewPhase) {   // 7 types for the current calendar week, as shown in the viewed phase
    var st = startDate(), out = [], mon = dn(new Date()) - dowOf(new Date());
    var real = st && phaseOfWeek(currentWeek()) === viewPhase && currentWeek() >= 1;
    if (real) { for (var i = 0; i < 7; i++) out.push(typeFor(fromDn(mon + i))); return out; }
    var idx = 0;
    for (var j = 0; j < 7; j++) {
      if (TRAIN[viewPhase].indexOf(j) >= 0) out.push(CYCLE[idx++ % 3]);
      else out.push(WALK[viewPhase].indexOf(j) >= 0 ? 'walk' : 'rest');
    }
    return out;
  }
  function renderWeek() {
    var set = $('.weekset.on'); if (!set) return;
    var grid = $('.weekgrid', set); if (!grid || !TPL.A) return;
    var types = weekTypes(curPhase), td = dowOf(new Date());
    grid.innerHTML = types.map(function (t, i) { return cardFor(t, i, i === td); }).join('');
  }
  function renderToday() {
    var box = $('#today'); if (!box) return;
    var st = startDate(), todayType = null, wk = currentWeek(), now = new Date(), wd = dowOf(now);
    var names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    var altT = altMap()[iso(now)]; if (CYCLE.indexOf(altT) < 0) altT = null;
    if (st) { todayType = typeFor(now); } else if (altT) todayType = altT;
    if (!todayType || todayType === 'pre') {
      var types = weekTypes(curPhase); todayType = types[wd];
      if (st && typeFor(now) === 'pre') todayType = 'rest';
    }
    var banner = '';
    if (st && wk >= 1 && isDeloadWeek(wk)) banner = '<p class="deload">Is hafte <strong>deload week</strong> hai (hafta ' + wk + '): har exercise ke sirf 2 sets aur weight 10–20% kam. Body ko aaram milta hai.</p>';
    var miss = missList(), missedToday = miss.indexOf(iso(now)) >= 0;
    var h = '<p class="eyebrow">Aaj · ' + names[wd] + (st && wk >= 1 ? ' · hafta ' + wk : '') + (altT ? ' · badla hua plan' : '') + '</p>';
    if (CYCLE.indexOf(todayType) >= 0) {
      var go = SLUG[todayType];
      h += '<h2>' + LABEL[todayType] + '</h2>';
      if (missedToday) h += '<p>Aaj ka workout skip kiya. Ye agli baar (agla training din) kar lena.</p>';
      else h += '<p>Aaj ka workout taiyar hai. Ek-ek exercise screen par, bade buttons, rest timer aur screen on rahegi.</p>';
      h += banner + '<div class="ctarow"><button type="button" class="cta" data-wm="' + todayType + '">' + (missedToday ? 'Phir bhi karna hai' : 'Workout shuru karein') + '</button><button type="button" class="cta ghost" data-wu="warm">Warm-up (5 min)</button><button type="button" class="cta ghost" data-go="' + go + '">Poori list</button></div>';
    } else {
      var rest = todayType === 'rest';
      h += '<h2>' + (rest ? 'Rest day' : 'Halki walk') + '</h2><p>' + (rest ? 'Aaj gym nahi. 8,000+ steps, 7–8 ghante neend aur protein poora karein.' : 'Aaj gym nahi. 20–30 min tez walk aur 8,000+ steps.') + '</p>' + banner;
    }
    if (st) {
      var yest = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1), yt = typeFor(yest);
      var yMissed = miss.indexOf(iso(yest)) >= 0;
      var acts = '';
      if (CYCLE.indexOf(todayType) >= 0 && !missedToday) acts += '<button type="button" class="linkb light" data-miss="today">Aaj nahi ja paunga</button>';
      if (CYCLE.indexOf(yt) >= 0 && !yMissed) acts += '<button type="button" class="linkb light" data-miss="yest">Kal miss hua</button>';
      if (miss.length) acts += '<button type="button" class="linkb light" data-miss="undo">Aakhri miss hatayein (' + miss.length + ' shift)</button>';
      if (altT) acts += '<button type="button" class="linkb light" data-alt-clear>Aaj ka plan wapas normal</button>';
      acts = '<button type="button" class="linkb light" data-plan>Aaj ka plan badlo</button><button type="button" class="linkb light" data-open-record>Din ka record</button>' + acts;
      h += '<div class="missrow">' + acts + '</div>';
    } else {
      h += '<p class="tip">Upar "Aapne gym kab shuru kiya?" mein date daalein, to site rotation, deload aur miss hue din khud sambhal legi.</p>';
      h += '<div class="missrow"><button type="button" class="linkb light" data-plan>Aaj ka plan badlo</button><button type="button" class="linkb light" data-open-record>Din ka record</button>' + (altT ? '<button type="button" class="linkb light" data-alt-clear>Aaj ka plan wapas normal</button>' : '') + '</div>';
    }
    box.innerHTML = h; box.hidden = false;
  }
  function recordMiss(which) {
    var list = missList(), now = new Date();
    if (which === 'undo') { list.pop(); }
    else {
      var d = which === 'yest' ? new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1) : now, k = iso(d);
      if (CYCLE.indexOf(typeFor(d)) < 0 || list.indexOf(k) >= 0) return;
      list.push(k); list.sort();
    }
    if (list.length) store('gp-miss', JSON.stringify(list)); else store('gp-miss', '');
    renderWeek(); renderToday();
  }


  function setAlt(k, type) {
    var alt = altMap();
    if (type && CYCLE.indexOf(type) >= 0) alt[k] = type; else delete alt[k];
    store('gp-alt', Object.keys(alt).length ? JSON.stringify(alt) : '');
    renderWeek(); renderToday();
  }
  function addMiss(k) {
    var list = missList(), d = parseISO(k);
    if (!d || list.indexOf(k) >= 0) return false;
    list.push(k); list.sort(); store('gp-miss', JSON.stringify(list));
    renderWeek(); renderToday(); return true;
  }
  function removeMiss(k) {
    var list = missList().filter(function (x) { return x !== k; });
    store('gp-miss', list.length ? JSON.stringify(list) : ''); renderWeek(); renderToday();
  }

  /* ---------- phase buttons, start date ---------- */
  function setPhase(k) {
    if (!$('button[data-phase="' + k + '"]')) k = 'p1';
    curPhase = k;
    var wk = currentWeek(); deload = !!(startDate() && wk >= 1 && isDeloadWeek(wk) && phaseOfWeek(wk) === k);
    root.setAttribute('data-plan-phase', k); root.setAttribute('data-cap', cap() === 2 ? '2' : '9');
    $all('button[data-phase]').forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-phase') === k); });
    $all('[data-phase-set]').forEach(function (x) { x.classList.toggle('on', x.getAttribute('data-phase-set') === k); });
    renderWeek(); renderToday(); refreshAll();
  }
  var sd = $('#startdate'), wi = $('#weekinfo');
  function applyStart(iso0) {
    var st = parseISO(iso0), w = st ? weekIdxDn(dn(new Date()), dn(st)) : 0;
    if (!st || w < 1) {
      if (wi) wi.textContent = st ? 'Ye date aage ki hai. Tab tak Phase 1 se shuru karein.' : 'Date daalein to phase, rotation aur deload apne aap chalenge. Nahi daalein to Phase 1 se shuru karein.';
      return false;
    }
    var k = phaseOfWeek(w);
    if (wi) wi.textContent = 'Aap hafta ' + w + ' mein ho, isliye ' + PH_NAME[k] + '.' + (isDeloadWeek(w) ? ' Ye deload week hai.' : '');
    store('gp-phase', k); setPhase(k);
    return true;
  }
  GP.plan.setAlt = setAlt; GP.plan.addMiss = addMiss; GP.plan.removeMiss = removeMiss; GP.plan.missList = missList;
  GP.setPhase = setPhase; GP.renderToday = function () { renderWeek(); renderToday(); };
  GP.weekTypes = function () { return weekTypes(curPhase); };

  /* ---------- theme: auto (system) / light / dark ---------- */
  var mqDark = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  function applyTheme(t) {
    if (t !== 'light' && t !== 'dark') t = 'auto';
    if (t === 'auto') root.removeAttribute('data-theme'); else root.setAttribute('data-theme', t);
    $all('[data-theme-set]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-theme-set') === t ? 'true' : 'false'); });
    var dark = t === 'dark' || (t === 'auto' && mqDark && mqDark.matches), m = $('meta[name="theme-color"]');
    if (m) m.setAttribute('content', dark ? '#0a0a0a' : '#f7f6f4');
  }
  if (mqDark && mqDark.addEventListener) mqDark.addEventListener('change', function () { applyTheme(load('gp-theme')); });

  /* ---------- back to top ---------- */
  var totop = $('#totop'), ticking = false;
  function onScroll() { ticking = false; totop.hidden = (window.pageYOffset || document.documentElement.scrollTop) < 500; }

  /* ---------- clicks ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if ((b = t.closest('[data-go]'))) { show(b.getAttribute('data-go'), true, true); return; }
    if ((b = t.closest('[data-miss]'))) { recordMiss(b.getAttribute('data-miss')); return; }
    if (t.closest('[data-alt-clear]')) { setAlt(iso(new Date()), null); return; }
    if ((b = t.closest('[data-jump]'))) {
      e.preventDefault();
      var el = document.getElementById(b.getAttribute('data-jump'));
      if (el) el.scrollIntoView({ block: 'start', behavior: 'smooth' });
      return;
    }
    if ((b = t.closest('.setb'))) {
      var ex = b.closest('.ex'), n = b.getAttribute('data-n'), key = setKey(ex, n);
      var was = load(key) === today();
      store(key, was ? '' : today());
      var sec = ex.closest('.panel-tab'), done = refreshEx(ex);
      if (sec && sec.hasAttribute('data-key')) refreshDay(sec);
      if (!was) {
        GP.keepAwake();
        // rest after every set, also after the last set of an exercise (rest before the next exercise);
        // no timer only when the whole day is finished.
        var finished = sec && sec.hasAttribute('data-key') && dayComplete(sec);
        if (finished) { stopTimer(); }
        else startTimer(+ex.getAttribute('data-rest'), done >= effSets(ex) ? 'Agli exercise se pehle rest' : 'Rest');
      }
      return;
    }
    if ((b = t.closest('.timerb'))) { startTimer(+b.getAttribute('data-rest')); return; }
    if ((b = t.closest('[data-rt]'))) {
      if (b.getAttribute('data-rt') === 'add') { rtEnd += 15000; rtFired = false; if (!rtInt) { rtInt = setInterval(tick, 250); rt.classList.remove('done'); } tick(); }
      else stopTimer();
      return;
    }
    if ((b = t.closest('[data-reset]'))) {
      var sec2 = $('.panel-tab[data-key="' + b.getAttribute('data-reset') + '"]');
      $all('.ex', sec2).forEach(function (x) { $all('.setb', x).forEach(function (s) { store(setKey(x, s.getAttribute('data-n')), ''); }); });
      refreshDay(sec2); stopTimer();
      return;
    }
    if ((b = t.closest('button[data-phase]'))) { store('gp-phase', b.getAttribute('data-phase')); setPhase(b.getAttribute('data-phase')); return; }
    if ((b = t.closest('[data-filter]'))) {
      var osec = b.closest('.optsec'), f = b.getAttribute('data-filter');
      $all('[data-filter]', osec).forEach(function (x) { x.classList.toggle('on', x === b); });
      $all('.opt', osec).forEach(function (d) { d.hidden = !(f === 'all' || d.getAttribute('data-eq') === f); });
      return;
    }
    if ((b = t.closest('.pics figure'))) {
      var lb = $('#lb'), im = $('img', b);
      lb.querySelector('img').src = im.src; lb.querySelector('img').alt = im.alt; lb.hidden = false;
      GP.openOv('lb', function () { lb.hidden = true; });
      return;
    }
    if (t.closest('#lb')) { GP.closeOv('lb'); return; }
    if ((b = t.closest('[data-theme-set]'))) { var th = b.getAttribute('data-theme-set'); store('gp-theme', th === 'auto' ? '' : th); applyTheme(th); return; }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && ovStack.length) GP.closeOv(ovStack[ovStack.length - 1].id); });
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  totop.addEventListener('click', function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
  });

  /* ---------- weight input: save on every keystroke (a locked phone never loses it) ---------- */
  $all('.wt').forEach(function (inp) {
    var key = 'gp-' + inp.id, legacy = load(inp.id);   // older versions saved it without the "gp-" prefix (not backed up / synced)
    var v = load(key) || legacy; if (v) { inp.value = v; if (!load(key)) store(key, v); }
    if (legacy != null) store(inp.id, '');
    inp.addEventListener('input', function () { store(key, inp.value); });
  });

  /* ---------- start ---------- */
  applyTheme(load('gp-theme'));
  onScroll();
  captureTemplates();
  var startIso = load('gp-start');
  if (sd) {
    if (startIso) sd.value = startIso;
    sd.addEventListener('change', function () {
      store('gp-start', sd.value);
      if (!applyStart(sd.value)) setPhase(load('gp-phase') || 'p1');
    });
  }
  if (!(startIso && applyStart(startIso))) {
    if (!startIso) applyStart('');
    setPhase(load('gp-phase') || 'p1');
  }
  if (window.matchMedia && window.matchMedia('(max-width: 700px)').matches) { $all('details.gripsec').forEach(function (d) { d.open = false; }); }
  var h0 = (location.hash || '').replace('#', '');
  var first = TABS.indexOf(h0) >= 0 ? h0 : (load('gp-tab') || 'overview');
  show(first, false, false);
  try { history.replaceState({ tab: curTab }, '', '#' + curTab); } catch (e) {}

  if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost')) {
    window.addEventListener('load', function () { navigator.serviceWorker.register('sw.js').catch(function () {}); });
  }
})();
