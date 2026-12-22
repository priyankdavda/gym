/* The big exercise list (data/library.json, free-exercise-db, public domain) on top of the plan.
   Every exercise that is not in the plan is an extra *optional* exercise: it shows in the "Optional exercises"
   list of its day (Din A/B/C), in Muscle focus and in the Body tab, and it gets the same card as a plan exercise
   (sets, weight, reps, history, rest timer, workout mode), so everything is saved and synced the same way.
   The Body tab (tap a muscle on the body) lives here too. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP || !GP.bodymap) return;
  var $ = GP.$, $all = GP.$all, B = GP.bodymap;
  var PLAN = {}; try { PLAN = JSON.parse($('#plan-data').textContent); } catch (e) {}
  var PLANEX = PLAN.ex || [];
  var LIB = null, MAP = {}, loading = null;
  var EXTRA = { A: [], B: [], C: [] };     // extra exercises of each day
  var opt = { A: { limit: 20, pin: null }, B: { limit: 20, pin: null }, C: { limit: 20, pin: null } };
  var sel = [], eq = '', q = '', limit = 30, picked = [], openId = null;
  var EQ = [['', 'Sab'], ['dumbbell', 'Dumbbell'], ['barbell', 'Barbell'], ['machine', 'Machine'], ['cable', 'Cable'], ['body only', 'Bina saaman'], ['other', 'Aur'], ['stretch', 'Stretching']];
  var MAIN_EQ = { dumbbell: 1, barbell: 1, machine: 1, cable: 1, 'body only': 1 };
  var EQNAME = { dumbbell: 'Dumbbell', barbell: 'Barbell', machine: 'Machine', cable: 'Cable', 'body only': 'Body weight' };
  // the plan counts weekly volume in bigger groups
  var GROUP = { chest: 'chest', lats: 'back', 'middle back': 'back', 'lower back': 'back', traps: 'back', shoulders: 'shoulders', neck: 'shoulders', biceps: 'biceps', forearms: 'biceps', triceps: 'triceps',
    quadriceps: 'quads', adductors: 'quads', hamstrings: 'hams', glutes: 'glutes', abductors: 'glutes', calves: 'calves', abdominals: 'core' };
  // which day's optional list an exercise goes to (by its main muscle)
  var DAY = { chest: 'A', triceps: 'A', lats: 'B', 'middle back': 'B', 'lower back': 'B', traps: 'B', biceps: 'B', forearms: 'B', neck: 'B', abdominals: 'B',
    quadriceps: 'C', hamstrings: 'C', glutes: 'C', calves: 'C', adductors: 'C', abductors: 'C', shoulders: 'C' };

  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function T(s) { return window.T ? window.T(s) : s; }
  function mnames(a) { return (a || []).map(function (m) { return T(B.names[m] || m); }).join(', '); }
  function mnamesRaw(a) { return (a || []).map(function (m) { return B.names[m] || m; }).join(', '); }

  function load() {
    if (LIB) return Promise.resolve();
    if (!loading) loading = fetch('data/library.json?v=1').then(function (r) { if (!r.ok) throw new Error('http'); return r.json(); })
      .then(function (list) { LIB = list; list.forEach(function (e) { MAP[e.id] = e; }); register(); })
      .catch(function (err) { if (!LIB) loading = null; throw err; });
    return loading;
  }
  function planOf(libId) { return PLANEX.filter(function (p) { return p.id === libId; })[0]; }
  function elId(libId) { var p = planOf(libId); return p ? p.e : 'ex-X-' + libId; }
  function photo(e, i) {
    if (planOf(e.id)) return 'img/' + e.id + '_' + i + '.jpg';
    return e.img ? 'img/lib/' + e.id + '-' + Math.min(i, e.img - 1) + '.jpg' : 'icons/icon-192.png';
  }
  function kind(e) { return e.c === 'stretching' ? 'stretch' : e.c === 'cardio' ? 'cardio' : 'lift'; }
  function repsOf(e) { return { stretch: '2 × 20–30 sec', cardio: '2 × 5–10 min', lift: '2 × 10–12' }[kind(e)]; }
  function restOf(e) { return kind(e) === 'stretch' ? 30 : 60; }
  function eqCode(e) { return kind(e) === 'stretch' ? 'st' : ({ dumbbell: 'db', machine: 'mc', cable: 'mc', 'body only': 'bw', barbell: 'bb' })[e.eq] || 'ot'; }
  function used(e) { return GP.load('gp-hist-' + e.id) ? 1 : 0; }
  // the ones already done first, then normal gym exercises with common equipment, stretching last
  function byUse(a, b) {
    return used(b) - used(a) || (a.c === 'stretching') - (b.c === 'stretching') || (b.c === 'strength') - (a.c === 'strength') || (MAIN_EQ[b.eq] || 0) - (MAIN_EQ[a.eq] || 0) || a.n.localeCompare(b.n);
  }

  /* ---------- once the list is here: add the extras to the plan's lists ---------- */
  function register() {
    var entries = [];
    LIB.filter(function (e) { return !planOf(e.id); }).sort(byUse).forEach(function (e) {
      var d = DAY[e.m[0]]; if (!d) return;
      EXTRA[d].push(e);
      var g = [], s = [];
      e.m.forEach(function (m) { var x = GROUP[m]; if (x && g.indexOf(x) < 0) g.push(x); });
      (e.m2 || []).forEach(function (m) { var x = GROUP[m]; if (x && g.indexOf(x) < 0 && s.indexOf(x) < 0) s.push(x); });
      entries.push({ e: 'ex-X-' + e.id, id: e.id, n: e.n, g: g, s: s, t: repsOf(e), r: restOf(e) + ' sec', d: d, o: kind(e) === 'stretch' ? 3 : 2, q: eqCode(e), ph: photo(e, 0) });
    });
    if (GP.addExercises) GP.addExercises(entries);
    ['A', 'B', 'C'].forEach(function (d) { buildTools(d); renderOpt(d); });
    tagGroups();
  }

  /* ---------- the card of an extra exercise (same parts as a plan card) ---------- */
  // opt = a row of the 6-day plan (js/ppl.js): it gets its own card, weight and history (name "P-<day>-<id>"), never shared with Din A/B/C or the Body tab
  function cardFor(id, opt) {
    var el = document.getElementById(opt ? 'ex-P-' + opt.key : elId(id)); if (el) return el;
    var e = MAP[id]; if (!e) return null;
    var cid = opt ? 'ex-P-' + opt.key : 'ex-X-' + id, name = opt ? 'P-' + opt.key : id, k = kind(e), rest = opt ? opt.rest : restOf(e), nsets = opt ? opt.sets : 2;
    var start = k === 'stretch' ? 'Bina weight, aaram se' : e.eq === 'body only' ? 'Sirf body weight' : 'Halke weight se shuru karein';
    var sets = (function (c) { var a = []; for (var i = 1; i <= c; i++) a.push(i); return a; })(nsets).map(function (n) { return '<button type="button" class="setb" data-n="' + n + '" aria-pressed="false" aria-label="Set ' + n + ' ho gaya">' + n + '</button>'; }).join('');
    var pics = e.img ? '<div class="pics">' + [0, 1].map(function (i) { return '<figure><img src="' + photo(e, i) + '" alt="' + esc(e.n) + '" loading="lazy" width="400" height="300"><figcaption>' + (i ? 'End' : 'Shuru') + '</figcaption></figure>'; }).join('') + '</div>' : '';
    var box = document.createElement('div');
    box.innerHTML = '<article class="ex" id="' + cid + '" data-id="' + cid + '" data-name="' + name + '" data-top="' + (opt ? opt.top : k === 'lift' ? 12 : 0) + '" data-sets="' + nsets + '"' + (opt ? ' data-nocap="1"' : '') + ' data-rest="' + rest + '">' + pics +
      '<div class="body"><header class="exh"><h3><span class="n">+</span>' + esc(e.n) + '<span class="tag">' + (opt ? 'Plan' : 'Option') + '</span></h3><p class="exsub">' + esc(mnamesRaw(e.m)) + '</p><a class="vid" href="https://www.youtube.com/results?search_query=' + encodeURIComponent(e.n + ' exercise proper form') + '" target="_blank" rel="noopener noreferrer">▶ Form video dekhein</a></header>' +
      '<dl class="specs"><div><dt>Sets × Reps</dt><dd>' + (opt ? opt.reps : repsOf(e)) + '</dd></div><div><dt>Rest</dt><dd>' + rest + ' sec</dd></div><div class="wide"><dt>Shuru ka weight</dt><dd>' + start + '</dd></div></dl>' +
      '<div class="log"><div class="setrow"><span class="ml2">Sets</span>' + sets + '<button type="button" class="timerb" data-rest="' + rest + '">⏱ Rest ' + rest + ' sec</button></div>' +
      '<div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-' + cid + '" placeholder="0"></label><label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-' + cid + '" placeholder="0"></label></div>' +
      '<p class="hist" aria-live="polite"></p><p class="wup"></p></div>' +
      '<details class="sec" open><summary>Muscle diagram</summary>' + B.html({ main: e.m, help: e.m2, small: true }) +
      '<div class="muscles"><div class="mrow"><span class="ml">Mukhya (laal)</span>' + e.m.map(function (m) { return '<span class="mchip p">' + esc(B.names[m] || m) + '</span>'; }).join('') + '</div>' +
      (e.m2.length ? '<div class="mrow"><span class="ml">Madad (hara)</span>' + e.m2.map(function (m) { return '<span class="mchip s">' + esc(B.names[m] || m) + '</span>'; }).join('') + '</div>' : '') + '</div></details>' +
      (e.i.length ? '<details class="sec"><summary>Steps</summary><ol class="steps" lang="en">' + e.i.map(function (s) { return '<li>' + esc(s) + '</li>'; }).join('') + '</ol></details>' : '') +
      '</div></article>';
    el = box.firstChild;
    el.hidden = true;
    $('#bd-cards').appendChild(el);   // parked here until a list shows it
    var wt = $('.wt', el), key = 'gp-' + wt.id;
    wt.value = GP.load(key) || '';
    wt.addEventListener('input', function () { GP.store(key, wt.value); });
    if (GP.initHist) GP.initHist(el);
    GP.refreshEx(el);
    return el;
  }
  // workout mode needs the cards to exist on the page
  GP.ensureCards = function (ids) {
    ids.forEach(function (x) { if (x.indexOf('ex-X-') === 0) { var c = cardFor(x.slice(5)); if (c) GP.refreshEx(c); } });
  };

  /* ---------- "Optional exercises" of Din A/B/C ---------- */
  function optSec(d) { return $('#din-' + d.toLowerCase() + ' .optsec'); }
  function optFilter(sec) { var b = $('.filters button.on', sec); return b ? b.getAttribute('data-filter') : 'all'; }
  function optQuery(sec) { var i = $('.optq', sec); return i ? i.value.trim().toLowerCase() : ''; }
  function buildTools(d) {
    var sec = optSec(d); if (!sec || $('.optq', sec)) return;
    var filters = $('.filters', sec), list = $('.optlist', sec);
    [['bb', 'Barbell'], ['ot', 'Aur'], ['st', 'Stretching']].forEach(function (x) {
      var b = document.createElement('button'); b.type = 'button'; b.setAttribute('data-filter', x[0]); b.textContent = x[1]; filters.appendChild(b);
    });
    var inp = document.createElement('input');
    inp.type = 'search'; inp.className = 'optq'; inp.placeholder = 'Exercise dhoondhein'; inp.setAttribute('aria-label', 'Exercise dhoondhein'); inp.autocomplete = 'off';
    list.parentNode.insertBefore(inp, list);
    var more = document.createElement('button'); more.type = 'button'; more.className = 'btns optmore'; more.setAttribute('data-opt-more', d); more.textContent = 'Aur dikhayein';
    var none = document.createElement('p'); none.className = 'muted2 optnone'; none.textContent = 'Is naam ya filter ka koi exercise nahi mila.'; none.hidden = true;
    list.parentNode.insertBefore(none, list.nextSibling);
    list.parentNode.insertBefore(more, none.nextSibling);
    inp.addEventListener('input', function () { opt[d].limit = 20; opt[d].pin = null; renderOpt(d); });
  }
  function optRow(e) {
    var det = document.createElement('details');
    det.className = 'opt'; det.setAttribute('data-eq', eqCode(e)); det.setAttribute('data-lib', e.id);
    det.innerHTML = '<summary><img src="' + photo(e, 0) + '" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>' + esc(e.n) + '</strong><small>' + esc(mnamesRaw(e.m)) + ' · ' + repsOf(e) + '</small></span><span class="eqp">' + esc(EQNAME[e.eq] || 'Aur') + '</span></summary>';
    return det;
  }
  function renderOpt(d) {
    var sec = optSec(d); if (!sec || !LIB) return;
    var list = $('.optlist', sec), f = optFilter(sec), text = optQuery(sec), s = opt[d];
    var open = {};
    $all('details.opt[data-lib]', list).forEach(function (det) {
      var id = det.getAttribute('data-lib'); if (det.open) open[id] = 1;
      var c = $('.ex', det); if (c) { c.hidden = true; $('#bd-cards').appendChild(c); }   // keep the card, only the row is redrawn
      list.removeChild(det);
    });
    var shown = 0;
    $all('details.opt', list).forEach(function (det) {   // the plan's own optional ones
      var ok = (f === 'all' || det.getAttribute('data-eq') === f) && (!text || $('summary strong', det).textContent.toLowerCase().indexOf(text) >= 0);
      det.hidden = !ok; if (ok) shown++;
    });
    var all = EXTRA[d].filter(function (e) { return (f === 'all' || eqCode(e) === f) && (!text || e.n.toLowerCase().indexOf(text) >= 0); });
    var page = all.slice(0, s.limit);
    if (s.pin && !page.some(function (e) { return e.id === s.pin; }) && MAP[s.pin]) page.unshift(MAP[s.pin]);
    page.forEach(function (e) {
      var det = optRow(e); list.appendChild(det);
      if (open[e.id]) { det.open = true; dock(det); }
    });
    $('.optmore', sec).hidden = all.length <= s.limit;
    $('.optnone', sec).hidden = shown + page.length > 0;
    var count = $('.opth span', sec); if (count) count.textContent = '(' + ($all('details.opt:not([data-lib])', list).length + EXTRA[d].length) + ')';
  }
  // put the card inside its opened row
  function dock(det) {
    var c = cardFor(det.getAttribute('data-lib')); if (!c) return;
    c.hidden = false; if (c.parentNode !== det) det.appendChild(c);
    GP.refreshEx(c);
  }
  document.addEventListener('toggle', function (e) {
    var det = e.target;
    if (det.open && det.matches && det.matches('details.opt[data-lib]')) dock(det);
  }, true);

  // open an exercise where it lives in the day list
  GP.jumpTo = function (x) {
    var day = x.d, extra = x.o >= 2;
    GP.show('din-' + day.toLowerCase(), true, true);
    var sec = optSec(day);
    if (sec && x.o) {   // optional ones: no filter or search may hide it
      var all = $('.filters [data-filter="all"]', sec), inp = $('.optq', sec);
      $all('.filters button', sec).forEach(function (b) { b.classList.toggle('on', b === all); });
      if (inp) inp.value = '';
      opt[day].pin = extra ? x.id : null;
      if (LIB) renderOpt(day); else $all('details.opt', sec).forEach(function (det) { det.hidden = false; });
    }
    var det = extra ? $('details.opt[data-lib="' + x.id + '"]', sec) : null;
    if (!extra) { var el0 = document.getElementById(x.e); det = el0 && el0.closest('details.opt'); }
    if (det) { det.open = true; if (extra) dock(det); }
    setTimeout(function () { var el = det || document.getElementById(x.e); if (el) el.scrollIntoView({ block: 'start', behavior: 'smooth' }); }, 80);
  };

  /* ---------- weekly volume: remember the muscle group of every extra exercise that has history ---------- */
  function tagGroups() {
    if (!LIB) return;
    var names = [];
    try { for (var i = 0; i < localStorage.length; i++) { var k = localStorage.key(i); if (k && k.indexOf('gp-hist-') === 0) names.push(k.slice(8)); } } catch (e) {}
    names.forEach(function (n) {
      var e = MAP[n]; if (!e || planOf(n) || kind(e) !== 'lift') return;
      var g = GROUP[e.m[0]]; if (g && GP.load('gp-xg-' + n) !== g) GP.store('gp-xg-' + n, g);
    });
  }

  /* ---------- Body tab ---------- */
  var body = $('#body');
  // a plan exercise is called what it is called in Din A/B/C
  function nameOf(e) { var p = planOf(e.id); return p ? p.n : e.n; }
  function fits(e) {
    if (eq === 'stretch') { if (e.c !== 'stretching') return false; }
    else {
      if (e.c === 'stretching') return false;
      if (eq === 'other' ? MAIN_EQ[e.eq] : eq && e.eq !== eq) return false;
    }
    if (q && (nameOf(e) + ' ' + e.n).toLowerCase().indexOf(q) < 0) return false;
    return true;
  }
  function inSelection(e) { return q || !sel.length || e.m.some(function (m) { return sel.indexOf(m) >= 0; }); }
  function dayOf(e) { var p = planOf(e.id); return p ? p.d : DAY[e.m[0]]; }
  function row(e) {
    var on = picked.indexOf(e.id) >= 0;
    return '<div class="fx bdx' + (on ? ' on' : '') + '"><img src="' + photo(e, 0) + '" alt="" loading="lazy" width="64" height="48">' +
      '<button type="button" class="bd-name" data-bd-open="' + e.id + '"><strong>' + esc(nameOf(e)) + '</strong><small>' + esc(mnames(e.m)) + ' · ' + esc(e.eq) + (dayOf(e) ? ' · Din ' + dayOf(e) : '') + '</small></button>' +
      '<button type="button" class="fxc" data-bd-pick="' + e.id + '" role="checkbox" aria-checked="' + on + '" aria-label="Workout ke liye chunein"></button></div>';
  }
  function renderList() {
    var box = $('#bd-list'); if (!box || !LIB) return;
    var title = $('#bd-title'), name = q ? T('Search') : sel.length ? mnames(sel) : T('Muscle chunein');
    title.textContent = name;
    $('#bd-res').classList.toggle('idle', !sel.length && !q);   // nothing chosen yet: hide the filters
    if (!sel.length && !q) { box.innerHTML = '<p class="muted2">Body par muscle chhuein, uski exercise yahan aa jayengi.</p>'; return; }
    // one list: the plan's exercises on top, then all the others
    var rank = function (e) { var p = planOf(e.id); return p ? p.o : 2; };
    var all = LIB.filter(function (e) { return inSelection(e) && fits(e); }).sort(function (a, b) { return rank(a) - rank(b) || byUse(a, b); });
    title.textContent = name + ' · ' + all.length + ' exercise';
    var h = all.slice(0, limit).map(row).join('');
    if (all.length > limit) h += '<button type="button" class="btns" data-bd-more>Aur dikhayein</button>';
    box.innerHTML = h || '<p class="muted2">Is muscle ke liye koi exercise nahi mila.</p>';
  }
  function renderBar() {
    var n = picked.length;
    $('#bd-count').textContent = n ? n + ' ' + T('exercise chune') : '';
    $('#bd-bar').hidden = !n;
    $('#bd-bar').classList.toggle('has', n > 0);
  }
  function renderPick() {
    var rows = ['#bd-chips', '#bd-eq'].map(function (s) { var r = $(s); return r ? r.scrollLeft : 0; });   // the chip rows swipe sideways: keep their place
    $('#bd-map').innerHTML = B.html({ selected: sel, tap: true });
    $('#bd-chips').innerHTML = Object.keys(B.names).map(function (m) { return '<button type="button" data-bd-m="' + m + '" aria-pressed="' + (sel.indexOf(m) >= 0) + '">' + B.names[m] + '</button>'; }).join('');
    $('#bd-eq').innerHTML = EQ.map(function (x) { return '<button type="button" data-bd-eq="' + x[0] + '" aria-pressed="' + (eq === x[0]) + '">' + x[1] + '</button>'; }).join('');
    ['#bd-chips', '#bd-eq'].forEach(function (s, i) { var r = $(s); if (r) r.scrollLeft = rows[i]; });
    var on = $('#bd-chips [aria-pressed="true"]');   // a muscle picked on the figure: show its chip too
    if (on) { var c = $('#bd-chips'), x = on.offsetLeft - (c.clientWidth - on.offsetWidth) / 2; if (c.scrollWidth > c.clientWidth && (on.offsetLeft < c.scrollLeft + 8 || on.offsetLeft + on.offsetWidth > c.scrollLeft + c.clientWidth - 40)) c.scrollLeft = Math.max(0, x); }
  }
  function render() {
    renderPick(); renderBar();
    if (!LIB) {
      $('#bd-list').innerHTML = '<p class="muted2">Exercise list aa rahi hai…</p>';
      load().then(render, function () { $('#bd-list').innerHTML = '<p class="muted2">List load nahi hui. Internet check karke dobara Body dabayein.</p>'; });
      return;
    }
    renderList();
  }
  var backTo = null;   // the tab an exercise was opened from ("Best exercises"): the back button returns there
  function showList() {
    openId = null; backTo = null; $('#bd-back').textContent = '‹ List par wapas';
    $('#bd-pickview').hidden = false; $('#bd-view').hidden = true;
    $all('#bd-cards > .ex').forEach(function (c) { c.hidden = true; });
    $('#bd-slot').innerHTML = '';
    renderList(); renderBar();
  }
  function openExercise(id, opt) {
    var p = opt ? null : planOf(id);
    if (p) { GP.jumpTo(p); return; }   // plan exercises keep their place in Din A/B/C
    var card = cardFor(id, opt); if (!card) return;
    var wasOpen = openId; openId = opt ? 'P-' + opt.key : id;
    $('#bd-back').textContent = backTo ? '‹ Best exercises par wapas' : '‹ List par wapas';
    if (card.parentNode !== $('#bd-cards')) $('#bd-cards').appendChild(card);
    $all('#bd-cards > .ex').forEach(function (c) { c.hidden = c !== card; });
    $('#bd-pickview').hidden = true; $('#bd-view').hidden = false;
    GP.refreshEx(card);
    window.scrollTo(0, 0);
    if (!wasOpen) GP.openOv('bdx', showList);
  }

  function scrollBehavior() { return document.documentElement.getAttribute('data-motion') === 'low' ? 'auto' : 'smooth'; }
  // one muscle at a time, and go straight to its list (on a phone it is below the figures)
  function toggle(m) {
    sel = sel[0] === m ? [] : [m];
    if (sel.length) B.reveal(m);   // a muscle that is only on the back: turn the figure round
    q = ''; $('#bd-q').value = '';
    limit = 30; renderPick(); renderList();
    if (sel.length) $('#bd-res').scrollIntoView({ block: 'start', behavior: scrollBehavior() });
  }
  if (body) {
    body.addEventListener('click', function (e) {
      var t = e.target, b;
      if ((b = t.closest('#bd-map [data-bm]'))) { toggle(b.getAttribute('data-bm')); return; }
      if ((b = t.closest('[data-bd-m]'))) { toggle(b.getAttribute('data-bd-m')); return; }
      if ((b = t.closest('[data-bd-eq]'))) { eq = b.getAttribute('data-bd-eq'); limit = 30; renderPick(); renderList(); return; }
      if ((b = t.closest('[data-bd-open]'))) { openExercise(b.getAttribute('data-bd-open')); return; }
      if ((b = t.closest('[data-bd-pick]'))) {
        var id = b.getAttribute('data-bd-pick'), i = picked.indexOf(id);
        if (i >= 0) picked.splice(i, 1); else picked.push(id);
        b.setAttribute('aria-checked', i < 0); b.closest('.fx').classList.toggle('on', i < 0); renderBar(); return;
      }
      if (t.closest('[data-bd-more]')) { limit += 30; renderList(); return; }
      if (t.closest('#bd-up')) { window.scrollTo({ top: 0, behavior: scrollBehavior() }); return; }
      if (t.closest('#bd-back')) { var rt = backTo; GP.closeOv('bdx'); if (rt) setTimeout(function () { GP.show(rt, true, true); }, 120); return; }
      if (t.closest('#bd-go')) {
        var ids = picked.map(elId);
        GP.ensureCards(ids);
        var parts = [];   // the picked ones may come from several muscles
        picked.forEach(function (x) { var m = MAP[x] && MAP[x].m[0]; if (m && parts.indexOf(m) < 0) parts.push(m); });
        if (ids.length) GP.workout.openList(ids, T('Body workout') + (parts.length ? ' · ' + mnames(parts) : ''));
      }
    });
    $('#bd-q').addEventListener('input', function () { q = this.value.trim().toLowerCase(); limit = 30; renderList(); });
  }

  document.addEventListener('click', function (e) {
    var t = e.target, b;
    // the filter buttons (app.js hides the plan rows first) and "show more" of the optional lists
    if ((b = t.closest('.optsec [data-filter]'))) {
      var d0 = b.closest('.panel-tab').getAttribute('data-key'); if (opt[d0]) { opt[d0].limit = 20; opt[d0].pin = null; renderOpt(d0); }
    } else if ((b = t.closest('[data-opt-more]'))) {
      var d1 = b.getAttribute('data-opt-more'); opt[d1].limit += 30; renderOpt(d1);
    } else if ((b = t.closest('[data-reset]'))) {   // "reset" of a day also clears the ticks of extra cards that are not on screen
      var day = b.getAttribute('data-reset');
      EXTRA[day] && EXTRA[day].forEach(function (x) { GP.store('gp-s-ex-X-' + x.id + '-1', ''); GP.store('gp-s-ex-X-' + x.id + '-2', ''); var c = document.getElementById('ex-X-' + x.id); if (c) GP.refreshEx(c); });
    }
    if (t.closest('.setb, [data-wm-set], #wm-go, #dr-save')) setTimeout(tagGroups, 60);
    if (openId && t.closest('#bnav [data-go="body"], #tabs [data-go="body"]')) GP.closeOv('bdx');   // "Body" again goes back to the list
  });

  window.addEventListener('gp-lang', function () { if (LIB && shown) { renderPick(); renderList(); renderBar(); } });

  // used by the "Best exercise" tab: photo, name and "open the card"
  GP.lib = {
    ready: load, get: function (id) { return MAP[id]; }, photo: photo,
    open: function (id) {
      var p = planOf(id); if (p) { GP.jumpTo(p); return; }   // plan exercises keep their place in Din A/B/C
      GP.show('body', true, true); backTo = 'best';
      load().then(function () { openExercise(id); }, function () { GP.snack && GP.snack('List load nahi hui. Internet check karein.', 'err'); });
    },
    // a row of the 6-day plan: its own card, not linked to Din A/B/C
    openPlan: function (opt) {
      GP.show('body', true, true); backTo = 'best';
      load().then(function () { openExercise(opt.id, opt); }, function () { GP.snack && GP.snack('List load nahi hui. Internet check karein.', 'err'); });
    }
  };

  var shown = false;
  function onTab(id) {
    if (id !== 'body' && openId) GP.closeOv('bdx');
    if (id === 'body') { if (!shown) { shown = true; render(); } else if (!LIB) render(); }
    if (id.indexOf('din-') === 0) {
      if (!LIB) load().catch(function () {});
      $all('#' + id + ' details.opt[data-lib][open]').forEach(dock);   // the card may have been shown somewhere else
    }
  }
  GP.hooks.push(onTab);
  var active = $('.panel-tab.active');
  if (active) onTab(active.getAttribute('data-tab'));
  setTimeout(function () { load().catch(function () {}); }, 200);
})();
