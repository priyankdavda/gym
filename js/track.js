/* Track tab and per-exercise log: habits + streak + calendar, weight/waist log + graph + advice, calculator/profile,
   backup, per-set history (pichli baar, record, progression, warm-up set), weekly volume, warm-up player, account.
   Everything is stored in this browser (localStorage keys "gp-..."); signed-in users are synced by sync.js. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all, store = GP.store, load = GP.load, jget = GP.jget, iso = GP.iso, pad = GP.pad, parse = GP.parseISO;
  function jset(k, v) { store(k, JSON.stringify(v)); }
  function addDays(d, n) { return new Date(d.getFullYear(), d.getMonth(), d.getDate() + n); }
  var MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  function isDay(s) { return /^\d{4}-\d{2}-\d{2}$/.test(s); }
  function nice(s) { var d = isDay(s) ? parse(s) : null; return d ? d.getDate() + ' ' + MON[d.getMonth()] : '?'; }
  function num(v) { var n = parseFloat(String(v).replace(',', '.')); return isFinite(n) ? n : null; }
  function sum(a) { return (a || []).reduce(function (x, y) { return x + y; }, 0); }
  function fmt1(n) { return (Math.round(n * 10) / 10).toString(); }
  function todayIso() { return iso(new Date()); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function debounce(fn, ms) { var t; return function () { var a = arguments, c = this; clearTimeout(t); t = setTimeout(function () { fn.apply(c, a); }, ms); }; }
  var PLAN = {}; try { PLAN = JSON.parse($('#plan-data').textContent); } catch (e) {}

  /* ======================= habits ======================= */
  var TARGET = { water: 12, steps: 8000, sleep: 7 };
  var selDate = todayIso();
  function proteinTarget() { var c = jget('gp-calc', null); return c && c.protein ? c.protein : 160; }
  function hget(d) { return jget('gp-h-' + d, {}); }
  function hset(d, o) { jset('gp-h-' + d, o); }
  function hits(o) {
    var n = 0;
    if ((o.water || 0) >= TARGET.water) n++;
    if ((o.steps || 0) >= TARGET.steps) n++;
    if ((o.sleep || 0) >= TARGET.sleep) n++;
    if (sum(o.pa) >= proteinTarget() * 0.9) n++;
    return n;
  }
  function good(d) { return hits(hget(d)) >= 3; }
  function streak() {
    var d = new Date(), s = 0;
    if (!good(iso(d))) d = addDays(d, -1);
    while (good(iso(d)) && s < 400) { s++; d = addDays(d, -1); }
    return s;
  }
  var hab = $('#hab');
  function renderHabits() {
    if (!hab) return;
    var o = hget(selDate), isToday = selDate === todayIso();
    $('#hab-date').textContent = isToday ? 'Aaj' : nice(selDate);
    $('#hab-today').hidden = isToday;
    $('#v-water').textContent = o.water || 0;
    var st = $('#i-steps'), sl = $('#i-sleep');
    if (document.activeElement !== st) st.value = o.steps || '';
    if (document.activeElement !== sl) sl.value = o.sleep || '';
    var p = sum(o.pa), pt = proteinTarget();
    $('#v-prot').textContent = p; $('#t-prot').textContent = pt;
    $('#b-prot').style.width = Math.min(100, Math.round(p * 100 / pt)) + '%';
    var tr = $('#v-train');
    tr.textContent = o.tr ? 'Hua · ' + (o.tr === 'F' ? 'Muscle focus' : 'Din ' + o.tr) + (o.sets ? ' · ' + o.sets + ' sets' : '') : (o.wk ? 'Walk hua' : o.sk ? 'Gym nahi gaya' : 'Nahi hua');
    tr.classList.toggle('ok', !!(o.tr || o.wk));
    $('#streak-n').textContent = streak();
    $all('.hab', hab).forEach(function (h) {
      var k = h.getAttribute('data-k'); if (!k) return;
      var done = k === 'water' ? (o.water || 0) >= TARGET.water : k === 'steps' ? (o.steps || 0) >= TARGET.steps : k === 'sleep' ? (o.sleep || 0) >= TARGET.sleep : p >= pt * 0.9;
      h.classList.toggle('hit', done);
    });
    renderCal(); renderQuick(o);
  }
  /* one tap "done" for the day picked in the calendar (for a workout that was never logged) */
  function renderQuick(o) {
    var box = $('#qdone'); if (!box) return;
    var h = '<strong>' + (selDate === todayIso() ? 'Aaj' : nice(selDate)) + '</strong>';
    if (o.tr) h += '<span>' + (o.tr === 'F' ? 'Muscle focus' : 'Din ' + o.tr) + ' ✓</span>' + (o.q ? '<button type="button" data-qundo>Galti se mark hua? Hatayein</button>' : '');
    else {
      var plan = GP.plan.typeFor(new Date(selDate + 'T12:00:00'));
      h += '<span>Done mark karein:</span>' + GP.plan.cycle.map(function (k) { return '<button type="button" data-qdone="' + k + '"' + (k === plan ? ' class="plan"' : '') + '>Din ' + k + ' · ' + GP.plan.label[k] + '</button>'; }).join('');
    }
    var walk = o.wk ? 'Walk hua ✓ · Hatayein' : 'Walk done';
    h += '<button type="button" data-qwalk aria-pressed="' + !!o.wk + '"' + (!o.wk && GP.plan.typeFor(new Date(selDate + 'T12:00:00')) === 'walk' ? ' class="plan"' : '') + '>' + walk + '</button>';
    box.innerHTML = h;
  }
  function quickDone(key) {
    var d = selDate, o = hget(d), plan = GP.plan.typeFor(new Date(d + 'T12:00:00'));
    o.q = 1; o.qu = { sk: o.sk || 0, miss: GP.plan.missList().indexOf(d) >= 0, alt: GP.plan.alt()[d] || '' };
    o.tr = key; delete o.sk; delete o.sets; delete o.pl; hset(d, o);
    GP.plan.removeMiss(d);
    if (plan !== key) GP.plan.setAlt(d, key);
    renderHabits();
  }
  function quickUndo() {
    var d = selDate, o = hget(d), was = o.qu || {};
    delete o.tr; delete o.q; delete o.qu; if (was.sk) o.sk = 1; hset(d, o);
    GP.plan.setAlt(d, was.alt || null);
    if (was.miss) GP.plan.addMiss(d);
    renderHabits();
  }
  function renderCal() {
    var box = $('#cal'); if (!box) return;
    var t = new Date(), dow = (t.getDay() + 6) % 7, start = addDays(t, -dow - 28), out = '', tIso = todayIso();
    for (var i = 0; i < 35; i++) {
      var d = addDays(start, i), s = iso(d), o = hget(s), fut = s > tIso;
      out += '<button type="button" class="cd l' + hits(o) + (o.tr ? ' tr' : '') + (o.wk ? ' wk' : '') + (fut ? ' fut' : '') + (s === selDate ? ' sel' : '') + '" data-d="' + s + '"' + (fut ? ' disabled' : '') +
        ' title="' + nice(s) + ': ' + hits(o) + ' habits' + (o.tr ? ', ' + (o.tr === 'F' ? 'Muscle focus' : 'Din ' + o.tr) + (o.sets ? ', ' + o.sets + ' sets' : '') : '') + (o.wk ? ', Walk' : '') + '" aria-label="' + nice(s) + ', ' + hits(o) + ' habits' + (o.tr ? ', workout hua' : '') + (o.wk ? ', walk hua' : '') + '">' + d.getDate() + '</button>';
    }
    box.innerHTML = out;
  }
  function updateHab(fn) { var o = hget(selDate); fn(o); hset(selDate, o); renderHabits(); }

  /* workout counts as done once 60% of the day's sets are ticked */
  function markTrained() {
    var sec = $('.panel-tab.active[data-key]'); if (!sec) return;
    var pt = $('.ptxt', sec); if (!pt) return;
    var m = pt.textContent.match(/(\d+)\s*\/\s*(\d+)/); if (!m) return;
    var done = +m[1], total = +m[2], key = sec.getAttribute('data-key'), t = todayIso(), o = hget(t);
    if (total && done / total >= 0.6) { if (o.tr !== key || o.sets !== done) { o.tr = key; o.sets = done; delete o.q; delete o.qu; hset(t, o); } }
    else if (o.tr === key && !o.q) { delete o.tr; delete o.sets; hset(t, o); }
    renderHabits(); renderVolume();
  }

  /* ======================= weight and waist log ======================= */
  function getLog() { var a = jget('gp-log', []); return (Array.isArray(a) ? a : []).filter(function (e) { return e && isDay(e.d); }).sort(function (a, b) { return a.d < b.d ? -1 : 1; }); }
  function advice(pts) {
    var last = pts[pts.length - 1], first = pts[0], spanAll = (last.t - first.t) / 864e5;
    if (spanAll < 7) return 'Speed batane ke liye kam se kam 1 hafte ki entries chahiye.';
    var recent = pts.filter(function (p) { return p.t >= last.t - 14 * 864e5; });
    var use = recent.length >= 2 && (recent[recent.length - 1].t - recent[0].t) / 864e5 >= 7 ? recent : pts;
    var days = (use[use.length - 1].t - use[0].t) / 864e5, perWeek = (use[use.length - 1].w - use[0].w) / (days / 7);
    var loss = -perWeek, pct = loss / last.w * 100, tail = days < 14 ? ' (Pakka faisla 2 hafte ke average se hota hai.)' : '';
    if (loss >= 0.5 && pct <= 1.0) return 'Speed theek hai: hafte mein ~' + fmt1(loss) + ' kg (' + fmt1(pct) + '% body weight), research ki 0.5–1% range mein. Plan waise hi chalao.' + tail;
    if (pct > 1.0) return 'Speed tez hai: hafte mein ~' + fmt1(loss) + ' kg (' + fmt1(pct) + '%). Thakaan ho ya strength gir rahi ho to ek roti (~100 kcal) ya ek scoop whey badhao.' + tail;
    if (loss > 0) return 'Hafte mein ~' + fmt1(loss) + ' kg gira, yani 0.5 kg se kam. Ek roti (~100 kcal) ya 50 g paneer (~120 kcal) kam karo, ya roz 1,500 steps badhao. Ek baar mein ek hi badlav.' + tail;
    return 'Weight ruka hua ya badh raha hai. Pehle check karo ki khana sach mein naap kar kha rahe ho. Phir ek roti kam karo ya 1,500 steps badhao. Kamar ka naap bhi dekho, muscle badhne par weight na ghate to bhi theek ho sakta hai.' + tail;
  }
  function renderLog() {
    var log = getLog(), list = $('#lg-list'), stats = $('#lg-stats'), box = $('#lg-chart');
    if (!list) return;
    list.innerHTML = log.slice().reverse().slice(0, 10).map(function (e) {
      return '<li><span class="ld">' + nice(e.d) + '</span><span class="lv">' + (e.w != null ? fmt1(e.w) + ' kg' : '–') + '</span><span class="lv">' + (e.c != null ? fmt1(e.c) + ' cm' : '–') + '</span><button type="button" class="ldel" data-del="' + e.d + '" aria-label="' + nice(e.d) + ' ki entry hatayein">✕</button></li>';
    }).join('') || '<li class="empty">Abhi koi entry nahi. Upar se pehli entry daalein.</li>';
    var pts = log.filter(function (e) { return e.w != null; }).map(function (e) { return { t: parse(e.d).getTime(), w: e.w, d: e.d }; });
    if (pts.length < 2) { stats.innerHTML = ''; box.innerHTML = '<p class="empty">Graph ke liye kam se kam 2 weight entries chahiye.</p>'; return; }
    var first = pts[0], last = pts[pts.length - 1], change = last.w - first.w;
    var rows = '<div class="st"><span>Shuru</span><strong>' + fmt1(first.w) + ' kg</strong></div><div class="st"><span>Abhi</span><strong>' + fmt1(last.w) + ' kg</strong></div><div class="st"><span>Farq</span><strong>' + (change > 0 ? '+' : '') + fmt1(change) + ' kg</strong></div>';
    var cl = log.filter(function (e) { return e.c != null; });
    if (cl.length >= 2) { var cc = cl[cl.length - 1].c - cl[0].c; rows += '<div class="st"><span>Kamar</span><strong>' + (cc > 0 ? '+' : '') + fmt1(cc) + ' cm</strong></div>'; }
    stats.innerHTML = '<div class="strow">' + rows + '</div><p class="smsg">' + advice(pts) + '</p>';
    box.innerHTML = chart(pts);
  }
  function chart(pts) {
    var W = 640, H = 250, pl = 46, pr = 14, pt = 14, pb = 30;
    var t0 = pts[0].t, t1 = pts[pts.length - 1].t; if (t1 === t0) t1 = t0 + 864e5;
    var ws = pts.map(function (p) { return p.w; });
    var lo = Math.floor(Math.min.apply(null, ws) - 1), hi = Math.ceil(Math.max.apply(null, ws) + 1);
    function X(t) { return pl + (t - t0) / (t1 - t0) * (W - pl - pr); }
    function Y(w) { return pt + (hi - w) / (hi - lo) * (H - pt - pb); }
    var g = '', i, step = (hi - lo) <= 6 ? 1 : (hi - lo) <= 14 ? 2 : (hi - lo) <= 30 ? 5 : 10;
    for (i = Math.ceil(lo / step) * step; i <= hi; i += step) g += '<line class="gl" x1="' + pl + '" x2="' + (W - pr) + '" y1="' + Y(i) + '" y2="' + Y(i) + '"/><text class="gt" x="' + (pl - 8) + '" y="' + (Y(i) + 4) + '" text-anchor="end">' + i + '</text>';
    var avg = pts.map(function (p) { var win = pts.filter(function (q) { return q.t <= p.t && q.t > p.t - 7 * 864e5; }); return { t: p.t, w: win.reduce(function (a, q) { return a + q.w; }, 0) / win.length }; });
    var dots = pts.map(function (p) { return '<circle class="gd" cx="' + X(p.t).toFixed(1) + '" cy="' + Y(p.w).toFixed(1) + '" r="4"/>'; }).join('');
    var line = avg.map(function (p) { return X(p.t).toFixed(1) + ',' + Y(p.w).toFixed(1); }).join(' ');
    var xl = '<text class="gt" x="' + pl + '" y="' + (H - 8) + '">' + nice(pts[0].d) + '</text><text class="gt" x="' + (W - pr) + '" y="' + (H - 8) + '" text-anchor="end">' + nice(pts[pts.length - 1].d) + '</text>';
    return '<svg viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Weight ka graph. Dots roz ka weight, line 7 din ka average.">' + g + '<polyline class="ga" points="' + line + '"/>' + dots + xl + '</svg><p class="legend2"><span class="dot2"></span> roz ka weight &nbsp; <span class="line2"></span> 7 din ka average</p>';
  }

  /* ======================= calculator / profile ======================= */
  var calc = $('#cpanel');
  function calcRun() {
    var a = num($('#c-age').value), h = num($('#c-h').value), w = num($('#c-w').value), sex = $('#c-sex').value;
    var act = +$('#c-act').value, def = +$('#c-def').value, out = $('#c-out');
    if (!a || !h || !w) { out.innerHTML = '<p class="empty">Umar, height aur weight daalein.</p>'; return null; }
    var bmr = 10 * w + 6.25 * h - 5 * a + (sex === 'm' ? 5 : -161);
    var tdee = bmr * act, kcal = Math.round((tdee - def) / 10) * 10;
    var warn = kcal < bmr ? '<p class="smsg warn">Ye target aapke BMR (' + Math.round(bmr) + ') se neeche hai. Itna kam na khayein, deficit chhota rakhein.</p>' : '';
    var pLo = Math.round(1.4 * w), pHi = Math.round(2.0 * w), pT = Math.round(1.6 * w / 5) * 5;
    var fat = Math.round(kcal * 0.25 / 9), carb = Math.max(0, Math.round((kcal - pT * 4 - fat * 9) / 4));
    out.innerHTML = '<div class="strow"><div class="st"><span>BMR</span><strong>' + Math.round(bmr) + '</strong></div><div class="st"><span>Maintenance</span><strong>' + Math.round(tdee) + '</strong></div><div class="st hl"><span>Target kcal</span><strong>' + kcal + '</strong></div></div>' +
      '<div class="strow"><div class="st hl"><span>Protein</span><strong>' + pT + ' g</strong></div><div class="st"><span>Fat</span><strong>~' + fat + ' g</strong></div><div class="st"><span>Carbs</span><strong>~' + carb + ' g</strong></div></div>' +
      '<p class="foot">Protein ki range ' + pLo + '–' + pHi + ' g (1.4–2.0 g/kg, ISSN). Target 1.6 g/kg rakha hai. Fat 25% calories se, baaki carbs.</p>' + warn;
    return { age: a, sex: sex, h: h, w: w, act: act, def: def, kcal: kcal, protein: pT };
  }
  function applyProfile() {
    var c = jget('gp-calc', null), eb = $('#hero-eyebrow');
    if (eb && c) eb.textContent = c.age + ' saal · ' + Math.round(c.h) + ' cm · ' + fmt1(c.w) + ' kg · veg (no egg) · desk job';
    if (c) {
      var k = $('#st-kcal'), p = $('#st-prot'), n = $('#st-note');
      if (k) k.textContent = '~' + c.kcal.toLocaleString('en-IN'); if (p) p.textContent = c.protein + ' g';
      if (n) n.textContent = 'Ye numbers aapke Track tab ke calculator se aa rahe hain.';
    }
  }
  function calcInit() {
    if (!calc) return;
    var c = jget('gp-calc', null);
    if (c) { $('#c-age').value = c.age; $('#c-sex').value = c.sex; $('#c-h').value = c.h; $('#c-w').value = c.w; $('#c-act').value = c.act; $('#c-def').value = c.def; }
    calcRun();
    $all('input, select', calc).forEach(function (el) { el.addEventListener('input', calcRun); el.addEventListener('change', calcRun); });
    $('#c-save').addEventListener('click', function () {
      var r = calcRun(); if (!r) return;
      jset('gp-calc', r); $('#c-msg').textContent = 'Save ho gaya. Protein target ' + r.protein + ' g ab habits aur Home par dikhega.'; applyProfile(); renderHabits();
    });
  }

  /* ======================= backup ======================= */
  function exportData() {
    var data = {};
    try { for (var i = 0; i < localStorage.length; i++) { var k = localStorage.key(i); if (k && k.indexOf('gp-') === 0 && k.indexOf('gp-_') !== 0) data[k] = localStorage.getItem(k); } } catch (e) {}
    var blob = new Blob([JSON.stringify({ app: 'gym-plan', v: 1, exported: new Date().toISOString(), data: data }, null, 2)], { type: 'application/json' });
    var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'gym-plan-backup-' + todayIso() + '.json';
    document.body.appendChild(a); a.click(); a.remove(); setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
    $('#bk-msg').textContent = 'Backup file download ho gayi (' + Object.keys(data).length + ' entries).';
  }
  function importData(file) {
    var msg = $('#bk-msg'), r = new FileReader();
    r.onload = function () {
      try {
        var j = JSON.parse(r.result);
        if (!j || j.app !== 'gym-plan' || !j.data) throw new Error('format');
        var n = 0; Object.keys(j.data).forEach(function (k) { if (k.indexOf('gp-') === 0 && k.indexOf('gp-_') !== 0 && typeof j.data[k] === 'string') { store(k, j.data[k]); n++; } });
        msg.textContent = n + ' entries wapas aa gayi. Page dobara load ho raha hai...';
        setTimeout(function () { location.reload(); }, 900);
      } catch (e) { msg.textContent = 'Ye file sahi backup nahi lag rahi. Sirf is site ki "gym-plan-backup" file chalegi.'; }
    };
    r.onerror = function () { msg.textContent = 'File padh nahi payi.'; };
    r.readAsText(file);
  }
  var resetArmed = null;
  function resetAll(btn) {
    if (!resetArmed) { btn.textContent = 'Pakka? Dobara dabayein'; resetArmed = setTimeout(function () { resetArmed = null; btn.textContent = 'Saara data mitayein'; }, 4000); return; }
    clearTimeout(resetArmed); resetArmed = null;
    try { var ks = []; for (var i = 0; i < localStorage.length; i++) { var k = localStorage.key(i); if (k && k.indexOf('gp-') === 0 && k.indexOf('gp-_') !== 0 && k !== 'gp-theme') ks.push(k); } ks.forEach(function (k) { localStorage.removeItem(k); }); } catch (e) {}
    location.reload();
  }

  /* ======================= per-set history ======================= */
  function histKey(name) { return 'gp-hist-' + name; }
  function norm(e) { if (e.s) return e; var s = []; if (e.w != null || e.r != null) s.push({ w: e.w, r: e.r }); return { d: e.d, s: s }; }
  function hGet(name) { var a = jget(histKey(name), []); return Array.isArray(a) ? a.filter(function (e) { return e && e.d; }).map(norm) : []; }
  function readInputs(ex) { var w = $('.wt', ex), r = $('.rp', ex); return { w: w ? num(w.value) : null, r: r ? num(r.value) : null }; }
  function fmtSets(s) {
    var arr = s.filter(Boolean), groups = [];
    arr.forEach(function (x) { var last = groups[groups.length - 1]; if (last && last.w === x.w) last.r.push(x.r); else groups.push({ w: x.w, r: [x.r] }); });
    return groups.map(function (g) { return (g.w != null ? fmt1(g.w) + ' kg' : '–') + (g.r.some(function (v) { return v != null; }) ? ' × ' + g.r.map(function (v) { return v == null ? '?' : v; }).join(', ') : ''); }).join(' · ');
  }
  function recordSet(ex, n, on) {
    var name = ex.getAttribute('data-name'), t = todayIso(), all = hGet(name), cur = null, i;
    for (i = 0; i < all.length; i++) { if (all[i].d === t) { cur = all[i]; all.splice(i, 1); break; } }
    cur = cur || { d: t, s: [] };
    if (on) { var v = readInputs(ex); cur.s[n - 1] = { w: v.w, r: v.r }; for (i = 0; i < n - 1; i++) if (!cur.s[i]) cur.s[i] = null; }
    else { cur.s[n - 1] = null; while (cur.s.length && !cur.s[cur.s.length - 1]) cur.s.pop(); }
    if (cur.s.some(Boolean)) all.push(cur);
    all.sort(function (a, b) { return a.d < b.d ? -1 : 1; });
    all = all.slice(-40);
    if (all.length) jset(histKey(name), all); else store(histKey(name), '');
    renderHint(ex);
  }
  function renderHint(ex) {
    var out = $('.hist', ex), wup = $('.wup', ex); if (!out) return;
    var name = ex.getAttribute('data-name'), h = hGet(name), t = todayIso(), prev = null, cur = null, i;
    for (i = h.length - 1; i >= 0; i--) { if (h[i].d === t) cur = h[i]; else if (!prev) prev = h[i]; }
    var parts = [], top = +ex.getAttribute('data-top'), need = GP.effSets(ex);
    if (cur) parts.push('Aaj: ' + fmtSets(cur.s));
    if (prev) parts.push('Pichli baar (' + nice(prev.d) + '): ' + fmtSets(prev.s));
    if (cur) {
      var maxW = function (e) { return e.s.filter(Boolean).reduce(function (m, x) { return x.w != null ? Math.max(m, x.w) : m; }, 0); };
      var mp = h.filter(function (e) { return e.d !== t; }).reduce(function (m, e) { return Math.max(m, maxW(e)); }, 0);
      if (mp && maxW(cur) > mp) parts.push('<b class="pr">Naya record!</b>');
    }
    var hint = '';
    function allTop(e) { var s = e.s.filter(Boolean); return top && s.length >= need && s.every(function (x) { return x.r != null && x.r >= top; }); }
    if (cur && allTop(cur)) hint = 'Aaj sab sets ' + top + ' reps par hue. Agli baar weight 1–2 kg (machine par 5 kg) badhao.';
    else if (cur && top && cur.s.filter(Boolean).length >= need) hint = 'Top reps ' + top + ' hain. Wahan pahuncho, phir weight badhao.';
    else if (!cur && prev && allTop(prev)) hint = 'Pichli baar sab sets ' + top + ' reps par the. Aaj weight 1–2 kg (machine par 5 kg) badhao.';
    out.innerHTML = esc2(parts.join(' · ')) + (hint ? (parts.length ? ' · ' : '') + hint : '');
    if (wup) {
      var w = readInputs(ex).w;
      wup.textContent = (w && w >= 4 && !cur && GP.prep) ? GP.prep.ramp(w, ex.id) : '';
    }
  }
  function esc2(s) { return s; }   // parts already contain safe markup built here
  function initHist(ex) {
    var rp = $('.rp', ex), wt = $('.wt', ex); if (!rp) return;
    var v = load('gp-r-' + ex.id); if (v) rp.value = v;
    rp.addEventListener('input', function () { store('gp-r-' + ex.id, rp.value); renderHint(ex); });
    wt.addEventListener('input', function () { renderHint(ex); });
    renderHint(ex);
  }
  GP.initHist = initHist;   // also used for the cards made later on the Body tab
  function histInit() { $all('.ex[data-name]').forEach(initHist); }

  /* ======================= weekly volume ======================= */
  function renderVolume() {
    var box = $('#vol-list'); if (!box || !PLAN.day) return;
    var now = new Date(), mon = addDays(now, -((now.getDay() + 6) % 7)), cap = +(document.documentElement.getAttribute('data-cap') === '2' ? 2 : 99);
    var types = GP.weekTypes ? GP.weekTypes() : [];
    var plan = {}, done = {}, g;
    types.forEach(function (t) { (PLAN.day[t] || []).forEach(function (e) { plan[e.g] = (plan[e.g] || 0) + Math.min(e.n, cap); }); });
    var lo = iso(mon), hi = iso(addDays(mon, 6));
    try {
      for (var i = 0; i < localStorage.length; i++) {
        var k = localStorage.key(i); if (!k || k.indexOf('gp-hist-') !== 0) continue;
        var id = k.slice(8), grp = PLAN.map[id] || load('gp-xg-' + id); if (!grp) continue;
        hGet(id).forEach(function (e) { if (e.d >= lo && e.d <= hi) done[grp] = (done[grp] || 0) + e.s.filter(Boolean).length; });
      }
    } catch (e) {}
    var rows = '';
    Object.keys(PLAN.names).forEach(function (grp) {
      var p = plan[grp] || 0, d = done[grp] || 0; if (!p && !d) return;
      var pct = p ? Math.min(100, Math.round(d * 100 / p)) : 100;
      rows += '<li><span class="vn">' + PLAN.names[grp] + '</span><div class="bar" aria-hidden="true"><i style="width:' + pct + '%"></i></div><span class="vv">' + d + ' / ' + p + '</span></li>';
    });
    box.innerHTML = rows || '<li class="empty">Is hafte abhi koi set log nahi hua.</li>';
  }

  /* ======================= warm-up / cool-down player ======================= */
  var wu = $('#wu'), WU = {}, wst = null, wtm = null;
  try { WU = JSON.parse($('#wu-data').textContent); } catch (e) {}
  function mm(s) { s = Math.max(0, Math.ceil(s)); return Math.floor(s / 60) + ':' + pad(s % 60); }
  function wuSrc(m, f) { return GP.prep ? GP.prep.src(m, f) : 'img/' + m.id + '_' + f + '.jpg'; }
  function wuShow() {
    var m = wst.list[wst.i];
    $('#wu-n').textContent = (wst.i + 1) + ' / ' + wst.list.length;
    $('#wu-name').textContent = m.name; $('#wu-cue').textContent = m.cue;
    var nx = wst.list[wst.i + 1]; $('#wu-next').textContent = nx ? 'Agla: ' + nx.name + ' (' + nx.secs + ' sec)' : 'Ye aakhri hai.';
    var im = $('#wu-img'); wst.t0 = Date.now(); wst.f = 0; im.src = wuSrc(m, 0); im.alt = m.name;
    wst.left = m.secs; wst.end = Date.now() + m.secs * 1000; wst.paused = false; $('#wu-pause').textContent = 'Pause';
    wuTick();
  }
  function wuTick() {
    var m = wst.list[wst.i], left = wst.paused ? wst.left : (wst.end - Date.now()) / 1000;
    $('#wu-time').textContent = mm(left);
    $('#wu-bar').style.width = Math.round((1 - Math.max(0, left) / m.secs) * 100) + '%';
    var f = Math.floor((Date.now() - wst.t0) / 1300) % 2;   // the two photos of the move, one after the other
    if (f !== wst.f) { wst.f = f; $('#wu-img').src = wuSrc(m, f); }
    if (!wst.paused && left <= 0) wuNext(true);
  }
  function wuNext(auto) { if (auto) GP.beep(); if (wst.i >= wst.list.length - 1) { wuDone(); return; } wst.i++; wuShow(); }
  function wuDone() {
    clearInterval(wtm);
    $('#wu-name').textContent = 'Ho gaya!';
    $('#wu-cue').textContent = wst.done || (wst.warm ? 'Warm-up poora. Ab pehle exercise ka halka set karein.' : 'Cool-down poora. Pani piyein aur protein lena na bhoolein.');
    $('#wu-time').textContent = '✓'; $('#wu-bar').style.width = '100%'; $('#wu-next').textContent = '';
    var o = hget(todayIso()); o[wst.warm ? 'wu' : 'cd'] = 1; hset(todayIso(), o);
  }
  function wuStart(kind, el) {
    if (!wu) return;
    var k = GP.prep ? GP.prep.resolve(kind, el) : kind, r = GP.prep ? GP.prep.get(k) : null, list = r ? r.list : WU[k];
    if (!list || !list.length) return;
    wst = { kind: k, warm: /^warm/.test(k), list: list, i: 0, done: r ? r.done : '' };
    $('#wu-t').textContent = r ? r.t : (wst.warm ? 'Warm-up' : 'Cool-down');
    wu.hidden = false; document.body.classList.add('noscroll');
    GP.keepAwake();
    GP.openOv('wu', function () { clearInterval(wtm); wst = null; wu.hidden = true; document.body.classList.remove('noscroll'); });
    clearInterval(wtm); wtm = setInterval(function () { if (wst) wuTick(); }, 200);
    wuShow();
  }
  GP.wuStart = wuStart;
  function wuAct(a) {
    if (!wst) return;
    if (a === 'close') GP.closeOv('wu');
    else if (a === 'next') { if (wst.i < wst.list.length - 1) { wst.i++; wuShow(); } else wuDone(); }
    else if (a === 'prev') { if (wst.i > 0) { wst.i--; wuShow(); } }
    else if (a === 'pause') {
      if (wst.paused) { wst.end = Date.now() + wst.left * 1000; wst.paused = false; $('#wu-pause').textContent = 'Pause'; }
      else { wst.left = Math.max(0, (wst.end - Date.now()) / 1000); wst.paused = true; $('#wu-pause').textContent = 'Chalu karein'; }
    }
  }

  /* ======================= account (the page is only served to logged-in users) ======================= */
  var S = window.GPSync, acct = $('#apanel'), forceLogout = false;
  function errText(e) {
    if (!e) return 'Kuch gadbad hui.';
    if (e.code === 'unsynced') return e.count + ' badlav abhi server tak nahi pahunche (internet?). Phir bhi logout karna hai to "Logout" dobara dabayein, ye badlav is device se hat jayenge.';
    if (e.code === 'noapi') return 'Server jawab nahi de raha.';
    if (e instanceof TypeError || e.message === 'Failed to fetch') return 'Internet ya server nahi mil raha.';
    return e.msg || 'Kuch gadbad hui. Dobara try karein.';
  }
  function ago(ms) { if (!ms) return 'abhi tak nahi'; var s = Math.round((Date.now() - ms) / 1000); if (s < 60) return 'abhi'; if (s < 3600) return Math.round(s / 60) + ' min pehle'; if (s < 86400) return Math.round(s / 3600) + ' ghante pehle'; return Math.round(s / 86400) + ' din pehle'; }
  function acctMsg(t, bad) { var m = $('#a-msg'); m.textContent = t || ''; m.classList.toggle('bad', !!bad); }
  function renderAcct() {
    if (!acct || !S) return;
    var s = S.status(), u = s.user; if (!u) return;
    $('#a-email').textContent = u.email;
    $('#a-last').textContent = s.busy ? 'Sync ho raha hai...' : ('Aakhri sync: ' + ago(s.lastSync) + (s.dirty ? ' · ' + s.dirty + ' badlav baaki' : ' · sab saaf'));
    $('#a-pinstate').textContent = u.has_pin ? 'PIN set hai. Login page par "PIN" tab mein email + PIN se jaldi login kar sakte hain.' : 'PIN set nahi hai. PIN se login page par password likhne ki jagah 4–8 ank se login hota hai.';
    $('#a-pin').textContent = u.has_pin ? 'PIN badlein' : 'PIN set karein';
    $('#a-pin-off').hidden = !u.has_pin;
  }
  function toast(msg) {
    var el = $('#toast'); if (!el) return;
    el.innerHTML = '<span>' + msg + '</span><button type="button" data-toast="reload">Refresh</button><button type="button" data-toast="x" aria-label="Band karein">✕</button>'; el.hidden = false;
    clearTimeout(toast.t); toast.t = setTimeout(function () { el.hidden = true; }, 12000);
  }
  function toggleRow(id) { var r = $(id); r.hidden = !r.hidden; if (!r.hidden) { var i = $('input', r); if (i) i.focus(); } return !r.hidden; }
  function acctInit() {
    if (!acct || !S) return;
    S.on(function (kind, data) {
      renderAcct();
      if (kind === 'ok' && data > 0) toast('Doosre device ka naya data aaya.');
    });
    renderAcct();
    $('#a-sync').addEventListener('click', function () { acctMsg('Sync ho raha hai...'); S.sync().then(function (n) { acctMsg(n > 0 ? n + ' badlav server se aaye.' : 'Sab sync hai.'); if (n > 0) toast('Naya data aaya.'); }).catch(function (e) { acctMsg(errText(e), true); }).then(renderAcct); });
    $('#a-logout').addEventListener('click', function () {
      acctMsg('Logout ho raha hai...');
      S.logout(forceLogout).catch(function (e) { if (e && e.code === 'unsynced') forceLogout = true; acctMsg(errText(e), true); });
    });
    $('#a-pin').addEventListener('click', function () { toggleRow('#a-pin-row'); });
    $('#a-pin-save').addEventListener('click', function () {
      var pin = $('#a-pin-new').value.trim(), pw = $('#a-pin-pw').value;
      if (!/^\d{4,8}$/.test(pin)) { acctMsg('PIN 4 se 8 ank ka hona chahiye.', true); return; }
      if (!pw) { acctMsg('Apna password daalein.', true); return; }
      S.setPin(pin, pw).then(function () { $('#a-pin-new').value = ''; $('#a-pin-pw').value = ''; $('#a-pin-row').hidden = true; acctMsg('PIN set ho gaya. Ab login page par PIN se login kar sakte hain.'); renderAcct(); }).catch(function (e) { acctMsg(errText(e), true); });
    });
    $('#a-pin-off').addEventListener('click', function () {
      var pw = $('#a-pin-pw').value;
      if ($('#a-pin-row').hidden) { toggleRow('#a-pin-row'); $('#a-pin-new').closest('label').hidden = true; acctMsg('PIN hatane ke liye apna password daalein, phir "PIN hatayein" dobara dabayein.'); return; }
      if (!pw) { acctMsg('Apna password daalein.', true); return; }
      S.removePin(pw).then(function () { $('#a-pin-pw').value = ''; $('#a-pin-row').hidden = true; $('#a-pin-new').closest('label').hidden = false; acctMsg('PIN hata diya.'); renderAcct(); }).catch(function (e) { acctMsg(errText(e), true); });
    });
    $('#a-del').addEventListener('click', function () {
      var row = $('#a-del-row');
      if (row.hidden) { toggleRow('#a-del-row'); return; }
      var pw = $('#a-del-pass').value; if (!pw) { acctMsg('Password daalein.', true); return; }
      S.deleteAccount(pw).catch(function (e) { acctMsg(errText(e), true); });
    });
    $('#a-email-btn').addEventListener('click', function () {
      var row = $('#a-email-row');
      if (row.hidden) { toggleRow('#a-email-row'); return; }
      var em = $('#a-email-new').value.trim(), pw = $('#a-email-pw').value;
      if (!em || !pw) { acctMsg('Naya email aur password daalein.', true); return; }
      S.changeEmail(em, pw).then(function (j) { row.hidden = true; $('#a-email-new').value = ''; $('#a-email-pw').value = ''; acctMsg('Email badal gaya: ' + j.email + '. Agli baar isi se login karein.'); renderAcct(); }).catch(function (e) { acctMsg(errText(e), true); });
    });
    $('#a-pw').addEventListener('click', function () {
      var row = $('#a-pw-row');
      if (row.hidden) { toggleRow('#a-pw-row'); return; }
      var o = $('#a-old').value, n = $('#a-new').value; if (!o || !n) { acctMsg('Dono password daalein.', true); return; }
      S.changePassword(o, n).then(function () { row.hidden = true; $('#a-old').value = ''; $('#a-new').value = ''; acctMsg('Password badal gaya. Doosre devices par dobara login karna padega.'); }).catch(function (e) { acctMsg(errText(e), true); });
    });
  }

  /* ======================= events ======================= */
  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if ((b = t.closest('[data-h]'))) { updateHab(function (o) { o.water = Math.max(0, Math.min(40, (o.water || 0) + (+b.getAttribute('data-d')))); }); return; }
    if ((b = t.closest('[data-p]'))) { updateHab(function (o) { o.pa = (o.pa || []).concat(+b.getAttribute('data-p')); }); return; }
    if (t.closest('#b-padd')) { var v = num($('#i-pcustom').value); if (v && v > 0 && v < 500) { updateHab(function (o) { o.pa = (o.pa || []).concat(Math.round(v)); }); $('#i-pcustom').value = ''; } return; }
    if (t.closest('#b-pundo')) { updateHab(function (o) { o.pa = (o.pa || []).slice(0, -1); }); return; }
    if (t.closest('#hab-today')) { selDate = todayIso(); renderHabits(); return; }
    if ((b = t.closest('[data-qdone]'))) { quickDone(b.getAttribute('data-qdone')); return; }
    if (t.closest('[data-qundo]')) { quickUndo(); return; }
    if (t.closest('[data-qwalk]')) { updateHab(function (o) { if (o.wk) delete o.wk; else o.wk = 1; }); return; }
    if ((b = t.closest('.cd'))) { selDate = b.getAttribute('data-d'); renderHabits(); return; }
    if ((b = t.closest('[data-del]'))) { var d = b.getAttribute('data-del'); jset('gp-log', getLog().filter(function (x) { return x.d !== d; })); renderLog(); return; }
    if (t.closest('#bk-export')) { exportData(); return; }
    if (t.closest('#bk-reset')) { resetAll(t.closest('#bk-reset')); return; }
    if ((b = t.closest('[data-wu]'))) { wuStart(b.getAttribute('data-wu'), b); return; }
    if ((b = t.closest('[data-wu-act]'))) { wuAct(b.getAttribute('data-wu-act')); return; }
    if ((b = t.closest('[data-toast]'))) { if (b.getAttribute('data-toast') === 'reload') location.reload(); else $('#toast').hidden = true; return; }
    if ((b = t.closest('.setb'))) {
      var ex = b.closest('.ex');
      if (ex && ex.getAttribute('data-name')) recordSet(ex, +b.getAttribute('data-n'), b.classList.contains('on'));
      setTimeout(markTrained, 0);
      return;
    }
    if (t.closest('[data-reset]')) setTimeout(markTrained, 0);
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && wu && !wu.hidden) GP.closeOv('wu'); });

  if (hab) {
    $('#i-steps').addEventListener('input', debounce(function () { var v = num(this.value); updateHab(function (o) { if (v == null || v < 0) delete o.steps; else o.steps = Math.round(v); }); }.bind($('#i-steps')), 500));
    $('#i-sleep').addEventListener('input', debounce(function () { var v = num(this.value); updateHab(function (o) { if (v == null || v < 0 || v > 24) delete o.sleep; else o.sleep = v; }); }.bind($('#i-sleep')), 500));
  }
  var form = $('#lg-form');
  if (form) {
    $('#lg-date').value = todayIso(); $('#lg-date').max = todayIso();
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var d = $('#lg-date').value, w = num($('#lg-w').value), c = num($('#lg-c').value), msg = $('#lg-msg');
      if (!d) { msg.textContent = 'Tarikh chunein.'; return; }
      var okW = w != null && w >= 20 && w <= 400, okC = c != null && c >= 30 && c <= 300;
      if (!okW && !okC) { msg.textContent = 'Weight (20–400 kg) ya kamar (30–300 cm) daalein.'; return; }
      var log = getLog(), cur = log.filter(function (x) { return x.d === d; })[0];
      if (!cur) { cur = { d: d, w: null, c: null }; log.push(cur); }
      if (okW) cur.w = w;
      if (okC) cur.c = c;
      jset('gp-log', log); $('#lg-w').value = ''; $('#lg-c').value = ''; msg.textContent = 'Save ho gaya.'; renderLog();
    });
  }
  var imp = $('#bk-file');
  if (imp) imp.addEventListener('change', function () { if (imp.files && imp.files[0]) importData(imp.files[0]); imp.value = ''; });

  /* ======================= init ======================= */
  applyProfile(); renderHabits(); renderLog(); calcInit(); histInit(); renderVolume(); acctInit();
  window.addEventListener('focus', function () { if (selDate === todayIso()) renderHabits(); renderVolume(); renderLog(); });
  GP.onShowTrack = function () { renderHabits(); renderVolume(); renderAcct(); };
  GP.stats = { streak: streak, hget: hget, sum: sum, proteinTarget: proteinTarget, getLog: getLog, TARGET: TARGET };
})();
