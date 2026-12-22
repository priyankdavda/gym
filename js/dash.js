/* Dashboard (top of the Home tab): everything about the logged-in user in one place, with progress charts.
   Reads only this user's own data (the same localStorage keys that sync with the server). */
(function () {
  'use strict';
  var GP = window.GP; if (!GP || !GP.stats) return;
  var $ = GP.$, jget = GP.jget, iso = GP.iso, S = GP.stats;
  if (!$('#d-welcome')) return;
  function T(s) { return window.T ? window.T(s) : s; }
  var MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var DAYN = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], LONG = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
  var PLAN = {}; try { PLAN = JSON.parse($('#plan-data').textContent); } catch (e) {}
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function addDays(d, n) { return new Date(d.getFullYear(), d.getMonth(), d.getDate() + n); }
  function fmt1(n) { return (Math.round(n * 10) / 10).toString(); }
  function dstr(sec) { if (!sec) return '–'; var d = new Date(sec * 1000); return d.getDate() + ' ' + T(MON[d.getMonth()]) + ' ' + d.getFullYear(); }
  function dtime(sec) { if (!sec) return '–'; var d = new Date(sec * 1000), h = d.getHours(), m = d.getMinutes(); return d.getDate() + ' ' + T(MON[d.getMonth()]) + ', ' + (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m; }
  function user() { var b = window.__GP_BOOT; var u = (b && b.user) || {}; var s = window.GPSync && GPSync.status().user; return Object.assign({}, u, s || {}); }
  function nameOf(email) { var n = String(email || '').split('@')[0].replace(/[._\-\d]+/g, ' ').trim(); return n ? n.charAt(0).toUpperCase() + n.slice(1) : T('Dost'); }
  function weekDates(off) { var t = new Date(), mon = addDays(t, -((t.getDay() + 6) % 7) + (off || 0) * 7), out = []; for (var i = 0; i < 7; i++) out.push(addDays(mon, i)); return out; }
  function hits(o) {
    var n = 0, T_ = S.TARGET;
    if ((o.water || 0) >= T_.water) n++;
    if ((o.steps || 0) >= T_.steps) n++;
    if ((o.sleep || 0) >= T_.sleep) n++;
    if (S.sum(o.pa) >= S.proteinTarget() * 0.9) n++;
    return n;
  }
  function weekStats() {
    var dates = weekDates(), types = GP.weekTypes ? GP.weekTypes() : [], planned = 0, done = 0, sets = 0;
    dates.forEach(function (d, i) { var h = S.hget(iso(d)); if (['A', 'B', 'C'].indexOf(types[i]) >= 0) planned++; if (h.tr) { done++; sets += h.sets || 0; } });
    return { planned: planned, done: done, sets: sets, dates: dates, types: types };
  }

  /* ---------- svg helpers ---------- */
  function ring(pct, label) {
    var r = 40, c = 2 * Math.PI * r, off = c * (1 - Math.max(0, Math.min(1, pct)));
    return '<svg class="ring" viewBox="0 0 100 100" role="img" aria-label="' + esc(label) + '"><circle class="rb" cx="50" cy="50" r="' + r + '"/><circle class="rf" cx="50" cy="50" r="' + r + '" stroke-dasharray="' + c.toFixed(1) + '" stroke-dashoffset="' + off.toFixed(1) + '" transform="rotate(-90 50 50)"/><text x="50" y="50">' + Math.round(pct * 100) + '%</text></svg>';
  }
  function bars(vals, labels, o) {
    o = o || {};
    var W = 320, H = 130, pl = 4, pb = 16, pt = 14, n = vals.length, max = Math.max(o.max || 0, o.goal || 0, 1);
    vals.forEach(function (v) { if (v > max) max = v; });
    var bw = (W - pl * 2) / n, g = Math.min(10, bw * 0.28), out = '<svg class="chart" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="' + esc(o.aria || '') + '">';
    [0.5, 1].forEach(function (f) { var y = pt + (H - pt - pb) * (1 - f); out += '<line class="grid" x1="0" x2="' + W + '" y1="' + y.toFixed(1) + '" y2="' + y.toFixed(1) + '"/>'; });
    if (o.goal) { var gy = pt + (H - pt - pb) * (1 - o.goal / max); out += '<line class="goal" x1="0" x2="' + W + '" y1="' + gy.toFixed(1) + '" y2="' + gy.toFixed(1) + '"/>'; }
    vals.forEach(function (v, i) {
      out += '<rect class="trk" x="' + (pl + i * bw + g / 2).toFixed(1) + '" y="' + pt + '" width="' + (bw - g).toFixed(1) + '" height="' + (H - pt - pb) + '" rx="' + Math.min(10, (bw - g) / 2).toFixed(1) + '"/>';
      var h = (H - pt - pb) * (v / max), x = pl + i * bw + g / 2, w = bw - g, y = H - pb - h, hit = o.goal ? v >= o.goal : v > 0;
      out += '<rect class="' + (v > 0 ? 'bar1' : 'bar0') + '" x="' + x.toFixed(1) + '" y="' + (v > 0 ? y : H - pb - 3).toFixed(1) + '" width="' + w.toFixed(1) + '" height="' + (v > 0 ? Math.max(h, 3) : 3).toFixed(1) + '" rx="' + Math.min(10, (bw - g) / 2).toFixed(1) + '"' + (hit && o.goal ? ' opacity="1"' : (o.goal ? ' opacity=".62"' : '')) + '/>';
      if (v > 0 && n <= 8) out += '<text class="tip" x="' + (x + w / 2).toFixed(1) + '" y="' + (y - 4).toFixed(1) + '" text-anchor="middle">' + (o.fmt ? o.fmt(v) : v) + '</text>';
      out += '<text x="' + (x + w / 2).toFixed(1) + '" y="' + (H - 3) + '" text-anchor="middle">' + esc(labels[i] || '') + '</text>';
    });
    return out + '</svg>';
  }
  function line(log) {
    var W = 320, H = 150, pl = 30, pr = 8, pt = 12, pb = 20, ws = log.map(function (e) { return e.w; }), lo = Math.min.apply(null, ws), hi = Math.max.apply(null, ws);
    if (hi - lo < 1) { hi += 0.5; lo -= 0.5; } var pad = (hi - lo) * 0.15; hi += pad; lo -= pad;
    var X = function (i) { return log.length === 1 ? (pl + W - pr) / 2 : pl + i * (W - pl - pr) / (log.length - 1); }, Y = function (w) { return pt + (hi - w) / (hi - lo) * (H - pt - pb); };
    var pts = log.map(function (e, i) { return [X(i), Y(e.w)]; }), d = pts.map(function (p, i) { return (i ? 'L' : 'M') + p[0].toFixed(1) + ' ' + p[1].toFixed(1); }).join(' ');
    var out = '<svg class="chart" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="' + esc(T('Weight ka graph')) + '">';
    [0, 0.5, 1].forEach(function (f) { var y = pt + (H - pt - pb) * f, v = hi - (hi - lo) * f; out += '<line class="grid" x1="' + pl + '" x2="' + (W - pr) + '" y1="' + y.toFixed(1) + '" y2="' + y.toFixed(1) + '"/><text x="' + (pl - 5) + '" y="' + (y + 3).toFixed(1) + '" text-anchor="end">' + Math.round(v) + '</text>'; });
    if (pts.length > 1) out += '<path class="area" d="' + d + ' L' + pts[pts.length - 1][0].toFixed(1) + ' ' + (H - pb) + ' L' + pts[0][0].toFixed(1) + ' ' + (H - pb) + ' Z"/>';
    out += '<path class="line" d="' + d + '"/>';
    pts.forEach(function (p, i) { if (pts.length <= 14 || i === pts.length - 1) out += '<circle class="dot" cx="' + p[0].toFixed(1) + '" cy="' + p[1].toFixed(1) + '" r="' + (i === pts.length - 1 ? 5 : 3.5) + '"/>'; });
    var a = log[0], b = log[log.length - 1];
    out += '<text x="' + pl + '" y="' + (H - 4) + '">' + esc(a.d.slice(5)) + '</text><text x="' + (W - pr) + '" y="' + (H - 4) + '" text-anchor="end">' + esc(b.d.slice(5)) + '</text>';
    return out + '</svg>';
  }
  function sparkline() {
    var log = S.getLog().filter(function (e) { return e.w != null; }).slice(-14), pts = [];
    if (log.length >= 3) pts = log.map(function (e) { return e.w; }).map(function (w) { return -w; });
    else { var t = new Date(); for (var i = 13; i >= 0; i--) pts.push(hits(S.hget(iso(addDays(t, -i))))); }
    var lo = Math.min.apply(null, pts), hi = Math.max.apply(null, pts); if (hi === lo) { hi += 1; lo -= 1; }
    var W = 200, H = 60, p = 6, xy = pts.map(function (v, i) { return [(p + i * (W - 2 * p) / (pts.length - 1)).toFixed(1), (p + (hi - v) / (hi - lo) * (H - 2 * p)).toFixed(1)]; });
    var d = xy.map(function (q, i) { return (i ? 'L' : 'M') + q[0] + ' ' + q[1]; }).join(' '), last = xy[xy.length - 1];
    return '<svg class="spark2" viewBox="0 0 ' + W + ' ' + H + '" preserveAspectRatio="none" aria-hidden="true"><path d="' + d + '"/><circle cx="' + last[0] + '" cy="' + last[1] + '" r="3.6"/></svg>';
  }
  function panel(title, value, sub, body, cls) {
    return '<div class="cpanel2' + (cls ? ' ' + cls : '') + '"><header><h3>' + esc(title) + '</h3><span class="cv">' + esc(value || '') + '</span></header>' + (sub ? '<p class="cs">' + esc(sub) + '</p>' : '') + body + '</div>';
  }

  /* ---------- sections ---------- */
  function renderWelcome() {
    var u = user(), now = new Date(), h = now.getHours();
    var greet = h < 5 ? 'Shubh raatri' : h < 12 ? 'Suprabhat' : h < 17 ? 'Namaste' : h < 21 ? 'Shubh sandhya' : 'Shubh raatri';
    $('#d-hello').textContent = T(greet) + ', ' + nameOf(u.email);
    $('#d-sub').textContent = T(LONG[(now.getDay() + 6) % 7]) + ', ' + now.getDate() + ' ' + T(MON[now.getMonth()]) + ' ' + now.getFullYear();
    var w = weekStats(), pct = w.planned ? w.done / w.planned : 0, st = S.streak();
    var lab = T('Is hafte ka goal') + ': ' + w.done + ' / ' + w.planned;
    $('#d-hero').innerHTML = ring(pct, lab) + '<ul class="herolist"><li><span>' + esc(T('Is hafte ka goal')) + '</span><b>' + w.done + ' / ' + w.planned + ' ' + esc(T('workout')) + '</b></li><li><span>' + esc(T('Habit streak')) + '</span><b>' + st + ' ' + esc(T('din')) + '</b></li><li><span>' + esc(T('Is hafte ke sets')) + '</span><b>' + w.sets + '</b></li></ul>' + sparkline();
  }

  var ICON = {
    streak: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/></svg>',
    gym: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/></svg>',
    sets: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>',
    protein: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19c0-8 5-13 14-14 0 9-5 14-14 14z"/><path d="M5 19l7-7"/></svg>',
    water: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg>',
    weight: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 5h12l3 15H3z"/><path d="M9 11a3 3 0 0 1 6 0"/></svg>'
  };
  function renderStats() {
    var today = iso(new Date()), o = S.hget(today), w = weekStats();
    var log = S.getLog().filter(function (e) { return e.w != null; }), wt = '–', wsub = T('weight daalein');
    if (log.length) { var last = log[log.length - 1].w, first = log[0].w; wt = fmt1(last) + ' kg'; wsub = log.length > 1 ? ((last - first > 0 ? '+' : '') + fmt1(last - first) + ' kg ' + T('shuru se')) : T('pehli entry'); }
    var p = S.sum(o.pa), pt = S.proteinTarget(), water = o.water || 0;
    var tiles = [
      ['track#hab', S.streak(), T('din'), 'Habit streak', 'streak'],
      ['din-a', w.done + ' / ' + w.planned, T('workout'), 'Is hafte', 'gym'],
      ['track#vpanel', w.sets, T('sets'), 'Is hafte ke sets', 'sets'],
      ['track#hab', p + ' g', '/ ' + pt + ' g', 'Aaj ka protein', 'protein'],
      ['track#hab', water, '/ ' + S.TARGET.water + ' ' + T('glass'), 'Aaj ka pani', 'water'],
      ['track#wpanel', wt, wsub, 'Abhi ka weight', 'weight']
    ];
    $('#d-stats').innerHTML = tiles.map(function (t) {
      return '<button type="button" class="dtile" data-goto="' + t[0] + '"><span class="ico" aria-hidden="true">' + ICON[t[4]] + '</span><span class="dk1">' + esc(t[3]) + '</span><strong>' + esc(t[1]) + '</strong><small>' + esc(t[2]) + '</small></button>';
    }).join('');
  }

  function dayLabels(n) { var out = [], t = new Date(); for (var i = n - 1; i >= 0; i--) { var d = addDays(t, -i); out.push(T(DAYN[(d.getDay() + 6) % 7])); } return out; }
  function lastDays(n, f) { var out = [], t = new Date(); for (var i = n - 1; i >= 0; i--) out.push(f(S.hget(iso(addDays(t, -i))))); return out; }
  function renderCharts() {
    var box = $('#d-charts'); if (!box) return;
    var html = '', log = S.getLog().filter(function (e) { return e.w != null; }).slice(-60);
    // weight
    if (log.length) {
      var first = log[0], last = log[log.length - 1], diff = last.w - first.w, wts = log.map(function (e) { return e.w; });
      html += panel(T('Weight ka graph'), fmt1(last.w) + ' kg', log.length > 1 ? (diff > 0 ? '+' : '') + fmt1(diff) + ' kg · min ' + fmt1(Math.min.apply(null, wts)) + ' · max ' + fmt1(Math.max.apply(null, wts)) : T('pehli entry'), line(log) + '<button type="button" class="btns" data-goto="track#wpanel">' + esc(T('Weight daalein / graph')) + '</button>', 'wide');
    } else {
      html += panel(T('Weight ka graph'), '', '', '<p class="empty">' + esc(T('Abhi koi weight entry nahi. Subah khali pet weight daalein, yahan trend dikhega.')) + '</p><button type="button" class="btns" data-goto="track#wpanel">' + esc(T('Pehla weight daalein')) + '</button>', 'wide');
    }
    // workouts per week, last 8 weeks
    var wk = [], wl = [];
    for (var k = -7; k <= 0; k++) { var ds = weekDates(k), c = 0; ds.forEach(function (d) { if (S.hget(iso(d)).tr) c++; }); wk.push(c); wl.push(ds[0].getDate() + ' ' + T(MON[ds[0].getMonth()])); }
    var wsum = wk.reduce(function (a, b) { return a + b; }, 0);
    html += panel(T('Pichle 8 hafte ke workout'), wsum + ' ' + T('workout'), '', bars(wk, wl, { goal: 3, max: 6, aria: T('Pichle 8 hafte ke workout') }));
    // habits, last 14 days
    var hb = lastDays(14, hits), hl = []; for (var j = 13; j >= 0; j--) hl.push(String(addDays(new Date(), -j).getDate()));
    var good = hb.filter(function (v) { return v >= 3; }).length;
    html += panel(T('Pichle 14 din ki habits'), good + ' / 14', '3+ / 4 habits = ✓', bars(hb, hl, { goal: 3, max: 4, aria: T('Pichle 14 din ki habits') }));
    // steps, water, protein: last 7 days
    var dl = dayLabels(7), st = lastDays(7, function (o) { return o.steps || 0; }), wa = lastDays(7, function (o) { return o.water || 0; }), pr = lastDays(7, function (o) { return S.sum(o.pa); });
    var avg = function (a) { return Math.round(a.reduce(function (x, y) { return x + y; }, 0) / a.length); };
    html += panel(T('Pichle 7 din ke steps'), avg(st).toLocaleString('en-IN') + ' / ' + T('din'), 'target ' + S.TARGET.steps.toLocaleString('en-IN'), bars(st, dl, { goal: S.TARGET.steps, aria: T('Pichle 7 din ke steps'), fmt: function (v) { return v >= 1000 ? Math.round(v / 100) / 10 + 'k' : v; } }));
    html += panel(T('Pichle 7 din ka pani'), avg(wa) + ' ' + T('glass'), 'target ' + S.TARGET.water, bars(wa, dl, { goal: S.TARGET.water, aria: T('Pichle 7 din ka pani') }));
    html += panel(T('Pichle 7 din ka protein'), avg(pr) + ' g', 'target ' + S.proteinTarget() + ' g', bars(pr, dl, { goal: S.proteinTarget(), aria: T('Pichle 7 din ka protein') }));
    // volume by muscle this week
    var vol = muscleVolume();
    if (vol) html += panel(T('Is hafte ka volume (sets)'), vol.done + ' / ' + vol.plan, '', vol.html, 'wide');
    box.innerHTML = '<h2 class="chead">' + esc(T('Aapki progress')) + '</h2>' + html;
  }
  function muscleVolume() {
    if (!PLAN.day || !PLAN.names) return null;
    var now = new Date(), mon = addDays(now, -((now.getDay() + 6) % 7)), cap = document.documentElement.getAttribute('data-cap') === '2' ? 2 : 99, types = GP.weekTypes ? GP.weekTypes() : [], plan = {}, done = {};
    types.forEach(function (t) { (PLAN.day[t] || []).forEach(function (e) { plan[e.g] = (plan[e.g] || 0) + Math.min(e.n, cap); }); });
    var lo = iso(mon), hi = iso(addDays(mon, 6));
    try { for (var i = 0; i < localStorage.length; i++) { var k = localStorage.key(i); if (!k || k.indexOf('gp-hist-') !== 0) continue; var grp = (PLAN.map && PLAN.map[k.slice(8)]) || GP.load('gp-xg-' + k.slice(8)); if (!grp) continue; (jget(k, []) || []).forEach(function (e) { if (e.d >= lo && e.d <= hi) done[grp] = (done[grp] || 0) + (e.s || []).filter(Boolean).length; }); } } catch (e) {}
    var rows = '', tp = 0, td = 0;
    Object.keys(PLAN.names).forEach(function (g) {
      var p = plan[g] || 0, d = done[g] || 0; if (!p && !d) return; tp += p; td += Math.min(d, p || d);
      rows += '<div class="hbar"><span>' + esc(PLAN.names[g]) + '</span><div class="tr"><i style="width:' + (p ? Math.min(100, Math.round(d * 100 / p)) : 100) + '%"></i></div><em>' + d + '/' + p + '</em></div>';
    });
    return rows ? { html: '<div class="hbars">' + rows + '</div>', plan: tp, done: td } : null;
  }

  function renderWeek() {
    var w = weekStats(), dates = w.dates, types = w.types, today = iso(new Date()), cells = '', next = null;
    dates.forEach(function (d, i) {
      var k = iso(d), h = S.hget(k), t = types[i] || 'rest', work = ['A', 'B', 'C'].indexOf(t) >= 0;
      if (!next && work && k > today && !h.tr) next = { d: d, t: t, i: i };
      var cls = 'dday' + (k === today ? ' now' : '') + (h.tr ? ' ok' : (work && k < today ? ' miss' : ''));
      var label = work ? T('Din') + ' ' + t : (t === 'walk' ? T('Walk') : T('Rest'));
      cells += '<div class="' + cls + '"><span>' + esc(T(DAYN[i])) + '</span><b>' + (h.tr ? '✓' : (work ? t : '·')) + '</b><small>' + (h.tr && h.sets ? h.sets + ' ' + T('sets') : label) + '</small></div>';
    });
    $('#d-week').innerHTML = cells;
    var txt = w.done + ' / ' + w.planned + ' ' + T('workout') + '.';
    if (next) txt += ' ' + T('Agla') + ': ' + T('Din') + ' ' + next.t + ' (' + T(LONG[next.i]) + ').';
    else if (w.planned && w.done >= w.planned) txt += ' ' + T('Is hafte ka kaam poora, shabash!');
    $('#d-weeksum').textContent = txt;
  }

  function renderProfile() {
    var u = user(), c = jget('gp-calc', null), st = GP.plan.startDate(), wk = GP.plan.currentWeek();
    var st1 = window.GPSync ? GPSync.status() : {};
    var rows = [
      ['Email', esc(u.email || '–')],
      ['Account bana', dstr(u.created_at)],
      ['Pichla login', dtime(u.last_login)],
      ['Gym shuru', st ? (st.getDate() + ' ' + T(MON[st.getMonth()]) + ' ' + st.getFullYear() + (wk >= 1 ? ' · ' + T('hafta') + ' ' + wk + ' · ' + GP.plan.phaseName[GP.plan.phaseOfWeek(wk)] : ' (' + T('aage ki date') + ')')) : T('Date nahi daali (neeche "Aapne gym kab shuru kiya?" mein daalein)')],
      ['Profile', c ? esc(c.age + ' · ' + Math.round(c.h) + ' cm · ' + fmt1(c.w) + ' kg') : T('Abhi set nahi (Track tab > Profile aur calculator)')],
      ['Roz ka target', c ? '~' + c.kcal.toLocaleString('en-IN') + ' kcal · ' + c.protein + ' g protein' : '~2,000 kcal · 150–165 g protein'],
      ['Login PIN', T(u.has_pin ? 'Set hai' : 'Set nahi hai')],
      ['Sync', st1.lastSync ? T('Aakhri sync:') + ' ' + dtime(Math.round(st1.lastSync / 1000)) + (st1.dirty ? ' · ' + st1.dirty + ' ' + T('badlav baaki') : ' · ' + T('sab saaf')) : T('Abhi tak nahi hua')]
    ];
    $('#d-profile').innerHTML = rows.map(function (r) { return '<div><dt>' + esc(T(r[0])) + '</dt><dd>' + r[1] + '</dd></div>'; }).join('');
  }

  function render() { renderWelcome(); renderStats(); renderCharts(); renderWeek(); renderProfile(); }

  GP.goto = function (spec) {
    var p = String(spec).split('#'), tab = p[0], id = p[1];
    GP.show(tab, !id, true);
    if (id) setTimeout(function () { var el = document.getElementById(id); if (el) el.scrollIntoView({ block: 'start', behavior: 'smooth' }); }, 60);
  };
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-goto]');
    if (b) { GP.goto(b.getAttribute('data-goto')); return; }
    setTimeout(render, 80);   // any tick / habit / log change elsewhere: refresh the numbers
  });
  (GP.hooks = GP.hooks || []).push(function (id) { if (id === 'overview') render(); });
  window.addEventListener('focus', render);
  window.addEventListener('gp-lang', render);
  if (window.GPSync) GPSync.on(function (kind) { if (kind === 'ok' || kind === 'me') render(); });
  render();
  setInterval(render, 60000);
})();
