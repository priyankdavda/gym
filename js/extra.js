/* Extras: change today's plan / skip a day, Din ka record (log a day later or from home), Muscle focus,
   quick actions on the dashboard, and the display switches (Kam motion, Compact list). */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all, iso = GP.iso;
  function T(s) { return window.T ? window.T(s) : s; }
  var PLAN = {}; try { PLAN = JSON.parse($('#plan-data').textContent); } catch (e) {}
  var EX = PLAN.ex || [], NAMES = PLAN.names || {}, root = document.documentElement;
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function today() { return iso(new Date()); }
  function addDays(d, n) { return new Date(d.getFullYear(), d.getMonth(), d.getDate() + n); }
  function hget(d) { return GP.jget('gp-h-' + d, {}); }
  function hset(d, o) { GP.store('gp-h-' + d, JSON.stringify(o)); }
  function num(v) { var n = parseFloat(String(v).replace(',', '.')); return isFinite(n) ? n : null; }
  function snack(t, k, sub) { if (GP.snack) GP.snack(T(t), k, sub); }
  function refreshAll() { try { GP.refreshAll && GP.refreshAll(); GP.renderToday && GP.renderToday(); window.dispatchEvent(new Event('focus')); } catch (e) {} }

  /* ---------- sheets (share the Back button with every other overlay) ---------- */
  function openSheet(id) {
    var el = $('#' + id); if (!el || !el.hidden) return;
    el.hidden = false; document.body.classList.add('nosroll');
    GP.openOv(id, function () { el.hidden = true; if (!$all('.sheet').some(function (s) { return !s.hidden; })) document.body.classList.remove('nosroll'); });
  }
  function closeSheet(id, after) {
    var el = $('#' + id);
    if (!el || el.hidden) { if (after) after(); return; }
    GP.closeOv(id); if (after) setTimeout(after, 190);
  }

  /* ---------- history helpers (same format the workout mode writes) ---------- */
  function histAdd(name, date, sets) {
    var k = 'gp-hist-' + name, all = GP.jget(k, []); all = Array.isArray(all) ? all.filter(function (e) { return e && e.d && e.d !== date; }) : [];
    if (sets.some(Boolean)) all.push({ d: date, s: sets });
    all.sort(function (a, b) { return a.d < b.d ? -1 : 1; }); all = all.slice(-40);
    GP.store(k, all.length ? JSON.stringify(all) : '');
  }
  function lastSet(name) {
    var all = GP.jget('gp-hist-' + name, []); if (!Array.isArray(all) || !all.length) return {};
    var e = all[all.length - 1], s = (e.s && e.s.filter(Boolean)[0]) || (e.w != null || e.r != null ? { w: e.w, r: e.r } : null); return s || {};
  }
  function setWeight(date, w) {
    var log = GP.jget('gp-log', []); log = Array.isArray(log) ? log : [];
    var cur = log.filter(function (x) { return x && x.d === date; })[0];
    if (!cur) { cur = { d: date, w: null, c: null }; log.push(cur); }
    cur.w = w; GP.store('gp-log', JSON.stringify(log));
  }
  function nsets(t) { var m = String(t).match(/(\d+)/); return m ? +m[1] : 2; }

  /* =================================================================== plan sheet */
  var LABEL = { A: 'Chest + Triceps', B: 'Back + Biceps', C: 'Legs + Shoulders' };
  function openPlan() {
    var now = new Date(), t = GP.plan.typeFor(now) || (GP.weekTypes ? GP.weekTypes()[(now.getDay() + 6) % 7] : null), names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $('#ps-sub').textContent = T(names[(now.getDay() + 6) % 7]) + ' · ' + (LABEL[t] ? T('Din') + ' ' + t : (t === 'walk' ? T('Walk') : t === 'rest' ? T('Rest') : '–'));
    $all('#ps-alt [data-alt]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-alt') === t ? 'true' : 'false'); });
    $('#ps-why').value = ''; openSheet('plansheet');
  }
  function skipDay(date) {
    var k = iso(date), o = hget(k), why = $('#ps-why').value.trim();
    o.sk = 1; delete o.tr; delete o.sets; delete o.q; delete o.qu; if (why) o.nt = why; hset(k, o);
    var t = GP.plan.typeFor(date), moved = !!(LABEL[t] && GP.plan.addMiss(k));
    snack(moved ? 'Theek hai. Ye workout agle training din par shift ho gaya.' : 'Theek hai, note ho gaya.', 'ok');
    closeSheet('plansheet', refreshAll);
  }
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if (t.closest('[data-plan]')) { openPlan(); return; }
    if ((b = t.closest('[data-sheet-close]'))) { closeSheet(b.getAttribute('data-sheet-close')); return; }
    if ((b = t.closest('#ps-alt [data-alt]'))) {
      var ty = b.getAttribute('data-alt'), k = today(), o = hget(k); delete o.sk; hset(k, o); GP.plan.removeMiss(k); GP.plan.setAlt(k, ty);
      snack('Aaj ka plan badal gaya: Din ' + ty + ' · ' + LABEL[ty], 'ok'); closeSheet('plansheet', refreshAll); return;
    }
    if ((b = t.closest('[data-ps]'))) {
      var a = b.getAttribute('data-ps');
      if (a === 'focus') closeSheet('plansheet', openMuscleTab);
      else if (a === 'record') closeSheet('plansheet', function () { openRecord(today()); });
      else if (a === 'skip') skipDay(new Date());
      else if (a === 'skipy') skipDay(addDays(new Date(), -1));
      else if (a === 'reset') { var k2 = today(), o2 = hget(k2); delete o2.sk; hset(k2, o2); GP.plan.removeMiss(k2); GP.plan.setAlt(k2, null); snack('Aaj ka plan wapas normal.', 'ok'); closeSheet('plansheet', refreshAll); }
      return;
    }
    if (t.closest('[data-open-record]')) { var run = function () { openRecord(today()); }; if (GP.workout && GP.workout.isOpen()) { GP.closeOv('wm'); setTimeout(run, 200); } else run(); return; }
    if (t.closest('[data-focus]')) { openMuscleTab(); return; }
    if ((b = t.closest('[data-qa]'))) { quick(b.getAttribute('data-qa')); return; }
    if ((b = t.closest('[data-sw]'))) { toggleSwitch(b.getAttribute('data-sw')); return; }
  });

  /* =================================================================== quick actions */
  function quick(a) {
    if (a === 'workout') {
      var go = $('#today [data-wm]'); if (go) go.click(); else openPlan();
    } else if (a === 'record') openRecord(today());
    else if (a === 'focus') openMuscleTab();
    else if (a === 'warm' || a === 'release') { if (GP.wuStart) GP.wuStart(a === 'warm' ? 'warm-today' : 'cool-today'); }
    else if (a === 'cardio') { if (GP.cardio) GP.cardio.open(); }
    else if (a === 'plan') openPlan();
    else if (a === 'water') {
      var k = today(), o = hget(k); o.water = Math.min(40, (o.water || 0) + 1); hset(k, o);
      snack(T('Pani') + ': ' + o.water + ' / 12 ' + T('glass'), 'ok'); refreshAll();
    } else if (a === 'weight') {
      var log = GP.jget('gp-log', []), cur = Array.isArray(log) ? log.filter(function (x) { return x.d === today(); })[0] : null;
      $('#ws-w').value = cur && cur.w != null ? cur.w : ''; $('#ws-msg').textContent = ''; $('#ws-sub').textContent = new Date().toDateString(); openSheet('wsheet'); setTimeout(function () { $('#ws-w').focus(); }, 250);
    }
  }
  $('#ws-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var w = num($('#ws-w').value), m = $('#ws-msg');
    if (w == null || w < 20 || w > 400) { m.textContent = T('Weight 20 se 400 kg ke beech daalein.'); m.classList.add('bad'); return; }
    setWeight(today(), w); snack('Weight save ho gaya: ' + w + ' kg', 'ok'); closeSheet('wsheet', refreshAll);
  });

  /* =================================================================== muscle focus: own tab (#muscle) + a pick sheet (#focus) for the day record */
  var ORDER = ['chest', 'back', 'shoulders', 'biceps', 'triceps', 'quads', 'hams', 'glutes', 'calves', 'core'];
  var PRESETS = [['Push', ['chest', 'shoulders', 'triceps']], ['Pull', ['back', 'biceps']], ['Legs', ['quads', 'hams', 'glutes', 'calves']], ['Core', ['core']]];
  function gname(g) { return NAMES[g] || g; }
  function exById(id) { return EX.filter(function (x) { return x.e === id; })[0]; }
  function makeFocus(P) {
    var f = { P: P, sel: [], picked: [], mode: 'workout', onPick: null, q: '', limit: 30 };
    function el(k) { return $('#' + P + '-' + k); }
    f.matches = function () {
      var q = f.q.toLowerCase(), prim = [], sec = [], seen = {};
      EX.forEach(function (e) {
        if (q && e.n.toLowerCase().indexOf(q) < 0) return;
        if (seen[e.id]) return; seen[e.id] = 1;   // Plank is on Din A and Din C: show it once
        if (e.g.some(function (g) { return f.sel.indexOf(g) >= 0; })) prim.push(e);
        else if (e.s.some(function (g) { return f.sel.indexOf(g) >= 0; })) sec.push(e);
      });
      var byMain = function (a, b) { return a.o - b.o; };
      return { prim: prim.sort(byMain), sec: sec.sort(byMain) };
    };
    f.render = function () {
      if (!el('chips')) return;
      el('presets').innerHTML = PRESETS.map(function (p) { return '<button type="button" data-fp="' + p[0] + '" class="' + (p[1].every(function (g) { return f.sel.indexOf(g) >= 0; }) ? 'on' : '') + '">' + p[0] + '</button>'; }).join('') + '<button type="button" data-fp="clear">Saaf karein</button>';
      el('chips').innerHTML = ORDER.map(function (g) { return '<button type="button" data-fg="' + g + '" aria-pressed="' + (f.sel.indexOf(g) >= 0) + '">' + esc(gname(g)) + '</button>'; }).join('');
      var m = f.matches(), html = '';
      function row(e) {
        var on = f.picked.indexOf(e.e) >= 0, gs = e.g.map(gname).join(', ');
        return '<div class="fx' + (on ? ' on' : '') + '" data-e="' + e.e + '" role="checkbox" aria-checked="' + on + '" tabindex="0"><img src="' + (e.ph || 'img/' + e.id + '_0.jpg') + '" alt="" loading="lazy" width="64" height="48" draggable="false"><span class="fxn"><strong>' + esc(e.n) + '</strong><small>' + esc(gs) + ' · ' + esc(e.t) + (e.o ? ' · Optional' : ' · Main plan') + '</small></span><span class="fxc" aria-hidden="true"></span><button type="button" class="fxi" data-fx-info="' + e.e + '" aria-label="Details">i</button></div>';
      }
      // the plan's exercises are all shown, the many extra ones a page at a time
      var more = false;
      function page(list) { var n = 0; return list.filter(function (e) { if (e.o < 2) return true; if (n++ < f.limit) return true; more = true; return false; }); }
      if (f.sel.length) {
        html += m.prim.length ? '<h3 class="fch">' + T('Seedha in muscles ke exercise') + ' (' + m.prim.length + ')</h3>' + page(m.prim).map(row).join('') : '<p class="muted2">' + T('Is muscle ke liye koi exercise nahi mila.') + '</p>';
        if (m.sec.length) html += '<h3 class="fch">' + T('Ye bhi madad karte hain') + ' (' + m.sec.length + ')</h3>' + page(m.sec).map(row).join('');
        if (more) html += '<button type="button" class="btns" data-fx-more>Aur dikhayein</button>';
      }
      el('list').innerHTML = html; el('hint').hidden = f.sel.length > 0;
      var n = f.picked.length; el('count').textContent = n ? n + ' ' + T('exercise chune') : '';
      el('go').textContent = f.mode === 'pick' ? T('Jodein') : T('Workout shuru');
      var bar = el('bar'); if (bar) bar.classList.toggle('has', n > 0);
    };
    f.defaultsFor = function (g) {
      var seen = {};
      f.picked.forEach(function (id) { var p = exById(id); if (p) seen[p.id] = 1; });
      return EX.filter(function (e) { if (e.o !== 0 || e.g.indexOf(g) < 0 || seen[e.id]) return false; seen[e.id] = 1; return true; }).slice(0, 4).map(function (e) { return e.e; });
    };
    f.toggleGroup = function (g) {
      var i = f.sel.indexOf(g);
      if (i >= 0) { f.sel.splice(i, 1); f.picked = f.picked.filter(function (id) { var e = exById(id); return e && (e.g.concat(e.s)).some(function (x) { return f.sel.indexOf(x) >= 0; }); }); }
      else { f.sel.push(g); f.defaultsFor(g).forEach(function (id) { if (f.picked.indexOf(id) < 0) f.picked.push(id); }); }
    };
    return f;
  }
  var FT = makeFocus('ft'), FS = makeFocus('fc'), FOCI = { ft: FT, fc: FS };
  function openMuscleTab() { GP.show('muscle', true, true); window.scrollTo(0, 0); }
  function openFocus(o) {   // the sheet: only for choosing exercises (day record)
    FS.sel = []; FS.picked = []; FS.mode = (o && o.mode) || 'pick'; FS.onPick = o && o.onPick; FS.q = '';
    $('#fc-q').value = ''; $('#fc-title').textContent = T('Exercise chunein');
    FS.render(); openSheet('focus');
  }
  GP.openFocus = openFocus; GP.openMuscleTab = openMuscleTab;
  document.addEventListener('click', function (e) {
    var t = e.target, b, rootEl = t.closest('[data-fcroot]'); if (!rootEl) return;
    var f = FOCI[rootEl.getAttribute('data-fcroot')]; if (!f) return;
    if (t.closest('[data-fx-more]')) { f.limit += 30; f.render(); return; }
    if ((b = t.closest('[data-fg]'))) { f.limit = 30; f.toggleGroup(b.getAttribute('data-fg')); f.render(); return; }
    if ((b = t.closest('[data-fp]'))) {
      var p = b.getAttribute('data-fp');
      if (p === 'clear') { f.sel = []; f.picked = []; }
      else { var pre = PRESETS.filter(function (x) { return x[0] === p; })[0][1], all = pre.every(function (g) { return f.sel.indexOf(g) >= 0; }); pre.forEach(function (g) { if (all) { if (f.sel.indexOf(g) >= 0) f.toggleGroup(g); } else if (f.sel.indexOf(g) < 0) f.toggleGroup(g); }); }
      f.render(); return;
    }
    if ((b = t.closest('[data-fx-info]'))) {
      var id = b.getAttribute('data-fx-info'), e0 = exById(id);
      var jump = function () { if (GP.jumpTo) GP.jumpTo(e0); else GP.show('din-' + e0.d.toLowerCase(), true, true); };
      if (f.P === 'fc') closeSheet('focus', jump); else jump();
      return;
    }
    if ((b = t.closest('.fx'))) { var id2 = b.getAttribute('data-e'), i = f.picked.indexOf(id2); if (i >= 0) f.picked.splice(i, 1); else f.picked.push(id2); f.render(); return; }
    if (t.closest('#' + f.P + '-go')) {
      if (!f.picked.length) { snack('Kam se kam 1 exercise chunein.', 'bad'); return; }
      var ids = f.picked.slice(), label = T('Muscle focus') + ' · ' + f.sel.map(gname).map(T).join(', ');
      if (f.mode === 'pick') { var cb = f.onPick; closeSheet('focus', function () { if (cb) cb(ids); }); }
      else { if (GP.ensureCards) GP.ensureCards(ids); GP.workout.openList(ids, label); }
    }
  });
  document.addEventListener('keydown', function (e) { if ((e.key === 'Enter' || e.key === ' ') && e.target.classList && e.target.classList.contains('fx')) { e.preventDefault(); e.target.click(); } });
  ['ft', 'fc'].forEach(function (P) { var q = $('#' + P + '-q'); if (q) q.addEventListener('input', function () { FOCI[P].q = this.value.trim(); FOCI[P].render(); }); });
  FT.render();
  window.addEventListener('gp-lang', function () { FT.render(); });
  // library.js adds the extra exercises here: they are optional exercises like the plan's own
  GP.addExercises = function (list) { EX.push.apply(EX, list); FT.render(); if ($('#focus') && !$('#focus').hidden) FS.render(); };

  /* =================================================================== Din ka record */
  var rec = null;
  var FEEL = [['1', 'Bahut thaka'], ['2', 'Thaka'], ['3', 'Theek-thaak'], ['4', 'Achha'], ['5', 'Zabardast']], SORE = [['0', 'Dard nahi'], ['1', 'Halka dard'], ['2', 'Zyada dard']];
  function exByE(e) { return EX.filter(function (x) { return x.e === e; })[0]; }
  function itemsForDay(key) {
    return EX.filter(function (e) { return e.d === key && !e.o; }).map(function (e) { var l = lastSet(e.id); return { e: e.e, id: e.id, n: e.n, sets: Math.min(nsets(e.t), 3), w: l.w != null ? l.w : '', r: l.r != null ? l.r : '' }; });
  }
  function loadRecord(date) {
    var o = hget(date), log = GP.jget('gp-log', []), wl = Array.isArray(log) ? log.filter(function (x) { return x.d === date; })[0] : null;
    rec.date = date; rec.exists = o.tr ? (o.tr === 'F' ? T('Muscle focus') : T('Din') + ' ' + o.tr) + (o.sets ? ' · ' + o.sets + ' sets' : '') : '';
    rec.did = o.sk ? 'none' : (o.tr ? (o.pl === 'home' ? 'home' : 'gym') : rec.did || 'gym');
    rec.energy = o.fe || 0; rec.sore = o.so != null ? o.so : -1; rec.note = o.nt || '';
    rec.water = o.water != null ? o.water : ''; rec.steps = o.steps != null ? o.steps : ''; rec.sleep = o.sleep != null ? o.sleep : ''; rec.weight = wl && wl.w != null ? wl.w : '';
  }
  function startRecord(date) {   // every date gets its own planned (or already recorded) workout
    rec = { date: date, did: 'gym', type: null, items: [] };
    var tr = hget(date).tr, t = LABEL[tr] ? tr : GP.plan.typeFor(new Date(date + 'T12:00:00'));
    if (LABEL[t]) { rec.type = t; rec.items = itemsForDay(t); }
    loadRecord(date); renderRecord();
  }
  function openRecord(date) { startRecord(date); $('#dr-msg').textContent = ''; openSheet('dayrec'); }
  function renderRecord() {
    var r = rec, tdy = today(), minD = iso(addDays(new Date(), -30)), h = '';
    h += '<section class="mn-sec"><h3>Kis din ka record</h3><div class="two"><input type="date" id="dr-date" value="' + r.date + '" max="' + tdy + '" min="' + minD + '"><div class="mini2"><button type="button" data-dr-day="0" class="' + (r.date === tdy ? 'on' : '') + '">Aaj</button><button type="button" data-dr-day="-1" class="' + (r.date === iso(addDays(new Date(), -1)) ? 'on' : '') + '">Kal</button></div></div>' + (r.exists ? '<p class="muted2">' + esc(T('Is din ka workout pehle se record hai:')) + ' ' + esc(r.exists) + '. ' + esc(T('Naya save karne par update hoga.')) + '</p>' : '') + '</section>';
    h += '<section class="mn-sec"><h3>Kya hua</h3><div class="seg3" role="group">' + [['gym', 'Gym gaya'], ['home', 'Ghar par kiya'], ['none', 'Nahi kiya']].map(function (x) { return '<button type="button" data-dr-did="' + x[0] + '" aria-pressed="' + (r.did === x[0]) + '">' + x[1] + '</button>'; }).join('') + '</div></section>';
    if (r.did !== 'none') {
      h += '<section class="mn-sec"><h3>Konsa workout</h3><div class="chipsrow">' + ['A', 'B', 'C'].map(function (k) { return '<button type="button" data-dr-type="' + k + '" aria-pressed="' + (r.type === k) + '">Din ' + k + ' · ' + LABEL[k].split(' ')[0] + '</button>'; }).join('') + '<button type="button" data-dr-type="F" aria-pressed="' + (r.type === 'F') + '">Muscle focus</button><button type="button" data-dr-add>+ Exercise jodein</button></div>';
      if (r.items.length) {
        h += '<div class="dr-list">' + r.items.map(function (it, i) { return '<div class="dr-ex" data-i="' + i + '"><div class="dr-n"><b>' + esc(it.n) + '</b><button type="button" data-dr-rm="' + i + '" aria-label="Hatayein">✕</button></div><div class="dr-in"><label>Sets<input type="number" inputmode="numeric" min="0" max="12" data-k="sets" value="' + it.sets + '"></label><label>kg<input type="number" inputmode="decimal" step="0.5" min="0" data-k="w" value="' + it.w + '"></label><label>Reps<input type="number" inputmode="numeric" min="0" data-k="r" value="' + it.r + '"></label></div></div>'; }).join('') + '</div><p class="muted2">' + esc(T('Sets, weight aur reps wahi likhein jo kiye. Jo exercise nahi ki, uske sets 0 kar dein ya ✕ dabayein.')) + '</p>';
      } else h += '<p class="muted2">' + esc(T('Din ya Muscle focus chunein, ya exercise jodein.')) + '</p>';
      h += '</section>';
    }
    h += '<section class="mn-sec"><h3>Aaj kaisa laga</h3><div class="feel" role="group" aria-label="Energy">' + FEEL.map(function (f) { return '<button type="button" data-dr-fe="' + f[0] + '" aria-pressed="' + (String(r.energy) === f[0]) + '"><b>' + f[0] + '</b><span>' + f[1] + '</span></button>'; }).join('') + '</div>' +
      '<div class="seg3" role="group" aria-label="Soreness">' + SORE.map(function (f) { return '<button type="button" data-dr-so="' + f[0] + '" aria-pressed="' + (String(r.sore) === f[0]) + '">' + f[1] + '</button>'; }).join('') + '</div>' +
      '<label class="fld">Note (optional)<textarea id="dr-note" rows="2" maxlength="200" placeholder="jaise: neend kam thi, kandhe mein halka dard">' + esc(r.note) + '</textarea></label></section>';
    h += '<section class="mn-sec"><h3>Din ka tracking</h3><div class="dr-grid"><label class="fld">Pani (glass)<input type="number" inputmode="numeric" min="0" max="40" id="dr-water" value="' + r.water + '"></label><label class="fld">Steps<input type="number" inputmode="numeric" min="0" id="dr-steps" value="' + r.steps + '"></label><label class="fld">Neend (ghante)<input type="number" inputmode="decimal" step="0.5" min="0" max="24" id="dr-sleep" value="' + r.sleep + '"></label><label class="fld">Weight (kg)<input type="number" inputmode="decimal" step="0.1" min="20" max="400" id="dr-weight" value="' + r.weight + '"></label></div></section>';
    $('#dr-body').innerHTML = h;
  }
  function pullInputs() {
    if (!rec) return;
    $all('#dr-body .dr-ex').forEach(function (row) { var it = rec.items[+row.getAttribute('data-i')]; if (!it) return; $all('input', row).forEach(function (i) { it[i.getAttribute('data-k')] = i.value; }); });
    var g = function (id) { var el = $(id); return el ? el.value : ''; };
    if ($('#dr-note')) rec.note = g('#dr-note'); rec.water = g('#dr-water'); rec.steps = g('#dr-steps'); rec.sleep = g('#dr-sleep'); rec.weight = g('#dr-weight');
  }
  document.addEventListener('change', function (e) { if (e.target.id === 'dr-date' && rec) { pullInputs(); var v = e.target.value; if (v && v <= today() && v !== rec.date) startRecord(v); } });
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if (!rec || !$('#dayrec') || $('#dayrec').hidden) return;
    if ((b = t.closest('[data-dr-day]'))) { var dd = iso(addDays(new Date(), +b.getAttribute('data-dr-day'))); if (dd !== rec.date) startRecord(dd); return; }
    if ((b = t.closest('[data-dr-did]'))) { pullInputs(); rec.did = b.getAttribute('data-dr-did'); renderRecord(); return; }
    if ((b = t.closest('[data-dr-type]'))) {
      pullInputs(); var k = b.getAttribute('data-dr-type'); rec.type = k;
      if (k === 'F') { openFocus({ mode: 'pick', onPick: function (ids) { addItems(ids); } }); return; }
      rec.items = itemsForDay(k); renderRecord(); return;
    }
    if (t.closest('[data-dr-add]')) { pullInputs(); openFocus({ mode: 'pick', onPick: function (ids) { addItems(ids); } }); return; }
    if ((b = t.closest('[data-dr-rm]'))) { pullInputs(); rec.items.splice(+b.getAttribute('data-dr-rm'), 1); renderRecord(); return; }
    if ((b = t.closest('[data-dr-fe]'))) { pullInputs(); rec.energy = +b.getAttribute('data-dr-fe'); renderRecord(); return; }
    if ((b = t.closest('[data-dr-so]'))) { pullInputs(); rec.sore = +b.getAttribute('data-dr-so'); renderRecord(); return; }
    if (t.closest('#dr-save')) saveRecord();
  });
  function addItems(ids) {
    ids.forEach(function (id) {
      if (rec.items.some(function (x) { return x.e === id; })) return;
      var e = exByE(id); if (!e) return; var l = lastSet(e.id);
      rec.items.push({ e: e.e, id: e.id, n: e.n, sets: Math.min(nsets(e.t), 3), w: l.w != null ? l.w : '', r: l.r != null ? l.r : '' });
    });
    if (!rec.type) rec.type = 'F'; renderRecord();
  }
  function saveRecord() {
    pullInputs(); var r = rec, k = r.date, o = hget(k), msg = $('#dr-msg'), total = 0, did = r.did;
    msg.classList.remove('bad');
    if (did !== 'none') {
      r.items.forEach(function (it) {
        var n = Math.max(0, Math.min(12, parseInt(it.sets, 10) || 0)); if (!n) return;
        var w = num(it.w), rp = num(it.r), sets = [];
        for (var i = 0; i < n; i++) sets.push({ w: w, r: rp });
        histAdd(it.id, k, sets); total += n;
      });
      if (!total) { msg.textContent = T('Kam se kam ek exercise ke sets likhein, ya "Nahi kiya" chunein.'); msg.classList.add('bad'); return; }
      o.tr = r.type || 'F';
      o.sets = total; o.pl = did; delete o.sk; delete o.q; delete o.qu;
      var planned = GP.plan.typeFor(new Date(k + 'T12:00:00'));
      if (CYCLEOK(o.tr) && planned !== o.tr) GP.plan.setAlt(k, o.tr);
    } else {
      o.sk = 1; delete o.tr; delete o.sets; delete o.pl; delete o.q; delete o.qu;
      if (LABEL[GP.plan.typeFor(new Date(k + 'T12:00:00'))]) GP.plan.addMiss(k);
    }
    if (r.energy) o.fe = r.energy; if (r.sore >= 0) o.so = r.sore;
    if (r.note) o.nt = r.note; else delete o.nt;
    var wa = num(r.water), st = num(r.steps), sl = num(r.sleep), wt = num(r.weight);
    if (wa != null) o.water = Math.max(0, Math.min(40, Math.round(wa))); if (st != null) o.steps = Math.max(0, Math.round(st)); if (sl != null && sl <= 24) o.sleep = sl;
    hset(k, o);
    if (wt != null && wt >= 20 && wt <= 400) setWeight(k, wt);
    snack(did === 'none' ? 'Din ka record save ho gaya (workout nahi hua).' : 'Din ka record save ho gaya: ' + total + ' sets', 'ok');
    closeSheet('dayrec', refreshAll);
  }
  function CYCLEOK(t) { return t === 'A' || t === 'B' || t === 'C'; }

  /* =================================================================== display switches */
  var SW = { motion: { key: 'gp-motion', attr: 'data-motion', on: 'low' }, compact: { key: 'gp-compact', attr: 'data-compact', on: '1' } };
  function swState(n) { return root.getAttribute(SW[n].attr) === SW[n].on; }
  function renderSwitches() { $all('[data-sw]').forEach(function (b) { b.setAttribute('aria-checked', swState(b.getAttribute('data-sw')) ? 'true' : 'false'); }); }
  function toggleSwitch(n) {
    var s = SW[n]; if (!s) return; var on = !swState(n);
    try { if (n === 'motion') localStorage.setItem(s.key, on ? 'low' : 'full'); else if (on) localStorage.setItem(s.key, '1'); else localStorage.removeItem(s.key); } catch (e) {}
    if (on) root.setAttribute(s.attr, s.on); else root.removeAttribute(s.attr);
    renderSwitches(); snack(n === 'motion' ? (on ? 'Kam motion chalu: animation aur blur kam.' : 'Poora animation chalu.') : (on ? 'Compact list chalu: photo chhoti.' : 'Compact list band.'), 'ok');
  }
  renderSwitches();

  /* side menu: full or icon rail (desktop) */
  document.addEventListener('click', function (e) {
    if (!e.target.closest('#rail-toggle')) return;
    var on = root.getAttribute('data-rail') !== '1';
    if (on) root.setAttribute('data-rail', '1'); else root.removeAttribute('data-rail');
    try { if (on) localStorage.setItem('gp-rail', '1'); else localStorage.removeItem('gp-rail'); } catch (x) {}
  });
})();
