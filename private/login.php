<?php if (!defined('GP_APP')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="hi-Latn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Gym Plan · Login</title>
<meta name="robots" content="noindex">
<meta name="theme-color" content="#0a0a0a">
<meta name="color-scheme" content="light dark">
<script nonce="<?= $nonce ?>">try{var t=localStorage.getItem("gp-theme");if(t==="dark"||t==="light")document.documentElement.setAttribute("data-theme",t);var g=localStorage.getItem("gp-lang");if(g==="en"||g==="hi")document.documentElement.setAttribute("data-lang",g);var mo=localStorage.getItem("gp-motion");if(mo==="low"||(mo===null&&window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches))document.documentElement.setAttribute("data-motion","low")}catch(e){}</script>
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" type="image/svg+xml" href="icons/logo.svg">
<link rel="icon" type="image/png" sizes="64x64" href="icons/favicon-64.png">
<link rel="apple-touch-icon" href="icons/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Playfair+Display:wght@600;700&amp;family=Noto+Sans+Devanagari:wght@400;500;600;700&amp;family=Noto+Serif+Devanagari:wght@600;700&amp;display=swap">
<link rel="stylesheet" href="css/style.css?v=31">
</head>
<body class="loginpage">
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
  <linearGradient id="gLogo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#080808"/><stop offset=".42" stop-color="#264d00"/><stop offset=".72" stop-color="#3f8a00"/><stop offset="1" stop-color="#a6f23a"/></linearGradient>
  <filter id="goo" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur in="SourceGraphic" stdDeviation="7" result="b"/><feColorMatrix in="b" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 22 -9" result="g"/><feComposite in="SourceGraphic" in2="g" operator="atop"/></filter>
  <symbol id="logo" viewBox="0 0 64 64"><rect width="64" height="64" rx="14.4" fill="url(#gLogo)"/><g transform="rotate(35 32 32)" fill="#fff"><rect x="12.2" y="29.6" width="39.6" height="4.8" rx="1.9"/><rect x="15.2" y="19.2" width="6.1" height="25.6" rx="2.6"/><rect x="42.7" y="19.2" width="6.1" height="25.6" rx="2.6"/><rect x="9.4" y="22.7" width="4.5" height="18.6" rx="2"/><rect x="50.1" y="22.7" width="4.5" height="18.6" rx="2"/><rect x="6.5" y="27.5" width="2.9" height="9" rx="1.3"/><rect x="54.6" y="27.5" width="2.9" height="9" rx="1.3"/></g></symbol>
</defs></svg>
<main class="wrap loginwrap">
  <div class="logintop">
    <div class="mini-seg" role="group" aria-label="Bhasha">
      <button type="button" data-lang="hl" aria-pressed="true">Hinglish</button>
      <button type="button" data-lang="en" aria-pressed="false">English</button>
      <button type="button" data-lang="hi" aria-pressed="false">हिन्दी</button>
    </div>
    <div class="mini-seg" role="group" aria-label="Theme">
      <button type="button" data-theme-set="auto" aria-pressed="true">Auto</button>
      <button type="button" data-theme-set="light" aria-pressed="false">Light</button>
      <button type="button" data-theme-set="dark" aria-pressed="false">Dark</button>
    </div>
  </div>

  <header class="loginhead">
    <svg class="logo" aria-hidden="true"><use href="#logo"/></svg>
    <h1>Gym Plan</h1>
    <p class="muted2">Apna plan aur tracking dekhne ke liye login karein.</p>
  </header>

  <div class="panel loginpanel">
    <div class="seg" role="group" aria-label="Login" id="l-modes">
      <button type="button" data-m="pin" class="on">PIN</button>
      <button type="button" data-m="pw">Password</button>
<?php if ($loginCfg['register']) : ?>
      <button type="button" data-m="reg">Naya account</button>
<?php endif; ?>
    </div>

    <div class="pinwrap" id="l-pin-box">
      <div class="pindots" id="l-dots" aria-hidden="true"></div>
      <input type="password" id="l-pin" inputmode="numeric" pattern="[0-9]*" maxlength="8" autocomplete="off" aria-label="PIN daalein" class="srsonly">
      <div class="keypad" id="l-keys">
        <button type="button" data-k="1">1</button><button type="button" data-k="2">2</button><button type="button" data-k="3">3</button>
        <button type="button" data-k="4">4</button><button type="button" data-k="5">5</button><button type="button" data-k="6">6</button>
        <button type="button" data-k="7">7</button><button type="button" data-k="8">8</button><button type="button" data-k="9">9</button>
        <button type="button" data-k="del" class="fn" aria-label="Mitayein">⌫</button><button type="button" data-k="0">0</button><button type="button" data-k="go" class="go" aria-label="PIN se login">→</button>
      </div>
    </div>

    <form id="l-form" class="lgform aform" autocomplete="on" novalidate hidden>
      <label class="pillf"><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg></span><input type="email" id="l-email" placeholder="Email" aria-label="Email" autocomplete="username" inputmode="email" autocapitalize="off"></label>
      <label class="pillf" id="l-pw-row"><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3"/></svg></span><input type="password" id="l-pass" placeholder="Password" aria-label="Password" autocomplete="current-password"><button type="button" id="l-eye" class="eyeb" aria-label="Dikhayein"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button><button type="button" class="pillbtn js-forgot">Bhool gaye?</button></label>
<?php if ($loginCfg['register'] && $loginCfg['code']) : ?>
      <label class="pillf" id="l-code-row" hidden><span class="pi">#</span><input type="text" id="l-code" placeholder="Invite code" aria-label="Invite code" autocomplete="off"></label>
<?php endif; ?>
      <button type="submit" class="blobbtn" id="l-submit"><span class="bgl" aria-hidden="true"><i class="p"></i><i class="c"></i></span><span class="bt">Login</span><span class="ba" aria-hidden="true">›</span></button>
    </form>
    <p id="l-msg" role="status"></p>
    <p id="l-pwlink" hidden style="text-align:center"><button type="button" class="linkb" id="l-gopw">Password se login karein</button></p>
    <p class="foot" id="l-hint">PIN tabhi chalega jab aapne login ke baad menu mein PIN set kiya ho. Pehli baar password se login karein.</p>
    <p id="l-forgot-wrap" style="text-align:center"><button type="button" class="linkb js-forgot" id="l-forgot">PIN ya password bhool gaye?</button></p>
    <form id="l-reset" class="lgform aform" hidden novalidate autocomplete="off">
      <h3>Naya PIN ya password</h3>
      <p class="muted2">Email aur naya PIN ya naya password likhein. Koi verification nahi hota, turant badal jata hai.</p>
      <div class="seg" role="group" aria-label="Kya badalna hai" id="l-rmodes"><button type="button" data-r="pin" class="on">Naya PIN</button><button type="button" data-r="pw">Naya password</button></div>
      <label class="pillf"><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg></span><input type="email" id="r-email" placeholder="Email" aria-label="Email" autocomplete="username" inputmode="email" autocapitalize="off"></label>
      <label class="pillf" id="r-pin-row"><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span><input type="password" id="r-pin" placeholder="Naya PIN (6 se 8 ank)" aria-label="Naya PIN" inputmode="numeric" pattern="[0-9]*" maxlength="8" autocomplete="new-password"></label>
      <label class="pillf" id="r-pin2-row"><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span><input type="password" id="r-pin2" placeholder="Naya PIN dobara" aria-label="Naya PIN dobara" inputmode="numeric" pattern="[0-9]*" maxlength="8" autocomplete="new-password"></label>
      <label class="pillf" id="r-pw-row" hidden><span class="pi"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3"/></svg></span><input type="password" id="r-pw" placeholder="Naya password (kam se kam 8 akshar)" aria-label="Naya password" autocomplete="new-password"></label>
      <button type="submit" class="blobbtn" id="r-go"><span class="bgl" aria-hidden="true"><i class="p"></i><i class="c"></i></span><span class="bt">Reset karein</span><span class="ba" aria-hidden="true">›</span></button>
      <button type="button" class="linkb" id="r-back">← Login par wapas</button>
    </form>
  </div>
</main>
<script type="application/json" id="login-cfg"><?= json_encode($loginCfg) ?></script>
<script src="js/i18n.js?v=31"></script>
<script src="js/login.js?v=31"></script>
</body>
</html>
