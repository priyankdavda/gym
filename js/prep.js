/* Prep and recovery: a warm-up and a muscle release + cool-down for every training day (A, B, C), and the ramp-up
   (warm-up) sets worked out from the weight written in the card.
   The moves use the photos of the exercise library (img/lib/<id>-0.jpg and -1.jpg); the timer that plays them is in track.js.
   A routine is {t: title, done: message at the end, list: [{id, name, secs, cue, lib, opt}]}. "opt" moves need a foam roller
   and are left out when the foam roller switch (gp-foam) is off. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var $ = GP.$, $all = GP.$all;
  function T(s) { return window.T ? window.T(s) : s; }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  function mv(id, name, secs, cue, opt) { var m = { id: id, name: name, secs: secs, cue: cue, lib: 1 }; if (opt) m.opt = 1; return m; }
  /* a few moves only have the older photo set img/<id>_0.jpg */
  function old(id, name, secs, cue) { var m = mv(id, name, secs, cue); m.lib = 0; return m; }
  function src(m, i) { return m.lib ? "img/lib/" + m.id + "-" + i + ".jpg" : "img/" + m.id + "_" + i + ".jpg"; }
  function roll(id, name, secs, cue) { return mv(id, 'Foam roll: ' + name, secs, cue + ' Foam roller nahi hai to ye move chhod dein.', true); }

  var DAYS = { A: 'Din A (Chest + Triceps)', B: 'Din B (Back + Biceps)', C: 'Din C (Legs + Shoulders)' };

  /* 3 min of light cardio first: it is what actually raises the body temperature */
  var PULSE = mv('Walking_Treadmill', 'Pehle halki cardio', 180, 'Treadmill par tez walk, cycle ya cross-trainer, halki speed se. 3 min mein saans thodi tez ho par baat kar sakein, halka pasina aaye.');
  var PULSE_BIKE = mv('Bicycling_Stationary', 'Pehle halki cycle', 180, 'Cycle par halka resistance, 60–80 rpm. Aaj legs ka din hai, isliye cycle walk se behtar hai. Pair garam ho jayen.');

  var R = {};
  R['warm-A'] = { t: 'Warm-up · Din A', done: 'Warm-up poora. Ab pehle exercise ke ramp-up sets karein (weight ke neeche likhe hain), phir working sets.', list: [
    PULSE,
    mv('Arm_Circles', 'Arm circles', 40, 'Haath side mein seedhe. Chhote gol se bade gol: 20 sec aage, 20 sec peeche.'),
    mv('Dynamic_Chest_Stretch', 'Seena kholna', 40, 'Haath seene ke saamne cross karo, phir seena phailate hue dono haath side mein peeche kholo aur wapas cross karo. Flow mein, jhatka nahi.'),
    mv('Cat_Stretch', 'Cat-cow (peeth ka gol)', 40, 'Haath-ghutne par. Saans lekar peeth neeche, chhodte hue peeth upar gol karo. Dheere dheere.'),
    old('Pushups', 'Halke push-ups', 45, '8–10 halke push-ups. Mushkil ho to ghutne zameen par ya haath bench par. Seena, kandhe aur triceps garam honge. Thakne tak nahi.'),
    mv('Elbow_Circles', 'Elbow circles', 30, 'Ungliyan kandhon par, kohni side mein. Kohni se gol banao: 15 sec aage, 15 sec peeche.')
  ] };
  R['warm-B'] = { t: 'Warm-up · Din B', done: 'Warm-up poora. Ab pehle exercise ke ramp-up sets karein (weight ke neeche likhe hain), phir working sets.', list: [
    PULSE,
    mv('Arm_Circles', 'Arm circles', 30, 'Haath side mein seedhe. Chhote gol se bade gol: 15 sec aage, 15 sec peeche.'),
    mv('Cat_Stretch', 'Cat-cow (peeth ka gol)', 40, 'Haath-ghutne par. Saans lekar peeth neeche, chhodte hue peeth upar gol karo. Dheere dheere.'),
    mv('Dynamic_Back_Stretch', 'Peeth aur kandhe kholna', 40, 'Haath seedhe, saamne se sir ke upar tak swing karo, 8–10 baar. Har baar range thodi badhao.'),
    mv('Torso_Rotation', 'Kamar se ghumna', 40, 'Seedhe khade, haath seene ke aage. Dheere ek taraf ghumo, phir doosri taraf. Ghumav peeth ke beech se aaye, kamar ke neeche se nahi. Ball na ho to bina ball.'),
    mv('Scapular_Pull-Up', 'Kandhe neeche kheenchna', 40, 'Bar par latko, haath seedhe. Haath mode bina, sirf kandhe neeche kheench kar khud ko 2–3 inch upar uthao. 8–10 baar. Lats jaag jaate hain.'),
    mv('Superman', 'Superman', 40, 'Pet ke bal let kar haath-pair ek saath halke uthao, 2 sec roko, neeche rakho. 8–10 baar. Peeth ke peeche ke muscle jaagte hain.')
  ] };
  R['warm-C'] = { t: 'Warm-up · Din C', done: 'Warm-up poora. Ab pehle exercise ke ramp-up sets karein (weight ke neeche likhe hain), phir working sets.', list: [
    PULSE_BIKE,
    mv('Ankle_Circles', 'Ankle circles', 30, 'Ek pair halka uthao, pair ke panje se gol banao. 15 sec har pair.'),
    mv('Standing_Hip_Circles', 'Hip circles', 40, 'Ek pair par khade, support pakdo. Doosra ghutna kulhe tak uthao aur bada gol ghumao. 20 sec har taraf.'),
    mv('Front_Leg_Raises', 'Leg swings', 40, 'Support pakad kar ek pair aage-peeche swing karo, seedha rakh kar. 10 baar har pair, range dheere badhao.'),
    mv('Bodyweight_Squat', 'Bodyweight squat', 45, 'Pair kandhon jitne, seena upar, kursi par baithne jaisa neeche. Dheere aur control se. 10–12 baar.'),
    mv('Worlds_Greatest_Stretch', 'World’s greatest stretch', 60, 'Lunge mein jao, ek haath zameen par, doosra haath upar ghumao. 3 baar har taraf. Hip, hamstring aur peeth khulte hain.'),
    mv('Arm_Circles', 'Arm circles (kandhe)', 30, 'Haath side mein seedhe, chhote se bade gol: 15 sec aage, 15 sec peeche. Kandhe ka din bhi hai.')
  ] };

  R['cool-A'] = { t: 'Muscle release · Din A', done: 'Ho gaya. Pani piyein aur protein poora karein. Seena ya kandhe mein dard (jalan nahi) rahe to agla session halka rakhein.', list: [
    roll('Rhomboids-SMR', 'upar ki peeth', 45, 'Foam roller upar ki peeth ke neeche, haath seene par cross, kulhe upar uthao aur dheere aage-peeche roll karo. Gardan par nahi.'),
    mv('Elbows_Back', 'Seena kholna', 30, 'Seedhe khade, haath kamar par. Kohniyan peeche kheencho, seena aage kholo, kandhe peeche. Khichaav ho, dard nahi. Lambi saans.'),
    mv('One_Arm_Against_Wall', 'Deewar se seene aur kandhe ka stretch', 40, 'Ek haath deewar par sir ke upar seedha rakho. Dheere seena aur kamar doosri taraf ghumao jab tak seene/kandhe mein khichaav aaye. 20 sec har taraf.'),
    mv('Triceps_Stretch', 'Triceps stretch', 40, 'Ek haath sir ke peeche, doosre haath se kohni halki kheencho. 20 sec har taraf.'),
    mv('Shoulder_Stretch', 'Kandhe ka stretch', 40, 'Ek haath seene ke aar-paar, doosre haath se halka dabao. 20 sec har taraf.'),
    mv('Kneeling_Forearm_Stretch', 'Forearm stretch', 30, 'Ghutne par, hathelian zameen par, ungliyan ghutno ki taraf. Dheere peeche jhuko. Zor se nahi.'),
    mv('Side_Neck_Stretch', 'Gardan ka stretch', 30, 'Sir ko ek taraf halka jhukao. 15 sec har taraf. Haath se zor mat lagao.'),
    mv('Childs_Pose', 'Child’s pose', 60, 'Ghutne par baith kar haath aage failao aur kulhe edi par. Lambi saans lo, saans chhodte hue peeth aur kandhe dheele karo.')
  ] };
  R['cool-B'] = { t: 'Muscle release · Din B', done: 'Ho gaya. Pani piyein aur protein poora karein. Kamar mein dard rahe to agli baar deadlift/rows halke rakhein.', list: [
    roll('Latissimus_Dorsi-SMR', 'lats (kaksh ke peeche)', 60, 'Foam roller kaksh ke peeche, ek taraf let kar. Haath sir ke upar, dheere aage-peeche roll karo. 30 sec har taraf.'),
    roll('Rhomboids-SMR', 'upar ki peeth', 45, 'Foam roller upar ki peeth ke neeche, haath seene par cross, kulhe upar uthao aur dheere roll karo. Gardan par nahi.'),
    mv('Standing_Biceps_Stretch', 'Biceps stretch', 40, 'Haath peeche ki taraf clasp karo, haath seedhe karke dheere upar uthao. Biceps mein khichaav aaye.'),
    mv('Kneeling_Forearm_Stretch', 'Forearm stretch', 30, 'Ghutne par, hathelian zameen par, ungliyan ghutno ki taraf. Dheere peeche jhuko. Grip ka din tha, isliye zaroori.'),
    mv('Cat_Stretch', 'Cat-cow', 30, 'Haath-ghutne par. Peeth neeche aur upar gol karo. Dheere dheere.'),
    mv('Middle_Back_Stretch', 'Beech ki peeth ka twist', 40, 'Haath kamar par, upar ka dhad dheere ek taraf ghumao aur 15–20 sec roko, phir doosri taraf. Pair zameen par seedhe, saans ke saath.'),
    mv('Side_Neck_Stretch', 'Gardan ka stretch', 30, 'Sir ko ek taraf halka jhukao. 15 sec har taraf. Haath se zor mat lagao.'),
    mv('Childs_Pose', 'Child’s pose', 60, 'Ghutne par baith kar haath aage failao aur kulhe edi par. Lats aur peeth mein lamba khichaav aayega. Lambi saans.')
  ] };
  R['cool-C'] = { t: 'Muscle release · Din C', done: 'Ho gaya. Pani piyein aur protein poora karein. Agle din pair bhaari lage to 10 min walk karein, wo bhi recovery hai.', list: [
    roll('Quadriceps-SMR', 'jaangh ka aage ka hissa', 60, 'Pet ke bal, foam roller jaangh ke neeche. Kulhe se ghutne ke upar tak dheere roll karo. 30 sec har pair, ghutne par nahi.'),
    roll('Hamstring-SMR', 'jaangh ka peeche ka hissa', 60, 'Baith kar foam roller jaangh ke peeche rakho, haath peeche tika kar kulhe uthao aur dheere roll karo. 30 sec har pair.'),
    roll('Calves-SMR', 'pindliyan', 60, 'Baith kar foam roller pindli ke neeche, kulhe uthao aur dheere roll karo. 30 sec har pair.'),
    roll('Piriformis-SMR', 'glutes', 60, 'Foam roller par baithein, ek pair ka ankle doosre ghutne par. Us taraf ke glute par jhuk kar roll karo. 30 sec har taraf.'),
    roll('Iliotibial_Tract-SMR', 'jaangh ka bahari hissa', 45, 'Karwat par let kar foam roller jaangh ke side mein. Dheere roll karo, dard tez ho to halka dabav. Ghutne par nahi.'),
    mv('On_Your_Side_Quad_Stretch', 'Quad stretch', 60, 'Karwat par let kar upar wale pair ka panja pakdo aur edi glute ki taraf kheencho. Ghutne paas rakho, kamar na modo. 30 sec har pair.'),
    mv('Kneeling_Hip_Flexor', 'Hip flexor stretch', 60, 'Ghutne ke bal, ek pair aage, kulhe aage dhakelo. 30 sec har pair.'),
    mv('Seated_Floor_Hamstring_Stretch', 'Hamstring stretch', 60, 'Zameen par baitho, ek pair seedha, doosra mod kar. Seedhe pair ke panje ki taraf aage jhuko, peeth seedhi, jitna aaram se ho. 30 sec har pair.'),
    mv('One_Knee_To_Chest', 'Glute stretch', 50, 'Peeth ke bal, ek ghutna seene ki taraf kheencho. 25 sec har pair.'),
    mv('Calf_Stretch_Hands_Against_Wall', 'Pindli ka stretch', 40, 'Haath deewar par, ek pair peeche seedha aur edi zameen par, aage wala ghutna mod kar aage jhuko. 20 sec har pair.'),
    mv('Shoulder_Stretch', 'Kandhe ka stretch', 30, 'Ek haath seene ke aar-paar, doosre haath se halka dabao. 15 sec har taraf.')
  ] };

  /* general routines: any day, rest day or walk day (same library photos as the day routines, so every move shows two frames) */
  R.warm = { t: 'Warm-up', list: [
    mv('Walking_Treadmill', 'Tez chalna ya march', 90, 'Treadmill, cycle ya jagah par tez chalo/march karo. Body garam honi chahiye.'),
    mv('Arm_Circles', 'Arm circles', 30, 'Haath side mein, chhote se bade gol ghumao. 15 sec aage, 15 sec peeche.'),
    mv('Cat_Stretch', 'Cat-cow', 30, 'Haath-ghutne par. Saans lekar peeth neeche, chhodte hue upar gol karo.'),
    mv('Standing_Hip_Circles', 'Hip circles', 30, 'Ek pair par khade, doosra ghutna uthakar kulhe se gol ghumao. 15 sec har taraf.'),
    mv('Bodyweight_Squat', 'Bodyweight squat', 40, 'Pair kandhon jitne, seena upar, kursi par baithne jaisa neeche. Dheere aur control se.'),
    mv('Inchworm', 'Inchworm', 40, 'Khade hokar aage jhuko, haath chalate hue plank tak jao, phir wapas pair tak aao.')
  ] };
  R.cool = { t: 'Cool-down', list: [
    mv('Elbows_Back', 'Seena kholna', 30, 'Seedhe khade, haath kamar par. Kohniyan peeche kheencho, seena aage kholo, kandhe peeche. Khichaav ho, dard nahi.'),
    mv('Shoulder_Stretch', 'Kandhe ka stretch', 30, 'Ek haath seene ke aar-paar, doosre haath se halka dabao. 15 sec har taraf.'),
    mv('Kneeling_Hip_Flexor', 'Hip flexor stretch', 60, 'Ghutne ke bal, ek pair aage, kulhe aage dhakelo. 30 sec har pair.'),
    mv('Seated_Floor_Hamstring_Stretch', 'Hamstring stretch', 60, 'Zameen par baitho, ek pair seedha, doosra mod kar. Seedhe pair ke panje ki taraf aage jhuko, peeth seedhi. 30 sec har pair.'),
    mv('On_Your_Side_Quad_Stretch', 'Quad stretch', 60, 'Karwat par let kar upar wale pair ka panja pakdo aur edi glute ki taraf kheencho. Ghutne paas rakho. 30 sec har pair.'),
    mv('One_Knee_To_Chest', 'Glute stretch', 60, 'Peeth ke bal let kar ek ghutna dono haathon se seene ki taraf kheencho, doosra pair seedha. 30 sec har pair.'),
    mv('Side_Neck_Stretch', 'Gardan ka stretch', 30, 'Sir ko ek taraf halka jhukao. 15 sec har taraf. Haath se zor mat lagao.')
  ] };

  /* the old general routines (kept): any day, rest day or walk day */
  var LEGACY = { warm: 'Warm-up (general)', cool: 'Cool-down (general)' };

  function foamOn() { return GP.load('gp-foam') !== '0'; }
  function get(kind) {
    var r = R[kind]; if (!r) return null;
    var on = foamOn();
    return { t: r.t, done: r.done, list: on ? r.list : r.list.filter(function (m) { return !m.opt; }), lib: true };
  }
  function secs(kind) { var r = get(kind); return r ? r.list.reduce(function (s, m) { return s + m.secs; }, 0) : 0; }
  function mins(kind) { return Math.max(1, Math.round(secs(kind) / 60)); }
  function todayKey() { var t = GP.plan && GP.plan.typeFor ? GP.plan.typeFor(new Date()) : null; return t === 'A' || t === 'B' || t === 'C' ? t : ''; }
  /* data-wu="warm" or "cool" inside a day page means that day; "warm-today" / "cool-today" the day on the plan */
  function resolve(kind, el) {
    var m = /^(warm|cool)(?:-(today))?$/.exec(kind); if (!m) return kind;
    var key = '';
    if (m[2]) key = todayKey();
    else { var s = el && el.closest ? el.closest('[data-key]') : null; key = s ? (s.getAttribute('data-key') || '') : ''; }
    return key && R[m[1] + '-' + key] ? m[1] + '-' + key : m[1];
  }

  /* ---------- ramp-up sets ---------- */
  function fmt(n) { return (Math.round(n * 10) / 10).toString(); }
  function plate(x) { return x < 30 ? Math.max(1, Math.round(x)) : Math.round(x / 2.5) * 2.5; }
  /* w = working weight; the first lift of the day gets a full ramp, the others one short set */
  function ramp(w, exId) {
    if (!(w >= 4)) return '';
    var m = /^ex-[ABC](\d+)$/.exec(exId || ''), first = m && +m[1] === 1;
    var steps = first ? [[0.4, 10], [0.6, 5], [0.8, 3]] : (w >= 10 ? [[0.6, 6]] : []);
    var out = [], last = 0;
    steps.forEach(function (s) { var x = plate(w * s[0]); if (x > last && x < w) { out.push(fmt(x) + ' kg × ' + s[1]); last = x; } });
    if (!out.length) return '';
    return 'Warm-up sets: ' + out.join(' → ') + ' → phir working weight ' + fmt(w) + ' kg.' + (first ? ' Sets ke beech 30–60 sec rest, thakna nahi.' : '');
  }

  /* ---------- the panel on Home: pick a day, see the moves ---------- */
  function listHtml(kind) {
    var r = get(kind); if (!r) return '';
    return '<ol class="wulist">' + r.list.map(function (m) {
      return '<li><img src="' + src(m, 0) + '" alt="" loading="lazy" width="64" height="48"><span><strong>' + esc(m.name) + '</strong><small>' + m.secs + ' sec · ' + esc(m.cue) + '</small></span></li>';
    }).join('') + '</ol>';
  }
  function renderPanel() {
    var box = $('#pp-days'); if (!box) return;
    var tk = todayKey();
    var h = ['A', 'B', 'C'].map(function (k) {
      return '<details class="sec" ' + (k === tk ? 'open' : '') + '><summary>' + esc(DAYS[k]) + (k === tk ? ' · aaj' : '') + '</summary>' +
        '<div class="bkrow"><button type="button" class="btnp" data-wu="warm-' + k + '">Warm-up (~' + mins('warm-' + k) + ' min)</button><button type="button" class="btns" data-wu="cool-' + k + '">Muscle release (~' + mins('cool-' + k) + ' min)</button></div>' +
        '<h4 class="pph">Warm-up</h4>' + listHtml('warm-' + k) + '<h4 class="pph">Muscle release + cool-down</h4>' + listHtml('cool-' + k) + '</details>';
    }).join('');
    box.innerHTML = h;
    var f = $('#pp-foam'); if (f) f.checked = foamOn();
    $all('[data-wulist]').forEach(function (n) { n.innerHTML = listHtml(n.getAttribute('data-wulist')); });
    var tn = $('#pp-today');
    if (tn) {
      tn.innerHTML = tk ? '<p class="note">Aaj ka din: <strong>' + esc(DAYS[tk]) + '</strong></p><div class="bkrow"><button type="button" class="btnp" data-wu="warm-today">Aaj ka warm-up (~' + mins('warm-' + tk) + ' min)</button><button type="button" class="btns" data-wu="cool-today">Aaj ka muscle release (~' + mins('cool-' + tk) + ' min)</button></div>' :
        '<p class="note">Aaj gym ka din nahi hai (walk ya rest). Niche se kisi din ka routine chun sakte hain, ya general ek.</p>';
    }
  }
  document.addEventListener('change', function (e) {
    if (e.target && e.target.id === 'pp-foam') { GP.store('gp-foam', e.target.checked ? '1' : '0'); renderPanel(); }
  });

  GP.prep = { src: src, get: get, resolve: resolve, ramp: ramp, secs: secs, mins: mins, todayKey: todayKey, routines: R, render: renderPanel, legacy: LEGACY };
  GP.hooks = GP.hooks || [];
  GP.hooks.push(function (id) { if (id === 'overview') renderPanel(); });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', renderPanel); else renderPanel();
  if (window.GPSync && GPSync.on) GPSync.on(function (kind) { if (kind === 'ok' || kind === 'me') renderPanel(); });
})();
