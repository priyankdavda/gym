/* Workout mode: one exercise per screen, big "Set done" button, swipe left/right to move between exercises,
   rest timer, screen stays on. It reuses the exercise cards of the page (same set ticks, weight, reps, history).
   It works on a day (A/B/C) or on any list of exercises (Muscle focus). */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all;
  var wm = $('#wm'); if (!wm) return;
  var body = $('#wm-body'), stage = $('#wm-stage') || body.parentNode, st = null, busy = false;
  function T(s) { return window.T ? window.T(s) : s; }
  function low() { return document.documentElement.getAttribute('data-motion') === 'low'; }

  function cards() { return st ? st.list : []; }
  function card() { return st && st.list[st.i]; }
  function fire(el, type) { el.dispatchEvent(new Event(type, { bubbles: true })); }
  function dayList(key) { var sec = $('#din-' + key.toLowerCase()); return sec ? $all(':scope > .ex', sec) : []; }

  function totals() {
    var done = 0, total = 0;
    cards().forEach(function (ex) { total += GP.effSets(ex); done += $all('.setb.on', ex).length; });
    return { done: done, total: total };
  }
  function exDone(ex) { return $all('.setb.on', ex).length >= GP.effSets(ex); }

  /* today's workout counts for the dashboard even when it was started from there */
  function credit() {
    if (!st) return;
    var t = totals(), day = GP.iso(new Date()), o = GP.jget('gp-h-' + day, {}), key = st.custom ? 'F' : st.key, before = JSON.stringify(o);
    var ok = st.custom ? t.done >= 1 : (t.total && t.done / t.total >= 0.6);
    if (ok) { o.tr = key; o.sets = t.done; delete o.sk; } else if (o.tr === key) { delete o.tr; delete o.sets; }
    if (JSON.stringify(o) !== before) { GP.store('gp-h-' + day, JSON.stringify(o)); try { window.dispatchEvent(new Event('focus')); } catch (e) {} }
  }

  /* the warm-up of the day, offered once at the first exercise */
  function warmBtn() {
    var P = GP.prep; if (!P) return '';
    var k = st.custom ? 'warm' : 'warm-' + st.key, m = st.custom ? 4 : P.mins(k), did = GP.jget('gp-h-' + GP.iso(new Date()), {}).wu;
    return '<div class="wmwarm"><button type="button" class="btns" data-wu="' + k + '">' + (did ? 'Warm-up ho gaya ✓ · dobara karein' : 'Pehle warm-up karein (~' + m + ' min)') + '</button><small>Phir pehle exercise ke ramp-up sets (weight ke neeche likhe hain).</small></div>';
  }
  function render() {
    var list = cards(), n = list.length;
    if (!st) return;
    if (st.i >= n) { finish(); return; }
    var ex = card();
    var name = $('.exh h3', ex).childNodes, title = '';
    for (var i = 0; i < name.length; i++) { if (name[i].nodeType === 3) title += name[i].textContent; }
    title = title.trim() || $('.exh h3', ex).textContent.replace(/^\d+/, '').trim();
    var sub = $('.exsub', ex).textContent, specs = $all('.specs dd', ex).map(function (d) { return d.textContent; });
    var sets = GP.effSets(ex), pics = $all('.pics img', ex).map(function (im) { return im.getAttribute('src'); });
    var setBtns = '';
    for (var s = 1; s <= sets; s++) setBtns += '<button type="button" class="wmset" data-wm-set="' + s + '" aria-pressed="false" aria-label="Set ' + s + ' ho gaya">' + s + '</button>';
    var vid = $('.vid', ex), guide = $all('details.sec', ex).filter(function (d) { return d.classList.contains('gripsec') || /Steps/.test($('summary', d).textContent); })
      .map(function (d) { return '<details class="sec">' + d.innerHTML + '</details>'; }).join('');
    body.innerHTML =
      (pics.length ? '<div class="wmpics"><img src="' + pics[0] + '" alt="" draggable="false"><img src="' + (pics[1] || pics[0]) + '" alt="" draggable="false"></div>' : '') +
      (st.i === 0 ? warmBtn() : '') +
      '<h2 class="wmname">' + title + '</h2><p class="wmsub">' + sub + '</p>' +
      '<div class="wmspecs"><span><small>Sets × Reps</small><b>' + specs[0] + '</b></span><span><small>Rest</small><b>' + specs[1] + '</b></span></div>' +
      '<p class="wmstart">Shuru ka weight: ' + specs[2] + '</p>' +
      '<div class="wmsets" role="group" aria-label="Sets">' + setBtns + '</div>' +
      '<div class="wmfields">' +
        '<div class="wmf"><span>Weight (kg)</span><button type="button" data-wm-step="w" data-d="-1" aria-label="Weight 1 kam">−</button><input id="wm-w" type="number" inputmode="decimal" step="0.5" min="0"><button type="button" data-wm-step="w" data-d="1" aria-label="Weight 1 zyada">+</button></div>' +
        '<div class="wmf"><span>Reps</span><button type="button" data-wm-step="r" data-d="-1" aria-label="Reps 1 kam">−</button><input id="wm-r" type="number" inputmode="numeric" min="0"><button type="button" data-wm-step="r" data-d="1" aria-label="Reps 1 zyada">+</button></div>' +
      '</div>' +
      '<p class="hist wmhist" id="wm-hist" aria-live="polite"></p><p class="wup" id="wm-wup"></p>' +
      (vid ? '<a class="vid" href="' + vid.getAttribute('href') + '" target="_blank" rel="noopener noreferrer">▶ Form video dekhein</a>' : '') +
      '<div class="wmguide">' + guide + '</div>';
    $('#wm-go').hidden = false; $('#wm-swipe').hidden = false;
    $('#wm-day').textContent = st.label;
    $('#wm-pos').textContent = (st.i + 1) + ' / ' + n;
    $('[data-wm-act="prev"]').disabled = st.i === 0;
    $('[data-wm-act="next"]').disabled = false;
    $('[data-wm-act="next"]').textContent = st.i === n - 1 ? 'Khatam →' : 'Agla →';
    $all('.wmguide details', body).forEach(function (d) { d.open = false; });
    var w = $('#wm-w'), r = $('#wm-r'), cw = $('.wt', ex), cr = $('.rp', ex);
    w.value = cw.value; r.value = cr.value;
    w.addEventListener('input', function () { cw.value = w.value; fire(cw, 'input'); fire(cw, 'change'); mirror(); });
    r.addEventListener('input', function () { cr.value = r.value; fire(cr, 'input'); fire(cr, 'change'); mirror(); });
    body.scrollTop = 0; stage.scrollTop = 0;
    // warm the next photos so the swipe is instant
    var nx = list[st.i + 1]; if (nx) $all('.pics img', nx).forEach(function (im) { var p = new Image(); p.src = im.getAttribute('src'); });
    sync();
  }

  function dots() {
    var el = $('#wm-dots'); if (!el || !st) return;
    el.innerHTML = cards().map(function (ex, i) { return '<i class="' + (exDone(ex) ? 'ok' : '') + (i === st.i ? ' now' : '') + '"></i>'; }).join('');
  }
  function mirror() {   // copy hint lines the card computed
    var ex = card(); if (!ex) return;
    var h = $('.hist', ex), w = $('.wup', ex);
    if ($('#wm-hist')) { $('#wm-hist').innerHTML = h ? h.innerHTML : ''; $('#wm-wup').textContent = w ? w.textContent : ''; }
  }
  function sync() {
    var ex = card(); if (!ex || !$('#wm-go')) return;
    var firstOff = 0, nSets = 0;
    $all('.wmset', body).forEach(function (b) {
      var on = $('.setb[data-n="' + b.getAttribute('data-wm-set') + '"]', ex).classList.contains('on');
      b.classList.toggle('on', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); nSets++;
      if (!on && !firstOff) firstOff = +b.getAttribute('data-wm-set');
    });
    var go = $('#wm-go'), last = st.i === cards().length - 1;
    go.classList.toggle('all', !firstOff);
    go.textContent = firstOff ? 'Set ' + firstOff + ' ho gaya ✓' : (last ? 'Workout khatam ✓' : 'Exercise poori ✓ · Agla →');
    $('#wm-swipe').textContent = firstOff ? '← → swipe karke exercise badlein' : (last ? '← swipe karke workout khatam karein' : '← swipe karein: agla exercise');
    var t = totals(); $('#wm-bar').style.width = (t.total ? Math.round(t.done * 100 / t.total) : 0) + '%';
    $('#wm-wake').textContent = GP.awake() ? 'Screen on' : '';
    dots(); mirror(); credit();
  }
  function finish() {
    var t = totals();
    st.i = cards().length;
    body.innerHTML = '<div class="wmdone"><h2>Workout khatam</h2><p>' + t.done + ' / ' + t.total + ' sets hue.</p>' +
      '<p class="muted2">Ab muscle release aur cool-down karein, pani piyein aur protein poora karein.</p>' +
      '<div class="bkrow"><button type="button" class="btnp" data-wu="' + (st.custom ? 'cool' : 'cool-' + st.key) + '">Muscle release + cool-down' + (GP.prep && !st.custom ? ' (~' + GP.prep.mins('cool-' + st.key) + ' min)' : '') + '</button><button type="button" class="btns" data-wm-act="close">Band karein</button></div>' +
      '<div class="bkrow"><button type="button" class="btns" data-open-record>Din ka record bharein</button></div></div>';
    $('#wm-go').hidden = true; $('#wm-swipe').hidden = true;
    $('#wm-pos').textContent = 'Ho gaya'; $('[data-wm-act="next"]').textContent = 'Khatam'; $('[data-wm-act="next"]').disabled = true; $('[data-wm-act="prev"]').disabled = false;
    $('#wm-bar').style.width = '100%'; dots(); credit();
    try { if (navigator.vibrate) navigator.vibrate([30, 40, 30]); } catch (e) {}
  }

  /* ---------- moving between exercises (animated, also used by swipe) ---------- */
  function ease(el, ms, fn) { el.style.transition = 'transform ' + ms + 'ms cubic-bezier(.22,.8,.24,1), opacity ' + ms + 'ms ease'; fn(); }
  function move(dir, from) {   // dir +1 next, -1 previous; `from` = current drag offset in px
    if (!st || busy) return;
    var target = st.i + dir, n = cards().length;
    if (target < 0 || target > n) { snapBack(); return; }
    if (low()) { st.i = target; render(); return; }
    busy = true;
    var w = stage.clientWidth || 360, out = dir > 0 ? -w : w;
    ease(body, 170, function () { body.style.transform = 'translate3d(' + out + 'px,0,0)'; body.style.opacity = '0'; });
    setTimeout(function () {
      st.i = target; render();
      body.style.transition = 'none'; body.style.transform = 'translate3d(' + (-out * 0.35) + 'px,0,0)'; body.style.opacity = '0';
      void body.offsetWidth;
      ease(body, 260, function () { body.style.transform = 'translate3d(0,0,0)'; body.style.opacity = '1'; });
      setTimeout(function () { busy = false; body.style.transition = ''; body.style.transform = ''; body.style.opacity = ''; }, 270);
    }, 175);
  }
  function snapBack() {
    if (low()) { body.style.transform = ''; body.style.opacity = ''; return; }
    ease(body, 240, function () { body.style.transform = 'translate3d(0,0,0)'; body.style.opacity = '1'; });
    setTimeout(function () { body.style.transition = ''; body.style.transform = ''; body.style.opacity = ''; }, 250);
  }

  /* ---------- swipe (pointer events: touch, pen and mouse) ---------- */
  var drag = null, swallow = false;
  stage.addEventListener('pointerdown', function (e) {
    if (!st || busy || (e.pointerType === 'mouse' && e.button !== 0)) return;
    if (e.target.closest('input, textarea, select, summary, a')) return;
    drag = { x: e.clientX, y: e.clientY, t: Date.now(), on: false, id: e.pointerId, dx: 0 };
  });
  stage.addEventListener('pointermove', function (e) {
    if (!drag || e.pointerId !== drag.id) return;
    var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
    if (!drag.on) {
      if (Math.abs(dx) > 12 && Math.abs(dx) > Math.abs(dy) * 1.5) { drag.on = true; try { stage.setPointerCapture(e.pointerId); } catch (x) {} body.style.transition = 'none'; body.classList.add('dragging'); }
      else if (Math.abs(dy) > 12) { drag = null; return; }
      else return;
    }
    var atStart = dx > 0 && st.i === 0, atEnd = dx < 0 && st.i >= cards().length;
    var shown = (atStart || atEnd) ? dx * 0.22 : dx;
    drag.dx = dx;
    body.style.transform = 'translate3d(' + shown + 'px,0,0)';
    body.style.opacity = String(1 - Math.min(Math.abs(shown) / (stage.clientWidth || 360), 0.5));
  });
  function endDrag(e) {
    if (!drag || (e && e.pointerId !== drag.id)) return;
    var d = drag; drag = null; body.classList.remove('dragging');
    if (!d.on) return;
    swallow = true; setTimeout(function () { swallow = false; }, 60);
    var dx = d.dx, v = dx / Math.max(1, Date.now() - d.t), w = stage.clientWidth || 360;
    var dir = dx < 0 ? 1 : -1;
    if ((Math.abs(dx) > w * 0.2 || (Math.abs(v) > 0.45 && Math.abs(dx) > 28)) && st.i + dir >= 0 && st.i + dir <= cards().length) move(dir);
    else snapBack();
  }
  stage.addEventListener('pointerup', endDrag);
  stage.addEventListener('pointercancel', endDrag);
  stage.addEventListener('click', function (e) { if (swallow) { e.stopPropagation(); e.preventDefault(); } }, true);
  document.addEventListener('keydown', function (e) {
    if (!st || wm.hidden || /^(INPUT|TEXTAREA|SELECT)$/.test((e.target || {}).nodeName)) return;
    if (e.key === 'ArrowRight') { move(1); } else if (e.key === 'ArrowLeft') { move(-1); }
  });

  /* ---------- open ---------- */
  function start(newSt, idx) {
    st = newSt;
    var list = cards();
    if (!list.length) { st = null; return false; }
    if (idx == null) { var firstOpen = list.findIndex(function (ex) { return $all('.setb.on', ex).length < GP.effSets(ex); }); st.i = firstOpen < 0 ? 0 : firstOpen; }
    else st.i = idx;
    wm.hidden = false; document.body.classList.add('noscroll');
    GP.keepAwake();
    GP.openOv('wm', function () { credit(); wm.hidden = true; document.body.classList.remove('noscroll'); st = null; GP.refreshAll(); try { window.dispatchEvent(new Event('focus')); } catch (e) {} });
    body.style.transform = ''; body.style.opacity = ''; busy = false;
    render();
    return true;
  }
  function open(key, idx) { if (!$('#din-' + key.toLowerCase())) return; start({ key: key, list: dayList(key), i: 0, label: 'Din ' + key + ' · ' + GP.plan.label[key], custom: false }, idx); }
  function openList(ids, label) {
    var list = ids.map(function (id) { return document.getElementById(id); }).filter(Boolean);
    start({ key: null, list: list, i: 0, label: label || 'Muscle focus', custom: true });
  }
  GP.workout = { open: open, openList: openList, isOpen: function () { return !!st && !wm.hidden; } };

  document.addEventListener('click', function (e) {
    var t = e.target, b;
    if ((b = t.closest('[data-wm]'))) { open(b.getAttribute('data-wm')); return; }
    if (!st || wm.hidden) return;
    if ((b = t.closest('[data-wm-act]'))) {
      var a = b.getAttribute('data-wm-act');
      if (a === 'close') GP.closeOv('wm');
      else if (a === 'prev') move(-1);
      else if (a === 'next') move(1);
      return;
    }
    if (t.closest('#wm-go')) {
      var ex0 = card(), off = ex0 && $all('.setb', ex0).filter(function (x) { return !x.classList.contains('on') && +x.getAttribute('data-n') <= GP.effSets(ex0); })[0];
      if (off) { off.click(); try { if (navigator.vibrate) navigator.vibrate(14); } catch (x) {} setTimeout(sync, 40); }
      else move(1);
      return;
    }
    if ((b = t.closest('[data-wm-set]'))) {
      var ex = card(); $('.setb[data-n="' + b.getAttribute('data-wm-set') + '"]', ex).click();
      setTimeout(sync, 30);
      return;
    }
    if ((b = t.closest('[data-wm-step]'))) {
      var k = b.getAttribute('data-wm-step'), inp = $(k === 'w' ? '#wm-w' : '#wm-r'), d = +b.getAttribute('data-d');
      var cur = parseFloat(inp.value) || 0;
      inp.value = Math.max(0, Math.round((cur + d) * 10) / 10); fire(inp, 'input');
      return;
    }
  });
  // other scripts re-render hints after a set is ticked: keep the overlay in step
  document.addEventListener('click', function (e) { if (st && !wm.hidden && e.target.closest('.wmset')) setTimeout(sync, 80); });
})();
