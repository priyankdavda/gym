/* "Best exercise" tab: the researched list (data/best.json) of the best exercises for every muscle, level by level.
   Level 1 = best, Level 2 = very good, Level 3 = for variety. Each exercise has its photo (from the big list in library.js)
   and opens the normal exercise card (sets, weight, reps, history) when tapped. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all;
  var root = $('#best'); if (!root) return;
  var DATA = null, loading = null, grp = 'all', lvl = 'all', ready = false;
  var mode = 'lvl';
  var LV = [['Level 1', 'Sabse best'], ['Level 2', 'Bahut achhi'], ['Level 3', 'Variety ke liye']];

  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function T(s) { return window.T ? window.T(s) : s; }

  function load() {
    if (DATA) return Promise.resolve();
    if (!loading) loading = fetch('data/best.json?v=2').then(function (r) { if (!r.ok) throw new Error('http'); return r.json(); })
      .then(function (d) { DATA = d; }).catch(function (e) { loading = null; throw e; });
    return loading;
  }
  function setMode(m) {
    mode = m;
    $all('#bs-mode [data-bs-mode]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-bs-mode') === m); });
    $('#bs-v-lvl').hidden = m !== 'lvl'; $('#bs-v-ppl').hidden = m !== 'ppl';
    if (m === 'ppl' && GP.ppl) GP.ppl.start();
  }
  function libReady() { return GP.lib ? GP.lib.ready() : Promise.resolve(); }

  // item = [name, library id or null, flags ("g" growth study, "h" hard at the start), easier option, id of a similar photo, note]
  function item(it, i) {
    var name = it[0], id = it[1], flags = it[2] || '', alt = it[3] || '', like = it[4], note = it[5] || '';
    var photoId = id || like, e = photoId && GP.lib ? GP.lib.get(photoId) : null;
    var src = e ? GP.lib.photo(e, 0) : 'icons/icon-192.png';
    var badges = '';
    if (flags.indexOf('g') >= 0) badges += '<span class="bs-b g" title="Is exercise par muscle growth wali study mein achha result mila">✅ Growth</span>';
    if (flags.indexOf('h') >= 0) badges += '<span class="bs-b h" title="Shuruaat mein mushkil">🔺 Mushkil</span>';
    var sub = '';
    if (alt && flags.indexOf('h') >= 0) sub = '<small class="bs-alt">Pehle aasaan: ' + esc(alt) + '</small>';
    else if (alt) sub = '<small class="bs-alt">' + esc(alt) + '</small>';
    else if (!id) sub = '<small class="bs-alt">Photo milti-julti hai</small>';
    if (note) sub += '<small class="bs-alt">' + esc(T(note)) + '</small>';   // e.g. the photo shows a similar exercise
    var inner = '<img src="' + src + '" alt="" loading="lazy" width="76" height="57"><span class="bs-t"><strong>' + esc(name) + '</strong>' + (badges ? '<span class="bs-bs">' + badges + '</span>' : '') + sub + '</span>';
    if (!id) return '<div class="bs-it bs-it-x">' + inner + '</div>';
    return '<button type="button" class="bs-it" data-bs-open="' + esc(id) + '">' + inner + '<span class="bs-go" aria-hidden="true">›</span></button>';
  }

  function render() {
    if (!DATA) return;
    var h = '';
    DATA.groups.forEach(function (g) {
      if (grp !== 'all' && g.k !== grp) return;
      h += '<h3 class="bs-grp">' + esc(T(g.t)) + '</h3>';
      g.m.forEach(function (m) {
        var lv = '';
        m.l.forEach(function (items, i) {
          if (lvl !== 'all' && +lvl !== i + 1) return;
          if (!items.length) return;
          lv += '<div class="bs-lv l' + (i + 1) + '"><p class="bs-lh"><b>' + LV[i][0] + '</b><span>' + LV[i][1] + '</span></p><div class="bs-items">' + items.map(item).join('') + '</div></div>';
        });
        if (lv) h += '<section class="panel bs-m"><h4>' + esc(T(m.t)) + '</h4>' + lv + '</section>';
      });
    });
    $('#bs-list').innerHTML = h || '<p class="muted2">Kuch nahi mila.</p>';
  }
  function chips() {
    var G = [['all', 'Sab']].concat(DATA ? DATA.groups.map(function (g) { return [g.k, g.t]; }) : []);
    $('#bs-grp').innerHTML = G.map(function (x) { return '<button type="button" data-bs-grp="' + x[0] + '" aria-pressed="' + (grp === x[0]) + '">' + esc(T(x[1])) + '</button>'; }).join('');
    $('#bs-lvl').innerHTML = [['all', 'Sab levels'], ['1', 'Level 1'], ['2', 'Level 2'], ['3', 'Level 3']].map(function (x) {
      return '<button type="button" data-bs-lvl="' + x[0] + '" aria-pressed="' + (lvl === x[0]) + '">' + esc(T(x[1])) + '</button>';
    }).join('');
  }
  function start() {
    if (ready) return; ready = true;
    $('#bs-list').innerHTML = '<p class="muted2">List aa rahi hai…</p>';
    Promise.all([load(), libReady().catch(function () {})]).then(function () { chips(); render(); }, function () {
      ready = false; $('#bs-list').innerHTML = '<p class="muted2">List load nahi hui. Internet check karke dobara kholein.</p>';
    });
  }

  root.addEventListener('click', function (e) {
    var t = e.target, b;
    if ((b = t.closest('[data-bs-mode]'))) { setMode(b.getAttribute('data-bs-mode')); return; }
    if ((b = t.closest('[data-bs-grp]'))) { grp = b.getAttribute('data-bs-grp'); chips(); render(); return; }
    if ((b = t.closest('[data-bs-lvl]'))) { lvl = b.getAttribute('data-bs-lvl'); chips(); render(); return; }
    if ((b = t.closest('[data-bs-open]'))) { if (GP.lib) GP.lib.open(b.getAttribute('data-bs-open')); return; }
  });
  GP.hooks.push(function (id) { if (id === 'best') start(); });
  window.addEventListener('gp-lang', function () { if (DATA && ready) { chips(); render(); } });
  var active = $('.panel-tab.active'); if (active && active.getAttribute('data-tab') === 'best') start();
})();
