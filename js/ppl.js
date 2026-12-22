/* "6 din ka plan" (Push / Pull / Legs), a separate view inside the "Best exercises" tab (data/ppl.json).
   Its exercises are NOT linked to Din A/B/C or to the level list: every row has its own card, with its own weight,
   reps, sets and history (library.js builds the card, named "P-<weekday>-<exercise>"). It is not counted in the old plan's weekly volume. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$;
  var root = $('#bs-v-ppl'); if (!root) return;
  var PPL = null, loading = null, started = false;
  var BIG = { Incline_Dumbbell_Press: 1, Leverage_Chest_Press: 1, Dumbbell_Shoulder_Press: 1, 'Wide-Grip_Lat_Pulldown': 1, Dumbbell_Incline_Row: 1, Dumbbell_Bench_Press: 1,
    Machine_Shoulder_Military_Press: 1, Seated_Cable_Rows: 1, Underhand_Cable_Pulldowns: 1, Leg_Press: 1, Goblet_Squat: 1, Romanian_Deadlift: 1, Barbell_Hip_Thrust: 1 };   // big lifts rest 2 min, small ones 90 sec

  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function T(s) { return window.T ? window.T(s) : s; }
  function load() {
    if (PPL) return Promise.resolve();
    if (!loading) loading = fetch('data/ppl.json?v=1').then(function (r) { if (!r.ok) throw new Error('http'); return r.json(); })
      .then(function (d) { PPL = d; }).catch(function (e) { loading = null; throw e; });
    return loading;
  }
  function libReady() { return GP.lib ? GP.lib.ready() : Promise.resolve(); }

  // ex = [name, library id, "sets × reps", optional note]
  function opts(d, it) {
    var sets = parseInt(it[2], 10) || 2, nums = String(it[2]).split('×')[1] || '', top = /sec/.test(nums) ? 0 : +(nums.match(/\d+/g) || [0]).pop();
    return { key: d.wd + '-' + it[1], id: it[1], sets: sets, reps: it[2], top: top, rest: BIG[it[1]] ? 120 : 90 };
  }
  function item(d, it, i) {
    var id = it[1], e = GP.lib ? GP.lib.get(id) : null, src = e ? GP.lib.photo(e, 0) : 'icons/icon-192.png';
    return '<button type="button" class="bs-it" data-pp-day="' + d.wd + '" data-pp-i="' + i + '"><span class="bs-n">' + (i + 1) + '</span><img src="' + src + '" alt="" loading="lazy" width="76" height="57"><span class="bs-t"><strong>' + esc(it[0]) + '</strong>' +
      '<span class="bs-sr">' + esc(it[2]) + '</span>' + (it[3] ? '<small class="bs-alt">' + esc(it[3]) + '</small>' : '') + '</span><span class="bs-go" aria-hidden="true">›</span></button>';
  }
  function render() {
    if (!PPL) return;
    $('#pp-t').textContent = T(PPL.title); $('#pp-i').textContent = T(PPL.intro);
    var today = new Date().getDay(), h = '';
    PPL.days.forEach(function (d) {
      var rest = !d.ex.length, cls = 'panel bs-day k-' + d.k.toLowerCase() + (d.wd === today ? ' today' : '');
      h += '<section class="' + cls + '"><header class="bs-dh"><span class="bs-dd">' + esc(T(d.d)) + '</span><span class="bs-dk">' + esc(T(d.k)) + '</span>' + (d.wd === today ? '<span class="bs-tn">Aaj</span>' : '') + '</header>' +
        '<p class="bs-ds">' + esc(T(d.s)) + (rest ? '' : ' · ' + d.ex.length + ' exercise') + '</p>' +
        (rest ? '<p class="muted2">Aaj aaram. Halka walk ya stretching kar sakte hain.</p>' : '<div class="bs-items">' + d.ex.map(function (it, i) { return item(d, it, i); }).join('') + '</div>') + '</section>';
    });
    h += '<div class="panel bs-note"><h3>Kaise karna hai</h3><ul>' + PPL.how.map(function (x) { return '<li><b>' + esc(T(x[0])) + ':</b> ' + esc(T(x[1])) + '</li>'; }).join('') + '</ul><p class="bs-warn">⚠ ' + esc(T(PPL.warn)) + '</p></div>';
    $('#pp-list').innerHTML = h;
  }
  function start() {
    if (started) return; started = true;
    $('#pp-list').innerHTML = '<p class="muted2">Plan aa raha hai…</p>';
    Promise.all([load(), libReady().catch(function () {})]).then(render, function () {
      started = false; $('#pp-list').innerHTML = '<p class="muted2">Plan load nahi hua. Internet check karke dobara kholein.</p>';
    });
  }
  root.addEventListener('click', function (e) {
    var b = e.target.closest('[data-pp-day]'); if (!b || !PPL || !GP.lib) return;
    var d = PPL.days.filter(function (x) { return x.wd === +b.getAttribute('data-pp-day'); })[0], it = d && d.ex[+b.getAttribute('data-pp-i')];
    if (it) GP.lib.openPlan(opts(d, it));
  });
  GP.ppl = { start: start };
  window.addEventListener('gp-lang', function () { if (PPL && started) render(); });
})();
