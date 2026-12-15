/* Body map for the Body tab: front and back figures; every muscle is a tappable shape.
   Drawn by hand for this app (no outside artwork). Shapes are drawn for the left half only and mirrored for the right half.
   In the Body tab every muscle has its own soft colour so the parts can be told apart at a glance (colours are in css/style.css);
   in the small diagrams of an exercise only the working muscles are coloured. */
(function () {
  'use strict';
  var GP = window.GP; if (!GP) return;
  var NAMES = {
    neck: 'Gardan', traps: 'Traps', shoulders: 'Kandhe', chest: 'Seena', biceps: 'Biceps', triceps: 'Triceps', forearms: 'Forearm',
    abdominals: 'Pet', lats: 'Lats', 'middle back': 'Beech ki peeth', 'lower back': 'Kamar', glutes: 'Glutes',
    quadriceps: 'Aage ki jaanghein', hamstrings: 'Peeche ki jaanghein', adductors: 'Andar ki jaangh', abductors: 'Bahar ka hip', calves: 'Pindliyan'
  };
  /* silhouette of the left half (head is drawn apart) */
  var OUTLINE = 'M100 47 L89 49 L89 63 L90 69 C80 73 68 75 58 80 C47 85 42 94 42 106 C40 124 36 142 34 158 C31 176 27 192 25 207 C22 219 17 227 16 238 C15 247 18 254 23 255 C27 256 29 252 29 247 C30 252 34 255 37 251 C40 246 38 236 38 228 C44 214 49 199 52 184 C56 172 59 161 60 149 L63 126 C64 145 68 160 70 174 C72 188 71 201 69 213 C64 233 62 253 64 275 C66 293 69 309 71 325 C68 339 66 357 70 375 C73 391 77 402 79 412 C77 420 71 426 73 432 C79 437 91 436 94 432 L94 413 C96 395 98 375 97 355 C97 339 94 325 95 313 C97 297 99 277 100 255';   // left open: the fill closes itself, so no line is drawn down the middle
  var SHOULDER = 'M64 82 C52 82 44 92 44 106 C44 115 46 121 51 123 C57 114 61 104 69 97 C76 91 77 84 64 82 Z';
  var FOREARM = 'M42 166 C49 161 58 165 56 177 C52 195 44 211 36 225 C30 227 26 223 27 216 C30 199 35 182 42 166 Z';
  var FRONT = [
    ['neck', 'M91 58 L99 59 L99 77 L93 76 C89 73 87 69 87 64 Z'],
    ['traps', 'M88 71 C80 74 70 76 61 80 C66 84 74 86 82 86 C88 83 92 80 94 77 Z'],
    ['shoulders', SHOULDER],
    ['chest', 'M72 88 C80 83 91 84 99 87 L99 123 C91 131 78 130 69 121 C66 110 67 97 72 88 Z'],
    ['biceps', 'M52 126 C59 119 67 123 65 135 C63 148 58 158 51 162 C45 160 43 150 45 140 C46 133 48 129 52 126 Z'],
    ['forearms', FOREARM],
    ['abdominals', 'M86 131 L99 130 L99 207 C92 209 87 203 85 195 Z'],
    ['abdominals', 'M71 128 C74 133 79 137 83 140 L83 192 C78 188 74 181 73 174 C72 158 69 142 71 128 Z'],
    ['abductors', 'M69 197 C75 202 79 208 79 215 C74 229 69 239 65 245 C64 229 65 212 69 197 Z'],
    ['quadriceps', 'M80 216 C88 219 93 231 93 245 C94 269 93 294 89 309 C84 316 77 313 73 305 C66 285 64 259 68 244 C72 232 76 222 80 216 Z'],
    ['adductors', 'M85 212 C92 214 99 222 100 231 L98 256 C97 265 96 271 95 274 C94 253 92 234 85 212 Z'],
    ['calves', 'M73 326 C79 319 90 321 92 330 C94 348 92 367 89 385 C85 390 81 388 79 381 C73 365 69 344 73 326 Z']
  ];
  var BACK = [
    ['neck', 'M91 56 L99 56 L99 67 L91 68 Z'],
    ['traps', 'M99 67 L89 72 C81 77 72 80 66 81 C77 85 87 93 92 104 L99 126 Z'],
    ['shoulders', SHOULDER],
    ['triceps', 'M52 126 C60 119 67 124 64 136 C62 149 56 159 51 162 C45 158 43 148 45 138 C46 132 49 128 52 126 Z'],
    ['forearms', FOREARM],
    ['middle back', 'M99 126 L92 108 C87 100 81 95 75 94 C73 104 76 114 82 124 C87 132 93 144 99 158 Z'],
    ['lats', 'M67 113 C75 119 88 139 99 163 L99 175 C92 179 85 182 79 184 C76 187 74 189 72 191 C72 177 69 162 66 146 C65 133 65 121 67 113 Z'],
    ['lower back', 'M99 178 C92 181 85 184 79 186 L78 195 C84 200 92 201 99 200 Z'],
    ['abductors', 'M73 193 C68 200 66 210 66 221 C70 214 76 205 84 199 Z'],
    ['glutes', 'M99 203 C90 200 80 203 74 210 C66 220 64 237 70 246 C80 252 93 248 99 238 Z'],
    ['hamstrings', 'M70 252 C80 256 92 252 98 246 C97 269 93 292 90 307 C84 312 76 310 72 302 C67 286 66 268 70 252 Z'],
    ['calves', 'M72 320 C78 313 90 315 92 326 C94 341 92 356 88 368 C84 374 80 373 77 367 C70 353 68 336 72 320 Z']
  ];
  /* thin lines that only make the picture look like a body (not tappable) */
  var FRONT_LINES = 'M99 88 L99 124 M99 130 L99 207 M86 150 L99 150 M85 168 L99 168 M85 186 L99 186 M90 132 C94 138 96 144 99 146 M70 100 C75 104 82 106 88 104 M64 112 C62 120 62 126 64 133 M83 232 C80 250 78 268 80 292 M74 236 C72 254 72 272 76 296';
  var BACK_LINES = 'M99 62 L99 200 M82 104 C86 114 92 124 97 134 M72 126 C78 140 86 152 94 162 M70 150 C73 162 75 172 78 180 M66 112 C64 121 64 130 66 138 M99 246 L99 304 M96 262 C92 254 84 252 76 254 M85 330 C84 346 84 358 86 368';

  var view = 'front';
  function figure(parts, label, o, key, lines) {
    var half = '<path class="bskin" d="' + OUTLINE + '"/>' + parts.map(function (p) {
      var m = p[0], cls = 'bmus';
      if (o.selected && o.selected.indexOf(m) >= 0) cls += ' on';
      if (o.main && o.main.indexOf(m) >= 0) cls += ' main';
      else if (o.help && o.help.indexOf(m) >= 0) cls += ' help';
      return '<path class="' + cls + '" data-m="' + m + '"' + (o.tap ? ' data-bm="' + m + '" role="button" tabindex="0" aria-label="' + (NAMES[m] || m) + '"' : '') + ' d="' + p[1] + '"/>';
    }).join('') + '<path class="bline" d="' + lines + '"/>';
    return '<figure class="' + key + '"><svg viewBox="6 0 188 440" role="img" aria-label="' + label + '"><ellipse class="bskin" cx="100" cy="31" rx="17" ry="24"/>' +
      '<g>' + half + '</g><g transform="translate(200 0) scale(-1 1)">' + half + '</g></svg><figcaption>' + label + '</figcaption></figure>';
  }

  GP.bodymap = {
    names: NAMES,
    view: function () { return view; },
    /* a muscle that is only on the other side: turn the figure round (phone shows one side at a time) */
    reveal: function (m) {
      var on = function (parts) { return parts.some(function (p) { return p[0] === m; }); };
      if (view === 'front' && !on(FRONT) && on(BACK)) view = 'back';
      else if (view === 'back' && !on(BACK) && on(FRONT)) view = 'front';
    },
    /* o: {selected: [muscles], tap: true} for the Body tab, or {main: [..], help: [..], small: true} for an exercise */
    html: function (o) {
      o = o || {};
      var tog = o.tap ? '<div class="bmtog" role="group" aria-label="Body ki taraf">' + [['front', 'Saamne'], ['back', 'Peeche']].map(function (x) {
        return '<button type="button" data-bm-view="' + x[0] + '" aria-pressed="' + (view === x[0]) + '">' + x[1] + '</button>';
      }).join('') + '</div>' : '';
      return tog + '<div class="bodymap' + (o.small ? ' small' : '') + (o.tap ? ' pick' : '') + (o.selected && o.selected.length ? ' has-sel' : '') + '" data-view="' + view + '">' + figure(FRONT, 'Saamne', o, 'front', FRONT_LINES) + figure(BACK, 'Peeche', o, 'back', BACK_LINES) + '</div>';
    }
  };

  /* Saamne / Peeche buttons (shown on a phone, where one figure at a time is bigger and easier to tap) */
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-bm-view]') : null; if (!b) return;
    view = b.getAttribute('data-bm-view') === 'back' ? 'back' : 'front';
    Array.prototype.forEach.call(document.querySelectorAll('.bodymap.pick'), function (el) { el.setAttribute('data-view', view); });
    Array.prototype.forEach.call(document.querySelectorAll('[data-bm-view]'), function (x) { x.setAttribute('aria-pressed', x.getAttribute('data-bm-view') === view ? 'true' : 'false'); });
  });
  /* keyboard: Enter or Space on a focused muscle taps it */
  document.addEventListener('keydown', function (e) {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.getAttribute && e.target.hasAttribute('data-bm')) {
      e.preventDefault(); e.target.dispatchEvent(new MouseEvent('click', { bubbles: true }));
    }
  });
})();
