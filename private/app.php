<?php if (!defined('GP_APP')) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="hi-Latn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Gym Plan 6 Din</title>
<meta name="description" content="6 din ka gym plan: fat loss aur lean muscle ke liye exercises, photos, grip guide, muscle diagram, workout mode, rest timer, veg diet plan, login aur sync.">
<meta name="theme-color" content="#0a0a0a">
<meta name="color-scheme" content="light dark">
<script nonce="<?= $nonce ?>">try{var t=localStorage.getItem("gp-theme");if(t==="dark"||t==="light")document.documentElement.setAttribute("data-theme",t);var g=localStorage.getItem("gp-lang");if(g==="en"||g==="hi")document.documentElement.setAttribute("data-lang",g);var mo=localStorage.getItem("gp-motion");if(mo==="low"||(mo===null&&window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches))document.documentElement.setAttribute("data-motion","low");if(localStorage.getItem("gp-compact")==="1")document.documentElement.setAttribute("data-compact","1");if(localStorage.getItem("gp-rail")==="1")document.documentElement.setAttribute("data-rail","1")}catch(e){}</script>
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Gym Plan">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" type="image/svg+xml" href="icons/logo.svg">
<link rel="icon" type="image/png" sizes="64x64" href="icons/favicon-64.png">
<link rel="apple-touch-icon" href="icons/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@600;700&display=swap">
<link rel="stylesheet" href="css/style.css?v=32">
</head>
<body>
<main class="wrap">

<div class="appbar" id="appbar">
  <button type="button" class="railtoggle" id="rail-toggle" aria-label="Side menu chhota ya bada karein" title="Side menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M9 4v16"/></svg></button>
  <button type="button" class="brand" data-go="overview" aria-label="Dashboard"><svg class="logo" aria-hidden="true"><use href="#logo"/></svg><span class="bt"><strong>Gym Plan</strong><small>Fat loss + lean muscle</small></span></button>
  <button type="button" class="menubtn" id="menu-open" aria-haspopup="dialog" aria-label="Menu kholein"><span class="av" id="ab-av">G</span><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg></button>
</div>

<header class="hero" aria-hidden="true">
  <p class="eyebrow" id="hero-eyebrow">29 saal · 183 cm · 100 kg · veg (no egg) · desk job</p>
  <h1>Fat loss + lean muscle gym plan</h1>
</header>

<nav class="tabs" id="tabs" aria-label="Sections">
  <button type="button" data-go="overview" class="on" title="Dashboard"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg></span><span class="tl">Dashboard</span></button>
  <button type="button" data-go="din-a" title="Din A · Chest"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/></svg></span><span class="tl">Din A · Chest</span></button>
  <button type="button" data-go="din-b" title="Din B · Back"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8c4-3 12-3 16 0M7 12c3-2 7-2 10 0M9 16c2-1 4-1 6 0"/></svg></span><span class="tl">Din B · Back</span></button>
  <button type="button" data-go="din-c" title="Din C · Legs"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3l-2 8 3 4-1 6M15 3l2 8-3 4 1 6"/></svg></span><span class="tl">Din C · Legs</span></button>
  <button type="button" data-go="muscle" title="Muscle focus"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg></span><span class="tl">Muscle focus</span></button>
  <button type="button" data-go="body" title="Body"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4.5" r="2.3"/><path d="M5 9h14M12 8v7M12 15l-3.5 6M12 15l3.5 6"/></svg></span><span class="tl">Body</span></button>
  <button type="button" data-go="best" title="Best exercises"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.3 1.1 6.1L12 16.9 6.6 19.8l1.1-6.1L3.2 9.4l6.1-.8z"/></svg></span><span class="tl">Best exercises</span></button>
  <button type="button" data-go="diet" title="Diet plan"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19c0-8 5-13 14-14 0 9-5 14-14 14z"/><path d="M5 19l7-7"/></svg></span><span class="tl">Diet plan</span></button>
  <button type="button" data-go="track" title="Track"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h16"/><path d="M8 15l4-5 3 3 5-6"/></svg></span><span class="tl">Track</span></button>
  <button type="button" data-go="advanced" title="Advanced"><span class="ti"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg></span><span class="tl">Advanced</span></button>
</nav>

<section class="panel-tab" id="overview" data-tab="overview">

  <div class="panel dwelcome" id="d-welcome">
    <p class="eyebrow">Dashboard</p>
    <h2 id="d-hello">Namaste</h2>
    <p class="muted2" id="d-sub"></p>
    <div class="dhero-row" id="d-hero"></div>
  </div>

  <section class="today" id="today" hidden></section>

  <div class="qa" id="d-qa" role="group" aria-label="Jaldi kaam">
    <button type="button" data-qa="workout"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/></svg></span><span>Workout</span></button>
    <button type="button" data-qa="record"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h11l3 3v13H5z"/><path d="M9 12h6M9 16h4"/></svg></span><span>Din ka record</span></button>
    <button type="button" data-qa="water"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg></span><span>Pani +1</span></button>
    <button type="button" data-qa="weight"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 5h12l3 15H3z"/><path d="M9 11a3 3 0 0 1 6 0"/></svg></span><span>Weight</span></button>
    <button type="button" data-qa="focus"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg></span><span>Muscle focus</span></button>
    <button type="button" data-qa="plan"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h12M4 12h8M4 17h12"/><path d="M18 14l3 3-3 3"/></svg></span><span>Plan badlo</span></button>
    <button type="button" data-qa="warm"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c1 3.2 4 4.6 4 8.6a4 4 0 0 1-8 0c0-1.6.6-2.8 1.6-3.8.2 1 .8 1.6 1.4 1.8C11 7 11.6 5 12 3z"/></svg></span><span>Warm-up</span></button>
    <button type="button" data-qa="cardio"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l2.5-6 4 12 2.5-6H21"/></svg></span><span>Cardio</span></button>
    <button type="button" data-qa="release"><span class="qi"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="9" width="18" height="6" rx="3"/><path d="M8 9v6M12 9v6M16 9v6"/></svg></span><span>Muscle release</span></button>
  </div>

  <div class="dstats" id="d-stats" aria-label="Aapka saar"></div>

  <section class="charts" id="d-charts" aria-label="Aapki progress"></section>

  <div class="panel" id="d-week-panel">
    <h2>Is hafte</h2>
    <div class="dweek" id="d-week"></div>
    <p class="muted2" id="d-weeksum"></p>
  </div>

  <div class="panel" id="d-profile-panel">
    <h2>Aapki details</h2>
    <dl class="dprof" id="d-profile"></dl>
    <div class="bkrow"><button type="button" class="btns" data-goto="track#cpanel">Profile badlein</button><button type="button" class="btns" data-open-menu>Menu aur account</button></div>
  </div>

  <div class="panel">
    <h2>Mon se Sat: roz kaunse 2 muscle</h2>
    <p>Har din 2 muscle group. Teen din ka cycle (A, B, C) hafte mein 2 baar chalta hai, to har muscle hafte mein 2 baar aata hai. Sunday rest. Phase chunein, phir kisi din par tap karke uski exercises par jao.</p>
    <div class="phasebtns" role="group" aria-label="Phase"><button type="button" data-phase="p3" class="">Hafta 7+ · 6 din</button><button type="button" data-phase="p2" class="">Hafta 3–6 · 5 din</button><button type="button" data-phase="p1" class="on">Hafta 1–2 · 3 din</button></div><div class="startrow"><label for="startdate">Aapne gym kab shuru kiya?</label><input type="date" id="startdate"><p class="weekinfo" id="weekinfo">Date daalein to phase apne aap chun liya jayega.</p></div><div class="weekset" data-phase-set="p3"><div class="weekgrid"><button type="button" class="wd work" data-go="din-a"><span class="wdn">Mon</span><strong>Chest + Triceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din A kholein</span></button><button type="button" class="wd work" data-go="din-b"><span class="wdn">Tue</span><strong>Back + Biceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din B kholein</span></button><button type="button" class="wd work" data-go="din-c"><span class="wdn">Wed</span><strong>Legs + Shoulders</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><img src="mus/8_main.svg" alt=""><img src="mus/7_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din C kholein</span></button><button type="button" class="wd work" data-go="din-a"><span class="wdn">Thu</span><strong>Chest + Triceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din A kholein</span></button><button type="button" class="wd work" data-go="din-b"><span class="wdn">Fri</span><strong>Back + Biceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din B kholein</span></button><button type="button" class="wd work" data-go="din-c"><span class="wdn">Sat</span><strong>Legs + Shoulders</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><img src="mus/8_main.svg" alt=""><img src="mus/7_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din C kholein</span></button><div class="wd off" data-wdn="Sun"><span class="wdn">Sun</span><strong>Rest</strong><span class="go">Poora rest, 8,000+ steps</span></div></div></div><div class="weekset" data-phase-set="p2"><div class="weekgrid"><button type="button" class="wd work" data-go="din-a"><span class="wdn">Mon</span><strong>Chest + Triceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din A kholein</span></button><button type="button" class="wd work" data-go="din-b"><span class="wdn">Tue</span><strong>Back + Biceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din B kholein</span></button><button type="button" class="wd work" data-go="din-c"><span class="wdn">Wed</span><strong>Legs + Shoulders</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><img src="mus/8_main.svg" alt=""><img src="mus/7_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din C kholein</span></button><div class="wd off" data-wdn="Thu"><span class="wdn">Thu</span><strong>Rest</strong><span class="go">Poora rest, 8,000+ steps</span></div><button type="button" class="wd work" data-go="din-a"><span class="wdn">Fri</span><strong>Chest + Triceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din A kholein</span></button><button type="button" class="wd work" data-go="din-b"><span class="wdn">Sat</span><strong>Back + Biceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din B kholein</span></button><div class="wd off" data-wdn="Sun"><span class="wdn">Sun</span><strong>Rest</strong><span class="go">Poora rest, 8,000+ steps</span></div></div></div><div class="weekset on" data-phase-set="p1"><div class="weekgrid"><button type="button" class="wd work" data-go="din-a"><span class="wdn">Mon</span><strong>Chest + Triceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din A kholein</span></button><div class="wd off" data-wdn="Tue"><span class="wdn">Tue</span><strong>Walk</strong><span class="go">Halki walk, 8,000+ steps</span></div><button type="button" class="wd work" data-go="din-b"><span class="wdn">Wed</span><strong>Back + Biceps</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din B kholein</span></button><div class="wd off" data-wdn="Thu"><span class="wdn">Thu</span><strong>Walk</strong><span class="go">Halki walk, 8,000+ steps</span></div><button type="button" class="wd work" data-go="din-c"><span class="wdn">Fri</span><strong>Legs + Shoulders</strong><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:50px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:50px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><img src="mus/8_main.svg" alt=""><img src="mus/7_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div><span class="go">Din C kholein</span></button><div class="wd off" data-wdn="Sat"><span class="wdn">Sat</span><strong>Walk</strong><span class="go">Halki walk, 8,000+ steps</span></div><div class="wd off" data-wdn="Sun"><span class="wdn">Sun</span><strong>Rest</strong><span class="go">Poora rest, 8,000+ steps</span></div></div></div>
    <p class="note">Naye ho aur calories kam hain, isliye seedha 6 din nahi. Pehle 2 hafte 3 din, phir 5 din, phir 6 din. Phase 2 mein agle hafte cycle C se shuru karein (Mon C, Tue A, Wed B, Fri C, Sat A) taaki legs bhi 2 baar aayein.</p>
  </div>

  <div class="panel" id="schedule">
    <h2>Hafte ka schedule</h2>
    <p>Seedha 6 din se shuru na karein. Naye hain aur calories kam hain, to body ko 6 hafte adjust hone dein.</p>
    <div class="tablewrap">
    <table class="fit sched">
      <thead><tr><th>Phase</th><th>Din</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr></thead>
      <tbody>
        <tr><td><strong>1</strong> · Hafta 1–2<br><span class="rest">har exercise 2 sets, halka weight</span></td><td data-l="Din">3</td><td data-l="Mon">A</td><td data-l="Tue" class="rest">walk</td><td data-l="Wed">B</td><td data-l="Thu" class="rest">walk</td><td data-l="Fri">C</td><td data-l="Sat" class="rest">walk</td><td data-l="Sun" class="rest">rest</td></tr>
        <tr><td><strong>2</strong> · Hafta 3–6<br><span class="rest">poore sets</span></td><td data-l="Din">5</td><td data-l="Mon">A</td><td data-l="Tue">B</td><td data-l="Wed">C</td><td data-l="Thu" class="rest">rest</td><td data-l="Fri">A</td><td data-l="Sat">B</td><td data-l="Sun" class="rest">rest</td></tr>
        <tr><td><strong>3</strong> · Hafta 7+<br><span class="rest">sab theek ho to</span></td><td data-l="Din">6</td><td data-l="Mon">A</td><td data-l="Tue">B</td><td data-l="Wed">C</td><td data-l="Thu">A</td><td data-l="Fri">B</td><td data-l="Sat">C</td><td data-l="Sun" class="rest">rest</td></tr>
      </tbody>
    </table>
    </div>
    <p class="note">Phase 2 mein A, B, C ka cycle chalta rahta hai. Agle hafte C se shuru karein taaki legs bhi 2 baar aayein. Jis din thakaan ya joint mein dard ho, wo din halka ya rest kar dein.</p>
  </div>

  <div class="panel">
    <h2>Gym mein jaane se pehle</h2>
    <ul class="rules">
      <li><strong>Time:</strong> jo time roz nibha sakein wahi sahi hai. Research mein subah aur shaam ke beech bada fark nahi mila. Shaam 5–8 baje office ke baad practical lagta hai. Bahut raat ko na karein, neend kharab hoti hai.</li>
      <li><strong>Warm-up (6–8 min):</strong> pehle 3 min halki cardio (walk ya cycle), phir us din ke moves (Home par ya din ke page par button). Phir pehle exercise ke 2–3 ramp-up sets: weight ke neeche likha aata hai. Baad mein muscle release (foam roller + stretch) 8–10 min.</li>
      <li><strong>Weight kaise chunein:</strong> aisa weight jisse set ke aakhri 2 reps mushkil lagein par form na toote, aur 2 reps aur nikalne ki jagah bachi ho. Diye hue weight mere rough andaze hain, machines ki scale alag hoti hai. Sabse halke se shuru karein.</li>
      <li><strong>Speed:</strong> uthate waqt 1–2 sec, neeche aate waqt 2–3 sec. Saans: zor lagate waqt bahar, wapas aate waqt andar.</li>
      <li><strong>Progress:</strong> jab sabhi sets upar ke reps ke top par saaf form se ho jayein, agle hafte weight thoda badhao (dumbbell 1–2 kg, machine 5 kg). Har exercise ke neeche apna weight likhne ka box hai.</li>
      <li><strong>Dard:</strong> muscle mein jalan normal hai. Joint (ghutna, kandha, kamar) mein tez dard ho to ruk jao. Pehle din trainer se 2–3 exercises ki form check karwa lo.</li>
    </ul>
  </div>

  <details class="panel acc"><summary><h2>Grip ka asool (chhota)</h2></summary><div class="accbody">
    <ul class="rules">
      <li><strong>Overhand</strong> (hathelian neeche): back mein upar ka hissa aur forearm; press mein standard.</li>
      <li><strong>Underhand</strong> (hathelian upar): biceps aur lats ka neeche ka hissa zyada.</li>
      <li><strong>Neutral</strong> (hathelian ek doosre ke saamne): jodon par aasaan, brachialis aur triceps zyada.</li>
      <li><strong>Chaudi grip:</strong> bahari/upari muscle. <strong>Narrow grip:</strong> andar/neeche ka muscle aur triceps/biceps ki madad.</li>
      <li>Grip jitni tight, utni forearm thakti hai. Weight ko haath se nahi, jis muscle ko train karna hai usse kheencho ya dhakelo.</li>
    </ul>
    <p class="foot">Grip ki ye jaankari general exercise-science par hai, kisi ek study se nahi. Chhote farq muscle activation mein dikhte hain, par bade nahi. Ek grip chuno aur uska weight badhate raho.</p>
  </div></details>
<div class="panel" id="wupanel"><h2>Warm-up, muscle release aur cool-down</h2>
    <p>Har din ka apna routine. <strong>Warm-up</strong> weights se pehle, <strong>muscle release</strong> (foam roller + stretch) weights ke baad. Button dabate hi guided timer chalega.</p>
    <div id="pp-today"></div>
    <label class="ppfoam"><input type="checkbox" id="pp-foam" checked> Mere paas foam roller hai</label>
    <div id="pp-days"></div>
    <h3 class="pph">Rest ya walk din: general routine</h3>
    <div class="bkrow"><button type="button" class="btnp" data-wu="warm">Warm-up shuru (~4 min)</button><button type="button" class="btns" data-wu="cool">Cool-down shuru (~6 min)</button></div>
    <details class="sec"><summary>General warm-up ke moves</summary><div data-wulist="warm"></div></details>
    <details class="sec"><summary>General cool-down ke moves</summary><div data-wulist="cool"></div></details>
    <p class="foot">Warm-up/stretch ki photos free-exercise-db se hain. Dard ya chubhan ho to move chhod dein. Foam roller sirf muscle par chalayein, jodon (ghutna, kamar, gardan) par nahi. Stretch 20–30 sec, bina jhatke ke.</p>
  </div>

  <details class="panel acc"><summary><h2>Phone ki home screen par rakhein</h2></summary><div class="accbody">
    <ul class="rules">
      <li><strong>iPhone (Safari):</strong> Share button, phir "Add to Home Screen".</li>
      <li><strong>Android (Chrome):</strong> menu (3 dots), phir "Install app" ya "Add to Home screen".</li>
      <li>Ek baar khulne ke baad ye page bina internet ke bhi chalta hai (jo photos aap dekh chuke ho wo save rehti hain). Ye tab hi hota hai jab site https par ho.</li>
    </ul>
  </div></details>
</section>


<section class="panel-tab" id="din-a" data-tab="din-a" data-key="A">
  <header class="dayhead"><span class="dk">A</span><div><h2>Chest + Triceps</h2><p>Seena aur haath ka peeche ka hissa</p><p class="when">Din A: Mon aur Thu (hafta 7 se)</p></div><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:64px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:64px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div></header>
  <div class="sumbox">
    <div class="proghead"><p class="eyebrow">Aaj ki list</p><span class="ptxt" data-total="14">0 / 14 sets</span></div>
    <div class="bar" aria-hidden="true"><i></i></div>
    <button type="button" class="btnp wmbtn" data-wm="A">Workout mode shuru karein</button>
    <ol class="jump"><li><a href="#ex-A1" data-jump="ex-A1"><span class="jn">1</span><span class="jt"><strong>Dumbbell Bench Press</strong><small>3 × 8–12 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-A2" data-jump="ex-A2"><span class="jn">2</span><span class="jt"><strong>Incline Dumbbell Press</strong><small>2 × 8–12 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-A3" data-jump="ex-A3"><span class="jn">3</span><span class="jt"><strong>Pec Deck (Butterfly)</strong><small>2 × 12–15 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-A5" data-jump="ex-A5"><span class="jn">4</span><span class="jt"><strong>Overhead Rope Extension</strong><small>2 × 12 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-A4" data-jump="ex-A4"><span class="jn">5</span><span class="jt"><strong>Triceps Pushdown</strong><small>2 × 10–12 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-A6" data-jump="ex-A6"><span class="jn">6</span><span class="jt"><strong>Plank</strong><small>3 × 30–45 sec · rest 45 sec</small></span><span class="jc" aria-hidden="true"></span></a></li></ol>
    <p class="note">Hafta 1–2 mein har exercise ke sirf <strong>2 sets</strong> karein, halke weight se. Warm-up ke ramp-up sets har exercise ke weight box ke neeche likhe aate hain. Set ke number par tap karein, rest timer apne aap chalega.</p>
    <div class="wuact"><button type="button" class="btns" data-wu="warm">Warm-up shuru</button><button type="button" class="btns" data-wu="cool">Muscle release + cool-down</button><button type="button" class="reset" data-reset="A">Aaj ke ticks saaf karein</button></div>
  </div>
  
<article class="ex" id="ex-A1" data-id="ex-A1" data-name="Dumbbell_Bench_Press" data-top="12" data-sets="3" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Bench_Press_0.jpg" alt="Dumbbell Bench Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Bench_Press_1.jpg" alt="Dumbbell Bench Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Dumbbell Bench Press</h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Bench+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–15 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian aage (pair ki taraf), kalai seedhi, anguthe ko bhi ungliyon ke saath lapet kar. Dumbbell ka bhaar hathelion ke beech mein rahe.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni 45° par (body se thodi andar)</td><td>Seene ka beech aur triceps. Kandhe safe rehte hain. Yahi use karein.</td></tr><tr><td>Kohni 90° par bahar phailana</td><td>Kandhon par zyada zor, seene par kam. Jodon ke liye risky.</td></tr><tr><td>Neutral grip (hathelian ek doosre ke saamne)</td><td>Triceps aur kandhe ka aage ka hissa zyada, kandhe ke jod par aasaani. Kandhe mein dard ho to ye try karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke beech mein khichaav aur dabav. Kandhe ya kalai mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Flat bench par peeth ke bal let jao, pair poore zameen par.</li><li>Kandhe peeche aur neeche kheench kar bench mein dabao. Dumbbell seene ke upar.</li><li>Saans andar lekar kohni lagbhag 45° par jhukate hue dumbbell seene ke side tak neeche laao.</li><li>Saans chhodte hue upar dhakelo, haath seedhe par kohni lock nahi.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni bilkul side mein phailana, kamar zyada arch karna, dumbbell ko seene par uchhalna.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-A2" data-id="ex-A2" data-name="Incline_Dumbbell_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Incline_Dumbbell_Press_0.jpg" alt="Incline Dumbbell Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Incline_Dumbbell_Press_1.jpg" alt="Incline Dumbbell Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Incline Dumbbell Press</h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Incline+Dumbbell+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Bench ke jaisa hi: hathelian aage, kalai seedhi, poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Bench 30° tilt, hathelian aage</td><td>Seene ka upari hissa (collarbone ke neeche). Yahi use karein.</td></tr><tr><td>Bench 45° ya usse zyada</td><td>Kandhe ka aage ka hissa zyada kaam karne lagta hai, seene ka kam.</td></tr><tr><td>Neutral grip</td><td>Kandhon par thoda aaram, triceps zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Collarbone ke neeche seene ke upar ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench ko 30° tilt karo, zyada khadi nahi.</li><li>Dumbbell kandhon ke upar se shuru, kohni thodi aage.</li><li>Upar dhakelo jab tak haath lagbhag seedhe, phir 2–3 sec mein neeche laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bench bahut zyada khadi karna, kandhe kaan tak uthana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-A3" data-id="ex-A3" data-name="Butterfly" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Butterfly_0.jpg" alt="Pec Deck (Butterfly) shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Butterfly_1.jpg" alt="Pec Deck (Butterfly) end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>Pec Deck (Butterfly)</h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Pec+Deck+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>20–30 kg (machine ke hisaab se)</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handle ko halke se pakdo (zor se mutthi na bheenchein). Dhakka kohni aur bazu ke andar se aaye, hathelian se nahi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Handle seene ki height par, kohni kandhe se thodi neeche</td><td>Seene ka beech. Yahi use karein.</td></tr><tr><td>Handle kandhe se upar</td><td>Kandhe ka aage ka hissa zyada, seene par zor kam.</td></tr><tr><td>Forearm pad waali machine</td><td>Grip ki zarurat nahi, seena zyada isolate hota hai.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke beech mein squeeze. Haath ya kalai mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seat aise set karo ki handle seene ki seedh mein aaye. Peeth pad se chipki.</li><li>Kohni halki mudi rakh kar dono handle saamne laao, 1 sec squeeze karo.</li><li>Dheere wapas jao, sirf utna jitna seene mein khichaav ho.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Haath bahut peeche le jaana (kandhe ke jod par zor), bahut bhaari weight.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-A5" data-id="ex-A5" data-name="Triceps_Overhead_Extension_with_Rope" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Triceps_Overhead_Extension_with_Rope_0.jpg" alt="Overhead Rope Extension shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Triceps_Overhead_Extension_with_Rope_1.jpg" alt="Overhead Rope Extension end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Overhead Rope Extension</h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Overhead+Rope+Extension+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–20 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Rope ke dono sire pakdo, anguthe ungliyon ke saath. Hathelian ek doosre ki taraf (neutral).</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni kaan ke paas, haath sir ke upar</td><td>Triceps ka lamba hissa (long head) sabse zyada stretch. Haath ke peeche ka sabse bada hissa yahi hai.</td></tr><tr><td>Kohni bahar phailana</td><td>Triceps ka dabav kam, kandhe par zor.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke upari hisse mein stretch.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Cable ki taraf peeth karke khade ho, rope sir ke peeche se pakdo. Kohni kaan ke paas.</li><li>Haath aage-upar seedhe karo, phir dheere sir ke peeche wapas.</li><li>Sirf kohni ke neeche ka hissa chale.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni bahar phailana, kamar zyada arch karna.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-A4" data-id="ex-A4" data-name="Triceps_Pushdown" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Triceps_Pushdown_0.jpg" alt="Triceps Pushdown shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Triceps_Pushdown_1.jpg" alt="Triceps Pushdown end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Triceps Pushdown</h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Triceps+Pushdown+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>15–25 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand grip (hathelian neeche ki taraf), kandhon jitni chaudi pakad. Bar ya V-bar dono chalte hain.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Overhand (hathelian neeche)</td><td>Triceps. Yahi use karein.</td></tr><tr><td>Underhand / reverse grip (hathelian upar)</td><td>Kuch log ise triceps ke andar ke hisse ke liye use karte hain, par isse jude saboot kam hain. Kalai par zor padta hai, halka weight rakhein.</td></tr><tr><td>Rope attachment, neeche pahunch kar rope ko bahar kheenchna</td><td>Haath ki position thodi khuli rehti hai, squeeze achha lagta hai.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke hisse mein (kohni se kandhe tak).</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Cable machine ke saamne khade ho, seena upar, kohni body ke saath chipki.</li><li>Handle neeche dhakelo jab tak haath poore seedhe.</li><li>Dheere upar jao, kohni jagah par rahe.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni hilana, body ko aage-peeche jhulana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-A6" data-id="ex-A6" data-name="Plank" data-top="0" data-sets="3" data-rest="45">
  <div class="pics">
    <figure><img src="img/Plank_0.jpg" alt="Plank shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Plank_1.jpg" alt="Plank end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Plank<span class="tag">Core</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Plank+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 30–45 sec</dd></div>
      <div><dt>Rest</dt><dd>45 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="45">⏱ Rest 45 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-A6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-A6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Koi grip nahi. Kohni kandhon ke neeche, mutthi ya hathelian zameen par.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni kandhon ke neeche</td><td>Pet aur kandhe ek saath. Yahi use karein.</td></tr><tr><td>Kohni aage rakhna</td><td>Pet par zyada zor, par kandhe aur kamar ke liye mushkil.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke beech mein. Kamar mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Kohni kandhon ke neeche, panje zameen par.</li><li>Sir se pair tak ek seedhi line. Pet andar kheencho.</li><li>Saans leti rahein, kulhe na uthao na girao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar neeche latakna, saans rokna.</p>
    </details>
  </div>
</article>
  <div class="optsec"><h2 class="opth">Optional exercises <span>(13)</span></h2>
<p class="note">Ye zaroori nahi hain. Main exercises ki jagah swap karne ke liye ya variety ke liye. Zyadatar dumbbell ki hain, machine waali bhi hain. Ek session mein 1–2 se zyada na jodein, warna volume badh jata hai. Kisi par tap karke poori detail dekhein.</p>
<div class="filters" role="group" aria-label="Filter"><button type="button" data-filter="all" class="on">Sab</button><button type="button" data-filter="db">Dumbbell</button><button type="button" data-filter="mc">Machine / Cable</button><button type="button" data-filter="bw">Body weight</button></div><div class="optlist"><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Flyes_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Fly</strong><small>Seena (Chest) · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO1" data-id="ex-AO1" data-name="Dumbbell_Flyes" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Dumbbell_Flyes_0.jpg" alt="Dumbbell Fly shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Flyes_1.jpg" alt="Dumbbell Fly end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Dumbbell Fly<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Fly+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>4–8 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian ek doosre ke saamne (neutral), kohni halki mudi aur wahi angle poore set mein. Anguthe ungliyon ke saath lapete.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni halki mudi, arc mein</td><td>Seene ka beech aur andar ka hissa. Yahi use karein.</td></tr><tr><td>Kohni seedhi ya bahut zyada mudna</td><td>Kohni ke jod par zor ya press ban jata hai. Na karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke beech mein stretch aur squeeze.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Flat bench par let ke dumbbell seene ke upar, haath lagbhag seedhe, hathelian ek doosre ke saamne.</li><li>Kohni halki mudi rakh kar dono haath side mein arc mein neeche jao jab tak seene mein stretch ho.</li><li>Seene ko squeeze karte hue haath wapas upar laao, jaise ped ko gale lagana.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight (kandhe ko chot), kohni ka angle badalna, bahut neeche jaana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Incline_Dumbbell_Flyes_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Incline Dumbbell Fly</strong><small>Seena (Chest) · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO2" data-id="ex-AO2" data-name="Incline_Dumbbell_Flyes" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Incline_Dumbbell_Flyes_0.jpg" alt="Incline Dumbbell Fly shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Incline_Dumbbell_Flyes_1.jpg" alt="Incline Dumbbell Fly end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Incline Dumbbell Fly<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Incline+Dumbbell+Fly+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>4–8 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dumbbell fly jaisa. Hathelian ek doosre ke saamne, kohni halki mudi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Bench 30° tilt</td><td>Seene ka upari hissa. Yahi use karein.</td></tr><tr><td>Bench 45° se upar</td><td>Kandhe zyada kaam karne lagte hain.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke upari hisse mein stretch.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench ko 30° tilt karo, dumbbell seene ke upar.</li><li>Haath arc mein side mein neeche, seene mein stretch aane tak.</li><li>Squeeze karte hue wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bench bahut khadi, bhaari weight.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Floor_Press_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Floor Press</strong><small>Triceps · 2 × 8–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO3" data-id="ex-AO3" data-name="Dumbbell_Floor_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Floor_Press_0.jpg" alt="Dumbbell Floor Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Floor_Press_1.jpg" alt="Dumbbell Floor Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>Dumbbell Floor Press<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Floor+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–14 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_sec.svg" alt=""><img src="mus/2_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Seena (Chest)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Isme triceps aur seena dono kaam karte hain. Bench na ho to ye acha vikalp hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian aage (ya neutral), kalai seedhi, poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Hathelian aage, kohni 45°</td><td>Triceps aur seena. Kandhe ke jod par aasaan, kyunki floor kohni ko rok deta hai.</td></tr><tr><td>Neutral grip</td><td>Triceps zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche (triceps) aur seene mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Zameen par peeth ke bal let jao, ghutne mude hue.</li><li>Dumbbell seene ke side par, kohni floor ko touch kare tak neeche laao.</li><li>Upar dhakelo, kohni lock nahi.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni ko floor par patakna, kandhe uthana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Close-Grip_Dumbbell_Press_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Close-Grip Dumbbell Press</strong><small>Triceps · 2 × 8–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO4" data-id="ex-AO4" data-name="Close-Grip_Dumbbell_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Close-Grip_Dumbbell_Press_0.jpg" alt="Close-Grip Dumbbell Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Close-Grip_Dumbbell_Press_1.jpg" alt="Close-Grip Dumbbell Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Close-Grip Dumbbell Press<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Close-Grip+Dumbbell+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_sec.svg" alt=""><img src="mus/2_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Seena (Chest)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dono dumbbell ek doosre se chipka kar, hathelian ek doosre ke saamne (neutral), poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Dumbbell chipke hue, kohni body ke paas</td><td>Triceps zyada. Yahi use karein.</td></tr><tr><td>Dumbbell door, kohni bahar</td><td>Seena zyada, triceps kam.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke hisse (triceps) mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench par let ke dono dumbbell seene ke beech mein chipka kar pakdo.</li><li>Kohni body ke paas rakh kar upar dhakelo.</li><li>Dheere seene tak wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni bahar phailana, dumbbell door karna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Straight-Arm_Dumbbell_Pullover_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Pullover</strong><small>Seena (Chest) · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO5" data-id="ex-AO5" data-name="Straight-Arm_Dumbbell_Pullover" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Straight-Arm_Dumbbell_Pullover_0.jpg" alt="Dumbbell Pullover shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Straight-Arm_Dumbbell_Pullover_1.jpg" alt="Dumbbell Pullover end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Dumbbell Pullover<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Pullover+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg ek dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/12_sec.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Lats (peeth ki chaudai)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Ek dumbbell ke upar ke sire ko dono hathelion se cup karke pakdo, haath lagbhag seedhe aur kohni halki mudi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath lagbhag seedhe</td><td>Seene ka neeche ka hissa aur lats. Yahi use karein.</td></tr><tr><td>Kohni zyada mudna</td><td>Triceps zyada kaam karne lagte hain.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene aur kaanchh ke paas peeth mein stretch.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench ke kinare par kandhe tikaye let jao, dumbbell seene ke upar.</li><li>Haath lagbhag seedhe rakh kar dumbbell ko sir ke peeche halke se neeche le jao.</li><li>Stretch mehsoos hote hi seene ke upar wapas laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, kamar ko zyada arch karna, kohni bahut mudna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Standing_Dumbbell_Triceps_Extension_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Overhead Dumbbell Extension</strong><small>Triceps · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO6" data-id="ex-AO6" data-name="Standing_Dumbbell_Triceps_Extension" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Standing_Dumbbell_Triceps_Extension_0.jpg" alt="Overhead Dumbbell Extension shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Standing_Dumbbell_Triceps_Extension_1.jpg" alt="Overhead Dumbbell Extension end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Overhead Dumbbell Extension<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Overhead+Dumbbell+Extension+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg ek dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dumbbell ke upar ke sire ko dono hathelion se cup karke pakdo, haath sir ke upar.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni kaan ke paas, sir ke upar</td><td>Triceps ka lamba hissa (sabse zyada stretch). Yahi use karein.</td></tr><tr><td>Kohni bahar</td><td>Triceps ka dabav kam.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke upari hisse mein stretch.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ya baithe ho, dumbbell dono haath se sir ke upar.</li><li>Kohni sthir rakh kar dumbbell ko sir ke peeche neeche laao.</li><li>Triceps se dumbbell wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni bahar, kamar arch.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Lying_Dumbbell_Tricep_Extension_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Lying Dumbbell Triceps Extension</strong><small>Triceps · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO7" data-id="ex-AO7" data-name="Lying_Dumbbell_Tricep_Extension" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Lying_Dumbbell_Tricep_Extension_0.jpg" alt="Lying Dumbbell Triceps Extension shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Lying_Dumbbell_Tricep_Extension_1.jpg" alt="Lying Dumbbell Triceps Extension end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">7</span>Lying Dumbbell Triceps Extension<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Lying+Dumbbell+Triceps+Extension+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>4–8 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO7" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO7" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_sec.svg" alt=""><img src="mus/2_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Seena (Chest)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian ek doosre ke saamne (neutral), kalai seedhi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral grip, kohni upar ki taraf</td><td>Triceps. Yahi use karein.</td></tr><tr><td>Dumbbell sir ke upar tak</td><td>Triceps ka lamba hissa zyada, par jodon par zor.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench par let jao, dumbbell haath mein seedhe upar.</li><li>Kohni ko sthir rakh kar dumbbell kaan ki taraf neeche laao.</li><li>Triceps se wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni bahar, bhaari weight (sir ke paas se guzarta hai, dhyan rakhein).</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Tricep_Dumbbell_Kickback_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Triceps Kickback</strong><small>Triceps · 2 × 12 (har haath)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-AO8" data-id="ex-AO8" data-name="Tricep_Dumbbell_Kickback" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Tricep_Dumbbell_Kickback_0.jpg" alt="Triceps Kickback shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Tricep_Dumbbell_Kickback_1.jpg" alt="Triceps Kickback end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">8</span>Triceps Kickback<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Triceps+Kickback+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12 (har haath)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>2–5 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO8" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO8" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip, halka dumbbell.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni body ke paas, upar-peeche</td><td>Triceps ka squeeze. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke hisse mein squeeze.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Ek haath aur ek ghutna bench par, peeth seedhi.</li><li>Kohni body ke paas 90° par, dumbbell peeche seedha karo.</li><li>Dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni neeche girana, bhaari weight.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Pushups_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Push-Up</strong><small>Seena (Chest) · 2 × jitne saaf ho sakein</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-AO9" data-id="ex-AO9" data-name="Pushups" data-top="0" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Pushups_0.jpg" alt="Push-Up shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Pushups_1.jpg" alt="Push-Up end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">9</span>Push-Up<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Push-Up+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × jitne saaf ho sakein</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO9" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO9" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/6_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian zameen par kandhon se thodi chaudi, ungliyan aage.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath kandhon se thode chaude</td><td>Seena. Yahi use karein.</td></tr><tr><td>Haath paas (kandhon jitne ya kam)</td><td>Triceps zyada.</td></tr><tr><td>Haath bahut chaude</td><td>Seene ka bahari hissa, kandhe par zor.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene aur haath ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Plank position, haath kandhon se thodi chaudi.</li><li>Body ek seedhi line mein neeche jao jab tak seena zameen ke paas.</li><li>Dhakel kar wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar latakna, kohni 90° bahar.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Incline_Push-Up_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Incline Push-Up (aasaan)</strong><small>Seena (Chest) · 2 × 10–15</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-AO10" data-id="ex-AO10" data-name="Incline_Push-Up" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Incline_Push-Up_0.jpg" alt="Incline Push-Up (aasaan) shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Incline_Push-Up_1.jpg" alt="Incline Push-Up (aasaan) end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">10</span>Incline Push-Up (aasaan)<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Incline+Push-Up+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO10" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO10" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Haath bench ya table par kandhon se thode chaude.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath upar, pair neeche</td><td>Pushup se aasaan, seena. Naye logon ke liye.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Haath bench par, body seedhi line mein.</li><li>Seena bench ki taraf laao.</li><li>Dhakel kar wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar latakna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Bench_Dips_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Bench Dips</strong><small>Triceps · 2 × 8–12</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-AO11" data-id="ex-AO11" data-name="Bench_Dips" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Bench_Dips_0.jpg" alt="Bench Dips shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Bench_Dips_1.jpg" alt="Bench Dips end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">11</span>Bench Dips<span class="tag">Option</span></h3><p class="exsub">Triceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Bench+Dips+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO11" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO11" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/4_sec.svg" alt=""><img src="mus/2_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Triceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Seena (Chest)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Kandhe ke aage ke jod mein dard ho to ye exercise na karein.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian bench ke kinare par, kandhon ke baraabar, ungliyan aage.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni peeche, body bench ke paas</td><td>Triceps. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench ke kinare par haath, pair aage.</li><li>Kulhe bench se hata kar kohni 90° tak neeche jao.</li><li>Triceps se wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bahut neeche jaana (kandhe ke jod ko chot), kandhe uthana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Leverage_Chest_Press_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Chest Press Machine</strong><small>Seena (Chest) · 2 × 10–12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-AO12" data-id="ex-AO12" data-name="Leverage_Chest_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Leverage_Chest_Press_0.jpg" alt="Chest Press Machine shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Leverage_Chest_Press_1.jpg" alt="Chest Press Machine end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">12</span>Chest Press Machine<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Chest+Press+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO12" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO12" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko poore hathelion se pakdo, kalai seedhi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Handle seene ki height par</td><td>Seena. Yahi use karein.</td></tr><tr><td>Seat bahut neeche</td><td>Kandhe par zor.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke beech mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seat aise set karo ki handle seene ke beech ki height par aaye.</li><li>Peeth pad se chipki, handle dhakelo.</li><li>Dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kandhe uthana, kamar arch.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Cable_Crossover_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Cable Crossover</strong><small>Seena (Chest) · 2 × 12–15</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-AO13" data-id="ex-AO13" data-name="Cable_Crossover" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Cable_Crossover_0.jpg" alt="Cable Crossover shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Cable_Crossover_1.jpg" alt="Cable Crossover end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">13</span>Cable Crossover<span class="tag">Option</span></h3><p class="exsub">Seena (Chest)</p><a class="vid" href="https://www.youtube.com/results?search_query=Cable+Crossover+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>5–10 kg har taraf</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-AO13" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-AO13" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_sec.svg" alt=""><img src="mus/4_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Seena (Chest)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko halke se pakdo, kohni halki mudi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Handle upar se neeche ki taraf laana</td><td>Seene ka neeche aur andar ka hissa.</td></tr><tr><td>Handle seene ki height se</td><td>Seene ka beech.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Seene ke beech mein squeeze.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Cable upar set karo, dono handle pakdo, ek kadam aage.</li><li>Kohni halki mudi rakh kar haath neeche-saamne laao.</li><li>Seene ko squeeze kar ke dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, kohni mudna-seedha karna.</p>
    </details>
  </div>
</article></details></div></div>
</section>

<section class="panel-tab" id="din-b" data-tab="din-b" data-key="B">
  <header class="dayhead"><span class="dk">B</span><div><h2>Back + Biceps</h2><p>Peeth aur haath ka aage ka hissa</p><p class="when">Din B: Tue aur Fri (hafta 7 se)</p></div><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:64px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:64px"><img src="mus/body_back.svg" alt=""><img src="mus/12_main.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div></header>
  <div class="sumbox">
    <div class="proghead"><p class="eyebrow">Aaj ki list</p><span class="ptxt" data-total="16">0 / 16 sets</span></div>
    <div class="bar" aria-hidden="true"><i></i></div>
    <button type="button" class="btnp wmbtn" data-wm="B">Workout mode shuru karein</button>
    <ol class="jump"><li><a href="#ex-B1" data-jump="ex-B1"><span class="jn">1</span><span class="jt"><strong>Lat Pulldown</strong><small>3 × 8–12 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B2" data-jump="ex-B2"><span class="jn">2</span><span class="jt"><strong>Seated Cable Row</strong><small>2 × 8–12 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B3" data-jump="ex-B3"><span class="jn">3</span><span class="jt"><strong>One-Arm Dumbbell Row</strong><small>2 × 10 (har haath) · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B4" data-jump="ex-B4"><span class="jn">4</span><span class="jt"><strong>Face Pull</strong><small>2 × 12–15 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B5" data-jump="ex-B5"><span class="jn">5</span><span class="jt"><strong>Dumbbell Curl</strong><small>2 × 10–12 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B6" data-jump="ex-B6"><span class="jn">6</span><span class="jt"><strong>Hammer Curl</strong><small>2 × 12 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-B7" data-jump="ex-B7"><span class="jn">7</span><span class="jt"><strong>Cable Crunch</strong><small>3 × 12–15 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li></ol>
    <p class="note">Hafta 1–2 mein har exercise ke sirf <strong>2 sets</strong> karein, halke weight se. Warm-up ke ramp-up sets har exercise ke weight box ke neeche likhe aate hain. Set ke number par tap karein, rest timer apne aap chalega.</p>
    <div class="wuact"><button type="button" class="btns" data-wu="warm">Warm-up shuru</button><button type="button" class="btns" data-wu="cool">Muscle release + cool-down</button><button type="button" class="reset" data-reset="B">Aaj ke ticks saaf karein</button></div>
  </div>
  
<article class="ex" id="ex-B1" data-id="ex-B1" data-name="Wide-Grip_Lat_Pulldown" data-top="12" data-sets="3" data-rest="90">
  <div class="pics">
    <figure><img src="img/Wide-Grip_Lat_Pulldown_0.jpg" alt="Lat Pulldown shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Wide-Grip_Lat_Pulldown_1.jpg" alt="Lat Pulldown end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Lat Pulldown</h3><p class="exsub">Lats (peeth ki chaudai)</p><a class="vid" href="https://www.youtube.com/results?search_query=Lat+Pulldown+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>35–45 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_sec.svg" alt=""><img src="mus/12_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Lats (peeth ki chaudai)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Beech ki peeth</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand grip, kandhon se thodi chaudi (lagbhag 1.5×). Anguthe ko bar ke saath lapet kar. Bar ko haath se nahi, kohni se neeche kheenchne ka socho.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Chaudi overhand grip</td><td>Lats (peeth ki chaudai). Yahi use karein.</td></tr><tr><td>Narrow / V-bar (neutral)</td><td>Lats aur beech ki peeth. Biceps thoda zyada madad karte hain.</td></tr><tr><td>Underhand (hathelian upar), kandhe jitni chaudi</td><td>Biceps ki madad zyada hoti hai. Beginners ko aksar aasaan lagta hai.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhon ke neeche, kaanchh (armpit) ke aas-paas peeth ki chaudai mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pair pad ke neeche set karo. Bar ko chaudi pakad se pakdo.</li><li>Thoda peeche jhuk kar bar ko seene ki upari line tak kheencho. Kohni neeche aur peeche.</li><li>Seena upar rakhte hue bar ko dheere wapas upar jane do.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bar gardan ke peeche le jaana, body ka jhatka, bahut peeche late jaana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B2" data-id="ex-B2" data-name="Seated_Cable_Rows" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Seated_Cable_Rows_0.jpg" alt="Seated Cable Row shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Seated_Cable_Rows_1.jpg" alt="Seated Cable Row end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Seated Cable Row</h3><p class="exsub">Beech ki peeth</p><a class="vid" href="https://www.youtube.com/results?search_query=Seated+Cable+Row+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>30–40 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/12_sec.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Beech ki peeth</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Lats (peeth ki chaudai)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Beech ki peeth ko diagram mein traps ke hisse se dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>V-handle (neutral grip) ya seedha bar. Anguthe lapet kar, kalai seedhi, handle ko pet ki taraf kheencho.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>V-handle, kohni body ke paas</td><td>Lats aur beech ki peeth. Yahi use karein.</td></tr><tr><td>Chaudi bar overhand, kohni bahar</td><td>Upper back (rhomboids, traps) aur kandhe ka peeche ka hissa zyada.</td></tr><tr><td>Underhand narrow</td><td>Biceps aur lats ki madad zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Dono kandhe ke blade ke beech mein (peeth ke beech).</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seedhe baitho, ghutne halke mude, seena upar.</li><li>Handle ko pet ki taraf kheencho, kandhe ke blade peeche dabao.</li><li>1 sec rokkar dheere aage chhodo.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeche jhukna, kandhe kaan tak uthana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B3" data-id="ex-B3" data-name="One-Arm_Dumbbell_Row" data-top="10" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/One-Arm_Dumbbell_Row_0.jpg" alt="One-Arm Dumbbell Row shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/One-Arm_Dumbbell_Row_1.jpg" alt="One-Arm Dumbbell Row end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>One-Arm Dumbbell Row</h3><p class="exsub">Beech ki peeth</p><a class="vid" href="https://www.youtube.com/results?search_query=One-Arm+Dumbbell+Row+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10 (har haath)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–15 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/12_sec.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Beech ki peeth</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Lats (peeth ki chaudai)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Beech ki peeth ko diagram mein traps ke hisse se dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip (hathelian body ki taraf), dumbbell ka handle poora pakdo. Kohni se kheencho, haath ko hook ki tarah socho.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni kulhe ki taraf, body ke paas</td><td>Lats zyada. Yahi use karein.</td></tr><tr><td>Kohni 45° bahar</td><td>Upper back aur kandhe ka peeche ka hissa zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeth ke beech mein aur kaanchh ke paas, haath mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Ek haath aur ek ghutna bench par rakho, peeth zameen ke samantar.</li><li>Dumbbell ko kulhe ki taraf kheencho, kohni peeche aur upar.</li><li>Dheere neeche chhodo, kandhe ko poora kheenchne do.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Body ko ghumaana, dumbbell ko jhatka dena.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B4" data-id="ex-B4" data-name="Face_Pull" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Face_Pull_0.jpg" alt="Face Pull shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Face_Pull_1.jpg" alt="Face Pull end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Face Pull</h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Face+Pull+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–20 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Beech ki peeth</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka peeche ka hissa nahi dikhta, isliye upper back (traps) dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Rope ke dono sire, hathelian ek doosre ki taraf. Rope ko chehre ki taraf kheencho aur sire alag karo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Rope chehre ki seedh mein, kohni upar aur bahar</td><td>Kandhe ka peeche ka hissa aur upper back. Baithne waale log ke liye bahut kaam ka.</td></tr><tr><td>Rope neeche (seene ki seedh), kohni neeche</td><td>Traps aur lats zyada, rear delt kam. Kandhe mein dard ho tab hi.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke peeche ke hisse aur upper back mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Cable ko chehre ki seedh mein rakho, rope pakdo, 2 kadam peeche.</li><li>Rope ko chehre ki taraf kheencho, kohni upar aur bahar.</li><li>Kandhe ke blade peeche dabao, 1 sec rok kar dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bahut bhaari weight, peeche jhukna.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B5" data-id="ex-B5" data-name="Dumbbell_Bicep_Curl" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Dumbbell_Bicep_Curl_0.jpg" alt="Dumbbell Curl shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Bicep_Curl_1.jpg" alt="Dumbbell Curl end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Dumbbell Curl</h3><p class="exsub">Biceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Curl+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Biceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Forearm</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Underhand grip (hathelian upar ki taraf), kalai seedhi. Mutthi ko zyada kaskar na pakdo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Underhand (hathelian upar)</td><td>Biceps ke dono hisse. Yahi use karein.</td></tr><tr><td>Neutral (hammer) grip</td><td>Brachialis aur forearm zyada, biceps thoda kam.</td></tr><tr><td>Overhand (hathelian neeche)</td><td>Forearm aur brachialis zyada, biceps kam. Halka weight lagega.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke aage ke hisse mein (kandhe ke neeche, kohni ke upar).</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ho, kohni body ke saath chipki, hathelian aage.</li><li>Dumbbell ko kandhe ki taraf curl karo, upar 1 sec rok.</li><li>Dheere 3 sec mein neeche laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Body ko jhatka dena, kohni aage laana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B6" data-id="ex-B6" data-name="Hammer_Curls" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Hammer_Curls_0.jpg" alt="Hammer Curl shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Hammer_Curls_1.jpg" alt="Hammer Curl end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Hammer Curl</h3><p class="exsub">Biceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Hammer+Curl+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><img src="mus/13_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Biceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip: dumbbell ko hathode ki tarah pakdo, anguthe upar ki taraf.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral (hathelian ek doosre ke saamne)</td><td>Brachialis (biceps ke neeche ki muscle) aur forearm zyada.</td></tr><tr><td>Cross-body (dumbbell seene ki taraf)</td><td>Biceps ke bahari hisse ki taraf thoda zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Haath ke aage ke bahari hisse mein aur forearm mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Dumbbell aise pakdo jaise hathoda, anguthe upar.</li><li>Kohni sthir rakhte hue curl karo, dheere neeche laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kandhe uthana, jhatka.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-B7" data-id="ex-B7" data-name="Cable_Crunch" data-top="15" data-sets="3" data-rest="60">
  <div class="pics">
    <figure><img src="img/Cable_Crunch_0.jpg" alt="Cable Crunch shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Cable_Crunch_1.jpg" alt="Cable Crunch end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">7</span>Cable Crunch<span class="tag">Core</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Cable+Crunch+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>20–30 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-B7" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-B7" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Rope ko sir ke dono taraf pakdo aur haath wahin lock rakho (haath se kheenchna nahi hai).</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath sir ke paas lock, kamar se jhukna</td><td>Pet ke upar ke hisse. Yahi use karein.</td></tr><tr><td>Haath se kheenchna</td><td>Pet kam, haath aur kandhe zyada. Galat.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke beech mein squeeze. Kamar ya haath mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Rope ko sir ke paas pakdo, ghutne ke bal baitho.</li><li>Pet ko andar kheench kar sir ko kulhon ki taraf jhukao. Kulhe sthir.</li><li>Dheere wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Haath se kheenchna, kulhe peeche-aage hilana.</p>
    </details>
  </div>
</article>
  <div class="optsec"><h2 class="opth">Optional exercises <span>(13)</span></h2>
<p class="note">Ye zaroori nahi hain. Main exercises ki jagah swap karne ke liye ya variety ke liye. Zyadatar dumbbell ki hain, machine waali bhi hain. Ek session mein 1–2 se zyada na jodein, warna volume badh jata hai. Kisi par tap karke poori detail dekhein.</p>
<div class="filters" role="group" aria-label="Filter"><button type="button" data-filter="all" class="on">Sab</button><button type="button" data-filter="db">Dumbbell</button><button type="button" data-filter="mc">Machine / Cable</button><button type="button" data-filter="bw">Body weight</button></div><div class="optlist"><details class="opt" data-eq="db"><summary><img src="img/Bent_Over_Two-Dumbbell_Row_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Two-Dumbbell Bent-Over Row</strong><small>Beech ki peeth · 2 × 8–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO1" data-id="ex-BO1" data-name="Bent_Over_Two-Dumbbell_Row" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Bent_Over_Two-Dumbbell_Row_0.jpg" alt="Two-Dumbbell Bent-Over Row shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Bent_Over_Two-Dumbbell_Row_1.jpg" alt="Two-Dumbbell Bent-Over Row end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Two-Dumbbell Bent-Over Row<span class="tag">Option</span></h3><p class="exsub">Beech ki peeth</p><a class="vid" href="https://www.youtube.com/results?search_query=Two-Dumbbell+Bent-Over+Row+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/12_sec.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Beech ki peeth</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Lats (peeth ki chaudai)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand ya neutral (hathelian ek doosre ke saamne), poora grip, kalai seedhi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral (hathelian andar)</td><td>Lats zyada. Yahi use karein.</td></tr><tr><td>Overhand (hathelian peeche)</td><td>Upper back aur kandhe ka peeche ka hissa zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeth ke beech mein aur kaanchh ke paas.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Ghutne thode mude, kulhe peeche, peeth seedhi, body 45° aage.</li><li>Dumbbell ko kulhon ki taraf kheencho, kohni peeche.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeth gol, body upar-neeche hilana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Incline_Row_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Chest-Supported Dumbbell Row</strong><small>Beech ki peeth · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO2" data-id="ex-BO2" data-name="Dumbbell_Incline_Row" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Incline_Row_0.jpg" alt="Chest-Supported Dumbbell Row shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Incline_Row_1.jpg" alt="Chest-Supported Dumbbell Row end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Chest-Supported Dumbbell Row<span class="tag">Option</span></h3><p class="exsub">Beech ki peeth</p><a class="vid" href="https://www.youtube.com/results?search_query=Chest-Supported+Dumbbell+Row+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/12_sec.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Beech ki peeth</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Forearm</span><span class="mchip s">Lats (peeth ki chaudai)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Kamar mein dard ho to ye achha vikalp hai, kyunki chhaati ko sahara milta hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip (hathelian andar ki taraf), poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral, kohni body ke paas</td><td>Lats aur beech ki peeth.</td></tr><tr><td>Overhand, kohni bahar</td><td>Upper back zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeth ke beech mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Incline bench (30–45°) par chhaati ke bal let jao.</li><li>Dumbbell neeche latke hue, kohni peeche kheencho.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar ko bench se uthana, jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Shrug_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Shrug</strong><small>Traps · 3 × 12–15</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO3" data-id="ex-BO3" data-name="Dumbbell_Shrug" data-top="15" data-sets="3" data-rest="60">
  <div class="pics">
    <figure><img src="img/Dumbbell_Shrug_0.jpg" alt="Dumbbell Shrug shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Shrug_1.jpg" alt="Dumbbell Shrug end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>Dumbbell Shrug<span class="tag">Option</span></h3><p class="exsub">Traps</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Shrug+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>12–20 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Traps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip: dumbbell body ke side mein, poora grip. Zyada weight par straps kaam aate hain.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath body ke side mein</td><td>Traps (gardan ke neeche, kandhe ke upar). Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Gardan ke aas-paas, kandhe ke upar ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ho, dumbbell body ke side mein.</li><li>Kandhe seedhe kaan ki taraf uthao, 1 sec rok.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kandhe ghumana, gardan aage karna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Reverse_Flyes_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Reverse Fly (rear delt)</strong><small>Kandhe (Shoulders) · 2 × 12–15</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO4" data-id="ex-BO4" data-name="Reverse_Flyes" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Reverse_Flyes_0.jpg" alt="Reverse Fly (rear delt) shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Reverse_Flyes_1.jpg" alt="Reverse Fly (rear delt) end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Reverse Fly (rear delt)<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Reverse+Fly+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>2–5 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka peeche ka hissa nahi dikhta, isliye upper back dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian ek doosre ke saamne, halka grip. Choti ungli thodi upar.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni halki mudi, side mein</td><td>Kandhe ka peeche ka hissa aur upper back. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Kulhon se aage jhuko, peeth seedhi, dumbbell neeche latke hue.</li><li>Dono haath side mein kandhe ki height tak uthao, 1 sec rok.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, jhatka, peeth gol.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Incline_Dumbbell_Curl_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Incline Dumbbell Curl</strong><small>Biceps · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO5" data-id="ex-BO5" data-name="Incline_Dumbbell_Curl" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Incline_Dumbbell_Curl_0.jpg" alt="Incline Dumbbell Curl shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Incline_Dumbbell_Curl_1.jpg" alt="Incline Dumbbell Curl end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Incline Dumbbell Curl<span class="tag">Option</span></h3><p class="exsub">Biceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Incline+Dumbbell+Curl+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>4–8 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Biceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Underhand grip (hathelian upar), haath body ke peeche latke hue.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Underhand, bench 45–60°</td><td>Biceps ka lamba hissa zyada stretch hota hai. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Biceps mein, khaaskar upar ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Incline bench par peeth lagakar baitho, haath neeche latke.</li><li>Dumbbell ko kandhe ki taraf curl karo.</li><li>Dheere 3 sec mein neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kohni aage laana, kandhe uthana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Concentration_Curls_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Concentration Curl</strong><small>Biceps · 2 × 10–12 (har haath)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO6" data-id="ex-BO6" data-name="Concentration_Curls" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Concentration_Curls_0.jpg" alt="Concentration Curl shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Concentration_Curls_1.jpg" alt="Concentration Curl end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Concentration Curl<span class="tag">Option</span></h3><p class="exsub">Biceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Concentration+Curl+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12 (har haath)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>5–8 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Biceps</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Forearm</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Underhand grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni jaangh ke andar tikayi</td><td>Biceps ka squeeze. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Biceps mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Baith ke kohni jaangh ke andar tikao.</li><li>Dumbbell ko kandhe ki taraf curl karo.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Body ko jhatka dena.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Leverage_Iso_Row_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Row Machine (chest-supported)</strong><small>Lats (peeth ki chaudai) · 2 × 10–12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-BO7" data-id="ex-BO7" data-name="Leverage_Iso_Row" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Leverage_Iso_Row_0.jpg" alt="Row Machine (chest-supported) shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Leverage_Iso_Row_1.jpg" alt="Row Machine (chest-supported) end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">7</span>Row Machine (chest-supported)<span class="tag">Option</span></h3><p class="exsub">Lats (peeth ki chaudai)</p><a class="vid" href="https://www.youtube.com/results?search_query=Row+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO7" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO7" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_sec.svg" alt=""><img src="mus/12_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Lats (peeth ki chaudai)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Beech ki peeth</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral handles, kalai seedhi.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral handles, kohni body ke paas</td><td>Lats aur beech ki peeth.</td></tr><tr><td>Chaudi handles</td><td>Upper back zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeth ke beech mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Chhaati pad par rakh kar baitho, handle pakdo.</li><li>Handle ko pet ki taraf kheencho, kandhe ke blade peeche.</li><li>Dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kandhe kaan tak uthana, jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Machine_Bicep_Curl_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Biceps Curl Machine</strong><small>Biceps · 2 × 10–12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-BO8" data-id="ex-BO8" data-name="Machine_Bicep_Curl" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Machine_Bicep_Curl_0.jpg" alt="Biceps Curl Machine shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Machine_Bicep_Curl_1.jpg" alt="Biceps Curl Machine end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">8</span>Biceps Curl Machine<span class="tag">Option</span></h3><p class="exsub">Biceps</p><a class="vid" href="https://www.youtube.com/results?search_query=Biceps+Curl+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO8" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO8" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Biceps</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Underhand grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni pad par</td><td>Biceps. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Biceps mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seat set karo ki kohni pad par rahe.</li><li>Handle ko curl karo, upar squeeze.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kandhe uthana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Close-Grip_Front_Lat_Pulldown_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Close-Grip Lat Pulldown</strong><small>Lats (peeth ki chaudai) · 2 × 10–12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-BO9" data-id="ex-BO9" data-name="Close-Grip_Front_Lat_Pulldown" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Close-Grip_Front_Lat_Pulldown_0.jpg" alt="Close-Grip Lat Pulldown shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Close-Grip_Front_Lat_Pulldown_1.jpg" alt="Close-Grip Lat Pulldown end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">9</span>Close-Grip Lat Pulldown<span class="tag">Option</span></h3><p class="exsub">Lats (peeth ki chaudai)</p><a class="vid" href="https://www.youtube.com/results?search_query=Close-Grip+Lat+Pulldown+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>30–40 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO9" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO9" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/1_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_sec.svg" alt=""><img src="mus/12_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Lats (peeth ki chaudai)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Biceps</span><span class="mchip s">Beech ki peeth</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Narrow bar ya V-bar, neutral grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Neutral, narrow</td><td>Biceps aur lats ki madad zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeth ke neeche aur kaanchh ke paas.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pad ke neeche set ho kar narrow handle pakdo.</li><li>Thoda peeche jhuk kar handle ko seene ki taraf kheencho.</li><li>Dheere wapas upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Body ka jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Crunches_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Crunch</strong><small>Pet (Abs) · 2 × 15–20</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-BO10" data-id="ex-BO10" data-name="Crunches" data-top="20" data-sets="2" data-rest="45">
  <div class="pics">
    <figure><img src="img/Crunches_0.jpg" alt="Crunch shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Crunches_1.jpg" alt="Crunch end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">10</span>Crunch<span class="tag">Option</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Crunch+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 15–20</dd></div>
      <div><dt>Rest</dt><dd>45 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="45">⏱ Rest 45 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO10" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO10" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Haath seene par ya kaan ke paas. Sir ko haath se kheencho mat.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath seene par</td><td>Pet ke upar ke hisse. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke beech mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Peeth ke bal let ke ghutne mude, pair zameen par.</li><li>Pet andar kheench kar kandhe zameen se uthao.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Gardan se kheencho, kamar uthana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Flat_Bench_Lying_Leg_Raise_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Lying Leg Raise</strong><small>Pet (Abs) · 2 × 10–15</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-BO11" data-id="ex-BO11" data-name="Flat_Bench_Lying_Leg_Raise" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Flat_Bench_Lying_Leg_Raise_0.jpg" alt="Lying Leg Raise shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Flat_Bench_Lying_Leg_Raise_1.jpg" alt="Lying Leg Raise end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">11</span>Lying Leg Raise<span class="tag">Option</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Lying+Leg+Raise+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO11" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO11" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Haath bench ke kinare ko pakdo (sir ke paas), kamar bench se chipki.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath sir ke paas pakde</td><td>Pet ka neeche ka hissa. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke neeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench par let ke haath sir ke paas pakdo.</li><li>Pair seedhe kar ke 90° tak uthao.</li><li>Dheere neeche, pair zameen ko chhue nahi.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar uthana, jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Russian_Twist_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Russian Twist</strong><small>Pet (Abs) · 2 × 20 (10 har taraf)</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-BO12" data-id="ex-BO12" data-name="Russian_Twist" data-top="20" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Russian_Twist_0.jpg" alt="Russian Twist shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Russian_Twist_1.jpg" alt="Russian Twist end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">12</span>Russian Twist<span class="tag">Option</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Russian+Twist+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 20 (10 har taraf)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight ya 4–8 kg dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO12" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO12" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/14_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Kamar ka neeche ka hissa</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dumbbell dono haath se seene ke samne pakdo (agar use karein).</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Dumbbell ke saath ghumna</td><td>Pet ke side ke muscles (obliques).</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke side mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Zameen par baitho, ghutne mude, body thodi peeche.</li><li>Dumbbell ko dono taraf side mein ghumaao.</li><li>Peeth seedhi rakhein.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeth gol karna, bahut tez karna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Side_Bend_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Side Bend</strong><small>Pet (Abs) · 2 × 12 (har taraf)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-BO13" data-id="ex-BO13" data-name="Dumbbell_Side_Bend" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Dumbbell_Side_Bend_0.jpg" alt="Dumbbell Side Bend shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Side_Bend_1.jpg" alt="Dumbbell Side Bend end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">13</span>Dumbbell Side Bend<span class="tag">Option</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Side+Bend+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12 (har taraf)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg ek dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-BO13" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-BO13" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_sec.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/14_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Ek haath mein dumbbell body ke side mein, doosra haath kamar par ya sir ke peeche.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Seedha side mein jhukna</td><td>Pet ke side ke muscles (obliques).</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke side mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ho, ek haath mein dumbbell.</li><li>Dheere dumbbell ki taraf side mein jhuko.</li><li>Pet ke side se wapas seedhe.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Aage-peeche jhukna, bahut bhaari weight.</p>
    </details>
  </div>
</article></details></div></div>
</section>

<section class="panel-tab" id="din-c" data-tab="din-c" data-key="C">
  <header class="dayhead"><span class="dk">C</span><div><h2>Legs + Shoulders</h2><p>Pair aur kandhe</p><p class="when">Din C: Wed aur Sat (hafta 7 se)</p></div><div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:64px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:64px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><img src="mus/8_main.svg" alt=""><img src="mus/7_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div></header>
  <div class="sumbox">
    <div class="proghead"><p class="eyebrow">Aaj ki list</p><span class="ptxt" data-total="21">0 / 21 sets</span></div>
    <div class="bar" aria-hidden="true"><i></i></div>
    <button type="button" class="btnp wmbtn" data-wm="C">Workout mode shuru karein</button>
    <ol class="jump"><li><a href="#ex-C1" data-jump="ex-C1"><span class="jn">1</span><span class="jt"><strong>Leg Press</strong><small>3 × 10–12 · rest 2 min</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C2" data-jump="ex-C2"><span class="jn">2</span><span class="jt"><strong>Goblet Squat</strong><small>2 × 10 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C3" data-jump="ex-C3"><span class="jn">3</span><span class="jt"><strong>Romanian Deadlift</strong><small>3 × 10 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C4" data-jump="ex-C4"><span class="jn">4</span><span class="jt"><strong>Seated Leg Curl</strong><small>2 × 12 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C5" data-jump="ex-C5"><span class="jn">5</span><span class="jt"><strong>Calf Press</strong><small>3 × 15 · rest 45 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C6" data-jump="ex-C6"><span class="jn">6</span><span class="jt"><strong>Dumbbell Shoulder Press</strong><small>2 × 8–12 · rest 90 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C7" data-jump="ex-C7"><span class="jn">7</span><span class="jt"><strong>Side Lateral Raise</strong><small>3 × 12–15 · rest 60 sec</small></span><span class="jc" aria-hidden="true"></span></a></li><li><a href="#ex-C8" data-jump="ex-C8"><span class="jn">8</span><span class="jt"><strong>Plank</strong><small>3 × 30–45 sec · rest 45 sec</small></span><span class="jc" aria-hidden="true"></span></a></li></ol>
    <p class="note">Hafta 1–2 mein har exercise ke sirf <strong>2 sets</strong> karein, halke weight se. Warm-up ke ramp-up sets har exercise ke weight box ke neeche likhe aate hain. Set ke number par tap karein, rest timer apne aap chalega.</p>
    <div class="wuact"><button type="button" class="btns" data-wu="warm">Warm-up shuru</button><button type="button" class="btns" data-wu="cool">Muscle release + cool-down</button><button type="button" class="reset" data-reset="C">Aaj ke ticks saaf karein</button></div>
  </div>
  
<article class="ex" id="ex-C1" data-id="ex-C1" data-name="Leg_Press" data-top="12" data-sets="3" data-rest="120">
  <div class="pics">
    <figure><img src="img/Leg_Press_0.jpg" alt="Leg Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Leg_Press_1.jpg" alt="Leg Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Leg Press</h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Leg+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>2 min</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par sabse halke plate se shuru</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="120">⏱ Rest 120 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Grip ki jagah pair ki position important hai. Handles ko halka pakdo, kamar seat se chipki rahe.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Pair plate ke beech mein, kandhon jitne</td><td>Poori jaanghein (quads, glutes, hamstrings). Yahi use karein.</td></tr><tr><td>Pair neeche aur paas</td><td>Aage ki jaanghein (quads) zyada.</td></tr><tr><td>Pair upar aur chaude</td><td>Glutes aur peeche ki jaanghein thodi zyada. Ghutne ka dabav kam ho sakta hai.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaanghon ke aage ke hisse mein. Ghutne ke jod mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seat par peeth aur kamar poori chipki. Pair plate par kandhon ki chaudai jitne.</li><li>Safety lock kholo, plate ko dheere neeche laao jab tak ghutna lagbhag 90° mude.</li><li>Edi se dhakelo, ghutna poora lock na karo.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar seat se uthna, ghutne andar girna, plate jhatke se chhodna. Aakhir mein safety lock zaroor lagao.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C2" data-id="ex-C2" data-name="Goblet_Squat" data-top="10" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Goblet_Squat_0.jpg" alt="Goblet Squat shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Goblet_Squat_1.jpg" alt="Goblet Squat end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Goblet Squat</h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Goblet+Squat+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>12–20 kg ek dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span><span class="mchip s">Kandhe (Shoulders)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dumbbell ko khada karke, upar ke sire ko dono hathelion se cup karke seene ke paas pakdo. Kohni neeche.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Pair kandhon jitne, panje thode bahar</td><td>Poori jaanghein aur glutes. Yahi use karein.</td></tr><tr><td>Pair paas</td><td>Aage ki jaanghein zyada.</td></tr><tr><td>Pair bahut chaude, panje bahar</td><td>Andar ki jaanghein aur glutes zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Aage ki jaanghein aur kulhe mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Dumbbell ko seene ke paas pakdo. Pair kandhon se thode chaude, panje thode bahar.</li><li>Kursi par baithne jaisa neeche jao, seena upar, peeth seedhi.</li><li>Ghutne panje ki seedh mein rakhte hue khade ho jao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Edi uthana, ghutne andar girna, peeth gol karna.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C3" data-id="ex-C3" data-name="Romanian_Deadlift" data-top="10" data-sets="3" data-rest="90">
  <div class="pics">
    <figure><img src="img/Romanian_Deadlift_0.jpg" alt="Romanian Deadlift shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Romanian_Deadlift_1.jpg" alt="Romanian Deadlift end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>Romanian Deadlift</h3><p class="exsub">Peeche ki jaanghein (Hamstrings)</p><a class="vid" href="https://www.youtube.com/results?search_query=Romanian+Deadlift+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 10</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–15 kg har haath mein (dumbbell)</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><img src="mus/11_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Peeche ki jaanghein (Hamstrings)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Kamar ka neeche ka hissa</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Kamar ka neeche ka hissa aur forearm bhi kaam karte hain par diagram mein nahi dikhte.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand grip, dumbbell jaanghon ke saamne, haath body ke paas. Kandhe ko neeche aur peeche dabaye rakho (peeth tight).</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Dumbbell body ke paas, kulhe peeche</td><td>Peeche ki jaanghein aur glutes. Yahi use karein.</td></tr><tr><td>Barbell: kandhon se thodi chaudi grip</td><td>Wahi muscles par heavy load, grip jaldi thakta hai.</td></tr><tr><td>Dumbbell body se door</td><td>Kamar par bahut zor padta hai. Galat.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaanghon ke peeche ke hisse mein stretch. Kamar mein dard nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Dumbbell jaanghon ke saamne, ghutne thode mude.</li><li>Kulhe peeche ki taraf dhakelo, peeth seedhi, dumbbell pair ke paas se ghutne ke neeche tak.</li><li>Kulhe aage laate hue khade ho.</li><li>Image mein barbell hai, aap dumbbell se karein.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeth gol karna, dumbbell ko pair se door le jaana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C4" data-id="ex-C4" data-name="Seated_Leg_Curl" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Seated_Leg_Curl_0.jpg" alt="Seated Leg Curl shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Seated_Leg_Curl_1.jpg" alt="Seated Leg Curl end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Seated Leg Curl</h3><p class="exsub">Peeche ki jaanghein (Hamstrings)</p><a class="vid" href="https://www.youtube.com/results?search_query=Seated+Leg+Curl+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>25–35 kg</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Peeche ki jaanghein (Hamstrings)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko halke se pakdo. Panje apni taraf (shin ki taraf) kheench kar rakho.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Panje apni taraf kheenche hue (toes upar)</td><td>Peeche ki jaanghein zyada. Yahi use karein.</td></tr><tr><td>Panje seedhe/neeche</td><td>Pindliyan bhi kaam mein aati hain, hamstrings kam.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Peeche ki jaanghein (ghutne ke upar).</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pad ghutne ke thoda neeche, seat ka back support set karo.</li><li>Edi ko neeche aur peeche kheencho, 1 sec squeeze.</li><li>Dheere wapas, 3 sec mein.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kulhe seat se uthana, jhatka.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C5" data-id="ex-C5" data-name="Calf_Press" data-top="15" data-sets="3" data-rest="45">
  <div class="pics">
    <figure><img src="img/Calf_Press_0.jpg" alt="Calf Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Calf_Press_1.jpg" alt="Calf Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Calf Press</h3><p class="exsub">Pindliyan (Calves)</p><a class="vid" href="https://www.youtube.com/results?search_query=Calf+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 15</dd></div>
      <div><dt>Rest</dt><dd>45 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par medium weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="45">⏱ Rest 45 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/7_main.svg" alt=""><img src="mus/15_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pindliyan (Calves)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles halke se pakdo. Panje seedhe, pair ke aage ke hisse se dhakelo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Panje seedhe</td><td>Dono pindliyon ke dono hisse. Yahi use karein.</td></tr><tr><td>Ghutna thoda mudna (squat jaisa)</td><td>Neeche ki pindli (soleus) zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pindliyon ke beech mein aur neeche tak.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Leg press ya calf machine par panje ke aage ke hisse se plate dhakelo.</li><li>Upar poora, 1 sec rok kar, neeche poora stretch.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Aadhi range mein karna, jhatka.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C6" data-id="ex-C6" data-name="Dumbbell_Shoulder_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Shoulder_Press_0.jpg" alt="Dumbbell Shoulder Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Shoulder_Press_1.jpg" alt="Dumbbell Shoulder Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Dumbbell Shoulder Press</h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Shoulder+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka aage ka hissa dikhta hai. Beech aur bahari hissa bhi kaam karte hain.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian aage (ya thodi andar ki taraf), kalai seedhi, kohni thodi aage. Poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Hathelian aage, kohni thodi aage</td><td>Kandhe ka aage aur beech ka hissa. Yahi use karein.</td></tr><tr><td>Neutral grip (hathelian ek doosre ke saamne)</td><td>Kandhe ke jod par aasaan, triceps zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhon ke upar aur bahar ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Back support waali bench par baitho. Dumbbell kaan ke baraabar, kohni thodi aage.</li><li>Upar dhakelo jab tak haath lagbhag seedhe, phir dheere neeche laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar peeche modna, dumbbell kaan ke peeche le jaana.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C7" data-id="ex-C7" data-name="Side_Lateral_Raise" data-top="15" data-sets="3" data-rest="60">
  <div class="pics">
    <figure><img src="img/Side_Lateral_Raise_0.jpg" alt="Side Lateral Raise shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Side_Lateral_Raise_1.jpg" alt="Side Lateral Raise end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">7</span>Side Lateral Raise</h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Side+Lateral+Raise+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>3–6 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C7" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C7" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka sirf aage ka hissa hai. Is exercise mein bahari (side) hissa kaam karta hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Dumbbell ko halke se pakdo (hook jaisa). Kohni thodi mudi. Choti ungli thodi upar rakhein, jaise jug se paani daal rahe ho.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni se uthana, choti ungli thodi upar</td><td>Kandhe ka bahari hissa (kandhe ko chaudai dene wala). Yahi use karein.</td></tr><tr><td>Anguthe upar (thumbs up)</td><td>Kandhe ka aage ka hissa zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke bahari hisse mein. Neck ya traps mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ho, dumbbell body ke side mein, kohni halki mudi.</li><li>Haath side mein kandhe ki height tak uthao (usse upar nahi), dheere neeche laao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, kandhe kaan tak uthana, jhatka. Halka weight hi sahi hai.</p>
    </details>
  </div>
</article>
<article class="ex" id="ex-C8" data-id="ex-C8" data-name="Plank" data-top="0" data-sets="3" data-rest="45">
  <div class="pics">
    <figure><img src="img/Plank_0.jpg" alt="Plank shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Plank_1.jpg" alt="Plank end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">8</span>Plank<span class="tag">Core</span></h3><p class="exsub">Pet (Abs)</p><a class="vid" href="https://www.youtube.com/results?search_query=Plank+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 30–45 sec</dd></div>
      <div><dt>Rest</dt><dd>45 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="45">⏱ Rest 45 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-C8" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-C8" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/6_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pet (Abs)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Koi grip nahi. Kohni kandhon ke neeche, mutthi ya hathelian zameen par.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni kandhon ke neeche</td><td>Pet aur kandhe ek saath. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pet ke beech mein. Kamar mein nahi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Kohni kandhon ke neeche, body ek seedhi line mein.</li><li>Pet andar, saans leti rahein.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar latakna.</p>
    </details>
  </div>
</article>
  <div class="optsec"><h2 class="opth">Optional exercises <span>(15)</span></h2>
<p class="note">Ye zaroori nahi hain. Main exercises ki jagah swap karne ke liye ya variety ke liye. Zyadatar dumbbell ki hain, machine waali bhi hain. Ek session mein 1–2 se zyada na jodein, warna volume badh jata hai. Kisi par tap karke poori detail dekhein.</p>
<div class="filters" role="group" aria-label="Filter"><button type="button" data-filter="all" class="on">Sab</button><button type="button" data-filter="db">Dumbbell</button><button type="button" data-filter="mc">Machine / Cable</button><button type="button" data-filter="bw">Body weight</button></div><div class="optlist"><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Lunges_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Lunges</strong><small>Aage ki jaanghein (Quads) · 2 × 8 (har pair)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO1" data-id="ex-CO1" data-name="Dumbbell_Lunges" data-top="8" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Dumbbell_Lunges_0.jpg" alt="Dumbbell Lunges shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Lunges_1.jpg" alt="Dumbbell Lunges end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">1</span>Dumbbell Lunges<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Lunges+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8 (har pair)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO1" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO1" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip: dumbbell body ke side mein, hathelian jaanghon ki taraf. Poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Body seedhi</td><td>Aage ki jaanghein (quads). Yahi use karein.</td></tr><tr><td>Thoda aage jhukna, bada kadam</td><td>Glutes aur peeche ki jaanghein zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Aage wale pair ki jaanghein aur kulhe mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Ek pair aage rakh kar neeche jao jab tak dono ghutne 90° ke aas-paas.</li><li>Aage ki edi se dhakel kar wapas aao. Ghutna ungliyon se aage na jaaye.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Chhote kadam, ghutne andar girna. Ghutne mein dard ho to ye na karein.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Split_Squat_with_Dumbbells_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Split Squat</strong><small>Aage ki jaanghein (Quads) · 2 × 8–10 (har pair)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO2" data-id="ex-CO2" data-name="Split_Squat_with_Dumbbells" data-top="10" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Split_Squat_with_Dumbbells_0.jpg" alt="Dumbbell Split Squat shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Split_Squat_with_Dumbbells_1.jpg" alt="Dumbbell Split Squat end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">2</span>Dumbbell Split Squat<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Split+Squat+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–10 (har pair)</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO2" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO2" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip, dumbbell body ke side mein, poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Bada kadam, seedhi body</td><td>Aage ki jaanghein. Yahi use karein.</td></tr><tr><td>Thoda aage jhuk kar</td><td>Glutes zyada.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Aage wale pair ki jaangh mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Ek pair aage, ek peeche, kadam bada.</li><li>Seedhe neeche jao jab tak peeche ka ghutna zameen ke paas.</li><li>Aage ki edi se dhakel kar upar. Pair badal kar dohraao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Aage ka ghutna ungliyon se aage, body aage girana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Step_Ups_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Step-Up</strong><small>Aage ki jaanghein (Quads) · 2 × 8–10 (har pair)</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO3" data-id="ex-CO3" data-name="Dumbbell_Step_Ups" data-top="10" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Step_Ups_0.jpg" alt="Dumbbell Step-Up shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Step_Ups_1.jpg" alt="Dumbbell Step-Up end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">3</span>Dumbbell Step-Up<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Step-Up+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–10 (har pair)</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO3" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO3" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip, dumbbell body ke side mein.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Ghutne ki height ka step</td><td>Aage ki jaanghein aur glutes. Yahi use karein.</td></tr><tr><td>Bahut oonchi bench</td><td>Ghutne par zyada zor. Pehle neechi bench se shuru karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Step par rakhe pair ki jaangh mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Bench ke saamne khade ho, dumbbell side mein.</li><li>Ek pair poora bench par rakh kar us se dhakel kar upar aao.</li><li>Dheere neeche utro. Pair badal kar dohraao.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeche wale pair se dhakka dena, ghutne andar.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Stiff-Legged_Dumbbell_Deadlift_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Stiff-Leg Dumbbell Deadlift</strong><small>Peeche ki jaanghein (Hamstrings) · 2 × 10</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO4" data-id="ex-CO4" data-name="Stiff-Legged_Dumbbell_Deadlift" data-top="10" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Stiff-Legged_Dumbbell_Deadlift_0.jpg" alt="Stiff-Leg Dumbbell Deadlift shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Stiff-Legged_Dumbbell_Deadlift_1.jpg" alt="Stiff-Leg Dumbbell Deadlift end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">4</span>Stiff-Leg Dumbbell Deadlift<span class="tag">Option</span></h3><p class="exsub">Peeche ki jaanghein (Hamstrings)</p><a class="vid" href="https://www.youtube.com/results?search_query=Stiff-Leg+Dumbbell+Deadlift+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO4" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO4" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Peeche ki jaanghein (Hamstrings)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Kamar ka neeche ka hissa</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Kamar ka neeche ka hissa bhi kaam karta hai, par diagram mein nahi dikhta.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand grip, dumbbell jaanghon ke saamne, haath body ke paas.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Dumbbell body ke paas, kulhe peeche</td><td>Peeche ki jaanghein aur glutes. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaanghon ke peeche ke hisse mein stretch.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Dumbbell jaanghon ke saamne, ghutne thode mude.</li><li>Kulhe peeche, peeth seedhi, dumbbell pair ke paas se neeche.</li><li>Kulhe aage laate hue khade ho.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Peeth gol karna, dumbbell door le jaana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Standing_Dumbbell_Calf_Raise_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Calf Raise</strong><small>Pindliyan (Calves) · 3 × 15</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO5" data-id="ex-CO5" data-name="Standing_Dumbbell_Calf_Raise" data-top="15" data-sets="3" data-rest="45">
  <div class="pics">
    <figure><img src="img/Standing_Dumbbell_Calf_Raise_0.jpg" alt="Dumbbell Calf Raise shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Standing_Dumbbell_Calf_Raise_1.jpg" alt="Dumbbell Calf Raise end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">5</span>Dumbbell Calf Raise<span class="tag">Option</span></h3><p class="exsub">Pindliyan (Calves)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Calf+Raise+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>3 × 15</dd></div>
      <div><dt>Rest</dt><dd>45 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="setb" data-n="3" aria-pressed="false" aria-label="Set 3 ho gaya">3</button><button type="button" class="timerb" data-rest="45">⏱ Rest 45 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO5" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO5" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/7_main.svg" alt=""><img src="mus/15_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Pindliyan (Calves)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip, dumbbell body ke side mein.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Panje seedhe</td><td>Dono pindliyan. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Pindliyon ke beech mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Step ya floor par panje ke aage ke hisse par khade ho.</li><li>Upar poora, 1 sec rok kar neeche poora stretch.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Aadhi range mein, jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="bw"><summary><img src="img/Single_Leg_Glute_Bridge_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Single-Leg Glute Bridge</strong><small>Glutes (kulhe) · 2 × 10 (har pair)</small></span><span class="eqp">Body weight</span></summary>
<article class="ex" id="ex-CO6" data-id="ex-CO6" data-name="Single_Leg_Glute_Bridge" data-top="10" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Single_Leg_Glute_Bridge_0.jpg" alt="Single-Leg Glute Bridge shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Single_Leg_Glute_Bridge_1.jpg" alt="Single-Leg Glute Bridge end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">6</span>Single-Leg Glute Bridge<span class="tag">Option</span></h3><p class="exsub">Glutes (kulhe)</p><a class="vid" href="https://www.youtube.com/results?search_query=Single-Leg+Glute+Bridge+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10 (har pair)</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Body weight</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO6" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO6" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/8_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Glutes (kulhe)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Haath zameen par side mein.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Edi zameen par, kulhe upar</td><td>Glutes aur peeche ki jaanghein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kulhe (glutes) mein squeeze.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Peeth ke bal let ke ek pair mudakar zameen par, doosra pair seedha upar.</li><li>Edi se dhakel kar kulhe upar uthao, 1 sec squeeze.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar zyada arch, kulhe ghumana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Plie_Dumbbell_Squat_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Plié Dumbbell Squat</strong><small>Aage ki jaanghein (Quads) · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO7" data-id="ex-CO7" data-name="Plie_Dumbbell_Squat" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Plie_Dumbbell_Squat_0.jpg" alt="Plié Dumbbell Squat shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Plie_Dumbbell_Squat_1.jpg" alt="Plié Dumbbell Squat end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">7</span>Plié Dumbbell Squat<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Pli%C3%A9+Dumbbell+Squat+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>10–16 kg ek dumbbell</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO7" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO7" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pet (Abs)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Andar ki jaanghein (adductors) diagram mein nahi dikhti.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Ek dumbbell ko dono haath se saamne neeche latkaao.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Pair bahut chaude, panje bahar</td><td>Andar ki jaanghein, aage ki jaanghein aur glutes.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaanghon aur kulhon mein, andar ki taraf bhi.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pair bahut chaude, panje 45° bahar, dumbbell dono haath mein neeche.</li><li>Seedhe neeche jao, ghutne panje ki seedh mein.</li><li>Edi se dhakel kar upar.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Ghutne andar girna, peeth aage jhukana.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Dumbbell_Squat_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Dumbbell Squat</strong><small>Aage ki jaanghein (Quads) · 2 × 10</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO8" data-id="ex-CO8" data-name="Dumbbell_Squat" data-top="10" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Dumbbell_Squat_0.jpg" alt="Dumbbell Squat shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Dumbbell_Squat_1.jpg" alt="Dumbbell Squat end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">8</span>Dumbbell Squat<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Dumbbell+Squat+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>8–12 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO8" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO8" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/8_sec.svg" alt=""><img src="mus/11_sec.svg" alt=""><img src="mus/7_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Pindliyan (Calves)</span><span class="mchip s">Glutes (kulhe)</span><span class="mchip s">Peeche ki jaanghein (Hamstrings)</span><span class="mchip s">Kamar ka neeche ka hissa</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Neutral grip, dumbbell body ke side mein, hathelian jaanghon ki taraf.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Dumbbell side mein, pair kandhon jitne</td><td>Poori jaanghein aur glutes. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Aage ki jaanghein aur kulhe mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Dumbbell dono haath mein side par, pair kandhon jitne.</li><li>Kursi par baithne jaisa neeche jao, seena upar.</li><li>Edi se dhakel kar khade ho.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Ghutne andar, peeth gol.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Arnold_Dumbbell_Press_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Arnold Press</strong><small>Kandhe (Shoulders) · 2 × 8–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO9" data-id="ex-CO9" data-name="Arnold_Dumbbell_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Arnold_Dumbbell_Press_0.jpg" alt="Arnold Press shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Arnold_Dumbbell_Press_1.jpg" alt="Arnold Press end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">9</span>Arnold Press<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Arnold+Press+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 8–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>6–10 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO9" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO9" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka sirf aage ka hissa hai. Beech ka hissa bhi kaam karta hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Shuru mein hathelian apni taraf (seene ki taraf), dhakelte hue ghumaakar aage.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Hathelian apni taraf se aage ghumana</td><td>Kandhe ke teeno hisse (aage, beech). Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhon ke upar aur aage ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Baith kar dumbbell seene ke saamne, hathelian apni taraf.</li><li>Dhakelte hue hathelian ko aage ghumao jab tak haath upar seedhe.</li><li>Ulta karke wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar peeche, bahut tez.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Front_Dumbbell_Raise_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Front Dumbbell Raise</strong><small>Kandhe (Shoulders) · 2 × 10–12</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO10" data-id="ex-CO10" data-name="Front_Dumbbell_Raise" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Front_Dumbbell_Raise_0.jpg" alt="Front Dumbbell Raise shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Front_Dumbbell_Raise_1.jpg" alt="Front Dumbbell Raise end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">10</span>Front Dumbbell Raise<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Front+Dumbbell+Raise+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>3–6 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO10" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO10" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Overhand grip (hathelian neeche), poora grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Haath aage kandhe ki height tak</td><td>Kandhe ka aage ka hissa. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke aage ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Khade ho, dumbbell jaanghon ke saamne.</li><li>Haath seedhe aage kandhe ki height tak uthao.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Jhatka, kamar peeche.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="db"><summary><img src="img/Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Rear Delt Raise (sahare ke saath)</strong><small>Kandhe (Shoulders) · 2 × 12–15</small></span><span class="eqp">Dumbbell</span></summary>
<article class="ex" id="ex-CO11" data-id="ex-CO11" data-name="Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench_0.jpg" alt="Rear Delt Raise (sahare ke saath) shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench_1.jpg" alt="Rear Delt Raise (sahare ke saath) end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">11</span>Rear Delt Raise (sahare ke saath)<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Rear+Delt+Raise+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>2–4 kg har haath mein</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO11" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO11" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka peeche ka hissa nahi dikhta, isliye upper back dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Hathelian ek doosre ke saamne, halka grip.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni halki mudi, side mein</td><td>Kandhe ka peeche ka hissa. Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Incline bench ya sahare par chhaati/sir tikakar jhuko, dumbbell neeche.</li><li>Dono haath side mein kandhe ki height tak uthao.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, kamar zyada upar.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Leg_Extensions_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Leg Extension Machine</strong><small>Aage ki jaanghein (Quads) · 2 × 12–15</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-CO12" data-id="ex-CO12" data-name="Leg_Extensions" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Leg_Extensions_0.jpg" alt="Leg Extension Machine shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Leg_Extensions_1.jpg" alt="Leg Extension Machine end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">12</span>Leg Extension Machine<span class="tag">Option</span></h3><p class="exsub">Aage ki jaanghein (Quads)</p><a class="vid" href="https://www.youtube.com/results?search_query=Leg+Extension+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO12" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO12" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/10_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Aage ki jaanghein (Quads)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Ghutne mein dard ho to ye exercise na karein.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko halke se pakdo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Panje seedhe</td><td>Aage ki jaanghein (quads). Yahi use karein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaangh ke aage ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pad ko ankle ke upar set karo, ghutna machine ke axis ke saath.</li><li>Pair seedhe karo, upar 1 sec squeeze.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Jhatka, bhaari weight (ghutne par zor).</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Lying_Leg_Curls_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Lying Leg Curl Machine</strong><small>Peeche ki jaanghein (Hamstrings) · 2 × 12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-CO13" data-id="ex-CO13" data-name="Lying_Leg_Curls" data-top="12" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Lying_Leg_Curls_0.jpg" alt="Lying Leg Curl Machine shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Lying_Leg_Curls_1.jpg" alt="Lying Leg Curl Machine end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">13</span>Lying Leg Curl Machine<span class="tag">Option</span></h3><p class="exsub">Peeche ki jaanghein (Hamstrings)</p><a class="vid" href="https://www.youtube.com/results?search_query=Lying+Leg+Curl+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO13" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO13" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/11_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Peeche ki jaanghein (Hamstrings)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko halke se pakdo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Panje apni taraf</td><td>Peeche ki jaanghein.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Jaanghon ke peeche ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Pet ke bal let ke pad ko ankle ke upar set karo.</li><li>Edi ko kulhon ki taraf curl karo, 1 sec squeeze.</li><li>Dheere neeche.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kulhe uthana, jhatka.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Leverage_Shoulder_Press_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Shoulder Press Machine</strong><small>Kandhe (Shoulders) · 2 × 10–12</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-CO14" data-id="ex-CO14" data-name="Leverage_Shoulder_Press" data-top="12" data-sets="2" data-rest="90">
  <div class="pics">
    <figure><img src="img/Leverage_Shoulder_Press_0.jpg" alt="Shoulder Press Machine shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Leverage_Shoulder_Press_1.jpg" alt="Shoulder Press Machine end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">14</span>Shoulder Press Machine<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Shoulder+Press+Machine+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 10–12</dd></div>
      <div><dt>Rest</dt><dd>90 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="90">⏱ Rest 90 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO14" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO14" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><img src="mus/2_main.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/5_sec.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          <div class="mrow"><span class="ml">Madad (hara)</span><span class="mchip s">Triceps</span></div>
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka sirf aage ka hissa hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko poore hathelion se pakdo.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Handle kandhe ki height se upar</td><td>Kandhe aur triceps.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhon ke upar aur aage ke hisse mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Seat set karo ki handle kandhe ki height par ho.</li><li>Upar dhakelo jab tak haath lagbhag seedhe.</li><li>Dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Kamar peeche modna.</p>
    </details>
  </div>
</article></details><details class="opt" data-eq="mc"><summary><img src="img/Reverse_Machine_Flyes_0.jpg" alt="" loading="lazy" width="76" height="57"><span class="on2"><strong>Reverse Pec Deck</strong><small>Kandhe (Shoulders) · 2 × 12–15</small></span><span class="eqp">Machine / Cable</span></summary>
<article class="ex" id="ex-CO15" data-id="ex-CO15" data-name="Reverse_Machine_Flyes" data-top="15" data-sets="2" data-rest="60">
  <div class="pics">
    <figure><img src="img/Reverse_Machine_Flyes_0.jpg" alt="Reverse Pec Deck shuru ki position" loading="lazy" width="400" height="300"><figcaption>Shuru</figcaption></figure>
    <figure><img src="img/Reverse_Machine_Flyes_1.jpg" alt="Reverse Pec Deck end ki position" loading="lazy" width="400" height="300"><figcaption>End</figcaption></figure>
  </div>
  <div class="body">
    <header class="exh"><h3><span class="n">15</span>Reverse Pec Deck<span class="tag">Option</span></h3><p class="exsub">Kandhe (Shoulders)</p><a class="vid" href="https://www.youtube.com/results?search_query=Reverse+Pec+Deck+exercise+proper+form" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>Form video dekhein</a></header>
    <dl class="specs">
      <div><dt>Sets × Reps</dt><dd>2 × 12–15</dd></div>
      <div><dt>Rest</dt><dd>60 sec</dd></div>
      <div class="wide"><dt>Shuru ka weight</dt><dd>Machine par halke weight se</dd></div>
    </dl>
    <div class="log">
      <div class="setrow"><span class="ml2">Sets</span><button type="button" class="setb" data-n="1" aria-pressed="false" aria-label="Set 1 ho gaya">1</button><button type="button" class="setb" data-n="2" aria-pressed="false" aria-label="Set 2 ho gaya">2</button><button type="button" class="timerb" data-rest="60">⏱ Rest 60 sec</button></div>
      <div class="wrow"><label class="wl">Weight (kg) <input type="number" inputmode="decimal" min="0" step="0.5" class="wt" id="w-ex-CO15" placeholder="0"></label>
      <label class="wl">Reps <input type="number" inputmode="numeric" min="0" class="rp" id="r-ex-CO15" placeholder="0"></label></div>
      <p class="hist" aria-live="polite"></p>
      <p class="wup"></p>
    </div>
    <details class="sec" open><summary>Muscle diagram</summary>
      <div class="musblock">
        <div class="figs" role="img" aria-label="Muscle diagram"><figure class="fig" style="width:110px"><img src="mus/body_front.svg" alt=""><figcaption>Saamne</figcaption></figure><figure class="fig" style="width:110px"><img src="mus/body_back.svg" alt=""><img src="mus/9_main.svg" alt=""><figcaption>Peeche</figcaption></figure></div>
        <div class="muscles">
          <div class="mrow"><span class="ml">Mukhya (laal)</span><span class="mchip p">Kandhe (Shoulders)</span></div>
          
          <p class="legend"><span class="dot r"></span> laal = mukhya <span class="dot o"></span> hara = madad</p>
          <p class="legend">Diagram mein kandhe ka peeche ka hissa nahi dikhta, isliye upper back dikhaya hai.</p>
        </div>
      </div>
    </details>
    <details class="sec gripsec" open><summary>Grip kaise rakhein</summary>
      <p>Handles ko halke se pakdo, hathelian ek doosre ke saamne.</p>
      <div class="tablewrap"><table class="gt"><thead><tr><th>Grip / position</th><th>Kaunsa muscle zyada</th></tr></thead><tbody><tr><td>Kohni halki mudi, side mein</td><td>Kandhe ka peeche ka hissa aur upper back.</td></tr></tbody></table></div>
      <p class="feel"><strong>Kahan feel hona chahiye:</strong> Kandhe ke peeche aur upper back mein.</p>
      <p class="foot">Grip badalne se muscle activation mein farq chhota hota hai (general jaankari). Aaraamdayak grip aur poori range zyada zaroori hain.</p>
    </details>
    <details class="sec" open><summary>Steps</summary>
      <ol class="steps"><li>Machine par seene ko pad par lagakar baitho, handle saamne pakdo.</li><li>Haath side mein peeche tak le jao, 1 sec squeeze.</li><li>Dheere wapas.</li></ol>
      <p class="galti"><strong>Galti se bachein:</strong> Bhaari weight, kandhe uthana.</p>
    </details>
  </div>
</article></details></div></div>
</section>

<section class="panel-tab" id="muscle" data-tab="muscle" data-fcroot="ft">
  <header class="panel mfhead">
    <p class="eyebrow">Muscle focus</p>
    <h2>Aaj kaunsa muscle?</h2>
    <p class="muted2">Jo muscle chunenge, sirf unhi ke exercise dikhenge: main plan ke bhi aur optional ke bhi. Phir ek tap mein workout shuru.</p>
  </header>
  <div class="bs-linkrow"><button type="button" class="btns" data-go="best">★ Best exercise list · Level 1, 2, 3</button></div>
  <div class="panel mfctl">
    <div class="fc-presets" id="ft-presets" role="group" aria-label="Jaldi chunav"></div>
    <div class="fc-chips" id="ft-chips" role="group" aria-label="Muscles"></div>
    <label class="fld fc-search"><input type="search" id="ft-q" placeholder="Exercise dhoondhein" autocomplete="off"></label>
    <p class="muted2" id="ft-hint">Upar se muscle chunein, uske exercise yahan aa jayenge.</p>
  </div>
  <div id="ft-list" class="fc-list"></div>
  <div class="fc-bar" id="ft-bar"><span class="fc-count" id="ft-count"></span><button type="button" class="btnp" id="ft-go">Workout shuru</button></div>
</section>

<section class="panel-tab" id="body" data-tab="body">
  <header class="dayhead"><span class="dk">+</span><div><h2>Body se exercise</h2><p>Body par muscle chhuein, uski exercise neeche aa jayengi</p></div></header>
  <div id="bd-pickview">
    <div class="bs-linkrow"><button type="button" class="btns" data-go="best">★ Best exercise list · Level 1, 2, 3</button></div>
    <div class="panel">
      <div id="bd-map"></div>
      <div class="chipsrow" id="bd-chips" role="group" aria-label="Muscles"></div>
    </div>
    <div class="panel" id="bd-res">
      <div class="bd-head"><h3 id="bd-title">Muscle chunein</h3><button type="button" class="btns" id="bd-up">↑ Body</button></div>
      <div class="chipsrow" id="bd-eq" role="group" aria-label="Saaman"></div>
      <label class="fld fc-search"><input type="search" id="bd-q" placeholder="Exercise dhoondhein" autocomplete="off"></label>
    </div>
    <div id="bd-list" class="fc-list"></div>
    <div class="fc-bar" id="bd-bar" hidden><span class="fc-count" id="bd-count"></span><button type="button" class="btnp" id="bd-go">Workout shuru</button></div>
  </div>
  <div id="bd-view" hidden>
    <button type="button" class="btns" id="bd-back">‹ List par wapas</button>
    <div id="bd-cards"></div>
    <div id="bd-slot"></div>
  </div>
</section>

<section class="panel-tab" id="best" data-tab="best">
  <header class="dayhead"><span class="dk">★</span><div><h2>Best exercises</h2><p>Level-wise list aur 6 din ka plan</p></div></header>
  <div class="chipsrow bs-mode" id="bs-mode" role="group" aria-label="Kya dekhna hai">
    <button type="button" data-bs-mode="lvl" aria-pressed="true">Exercise levels</button>
    <button type="button" data-bs-mode="ppl" aria-pressed="false">6 din ka plan</button>
  </div>

  <div id="bs-v-lvl">
  <div class="panel bs-legend">
    <p><b>Level 1</b> sabse best · <b>Level 2</b> bahut achhi · <b>Level 3</b> variety ke liye</p>
    <p>✅ is exercise par muscle growth wali study mein achha result mila · 🔺 shuruaat mein mushkil hai, isliye aasaan option bhi likha hai</p>
    <div class="chipsrow" id="bs-grp" role="group" aria-label="Body ka hissa"></div>
    <div class="chipsrow" id="bs-lvl" role="group" aria-label="Level"></div>
    <p class="muted2">Kisi exercise par tap karein: uska card khulega (sets, weight, reps, history).</p>
  </div>
  <div id="bs-list"></div>
  <div class="panel bs-note">
    <h3>Levels kaise tay kiye</h3>
    <p>Koi ek study saari exercises ko rank nahi karti, isliye levels andaza hain.</p>
    <ul>
      <li><b>Chest:</b> dumbbell press aur fly se barabar growth hui. Push-up aur halke weight wala bench bhi barabar nikle.</li>
      <li><b>Back:</b> muscle activity study mein Pull-up aur Chin-up lats ke liye sabse upar rahe. Ye growth ka saboot nahi hai.</li>
      <li><b>Traps, lower back, forearm, side hips, andar ki jaangh, pet:</b> zyadatar trainers ki aam salah par rakha hai.</li>
    </ul>
    <h3>Aapke liye</h3>
    <p>Abhi 🔺 wali exercise ki jagah aasaan wali lein, jaise Pull-up ki jagah Lat Pulldown aur Squat ki jagah Leg Press. Har muscle ki saari exercises ek din mein nahi karni, 2–3 kaafi hain.</p>
  </div>
  </div>

  <div id="bs-v-ppl" hidden>
    <div class="panel bs-legend">
      <h3 id="pp-t">6 din ka plan: Push, Pull, Legs</h3>
      <p id="pp-i"></p>
      <p class="muted2">Ye research wala alag plan hai. Iske exercise ke apne alag card, weight aur history hain: Din A/B/C aur upar ki list se mix nahi hote.</p>
    </div>
    <div id="pp-list"></div>
  </div>
</section>

<section class="panel-tab" id="diet" data-tab="diet">
  <header class="dayhead"><span class="dk">D</span><div><h2>Diet plan</h2><p>Veg, no egg, dairy ke saath</p></div></header>

  <div class="panel">
    <h2>Roz ka target</h2>
    <p class="muted2" id="st-note"></p>
    <div class="cards3 stats">
      <div class="stat"><strong id="st-kcal">~2,000</strong><span>kcal / din (andaza)</span></div>
      <div class="stat"><strong id="st-prot">150–165 g</strong><span>protein / din</span></div>
      <div class="stat"><strong>~60 g</strong><span>fat (tel, ghee, paneer, badam milake)</span></div>
      <div class="stat"><strong>~200 g</strong><span>carbs (roti, chawal, fal, dahi milake)</span></div>
    </div>
    <p>Protein ke liye <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5477153">ISSN</a> ka guideline 1.4–2.0 g/kg hai, aur calorie deficit mein upar ki taraf rehna behtar hai. Ek meal mein lagbhag 0.25 g/kg, yaani 25–40 g, aur din bhar barabar baant kar. Fat aur carb ka split mera andaza hai.</p>
    <p class="note">Maintenance aapka lagbhag 2,400–2,700 kcal hai (desk job). 500 kcal ka deficit karne par ~2,000 aata hai. Ye formula se nikla hai, aapki asli body se match nahi bhi ho sakta. 2 hafte track karke adjust karein (neeche rules).</p>
  </div>

  <div class="panel">
    <h2>7 din ka menu</h2>
    <p>Neeche din par tap karein. Weekend par Mon/Tue ka menu dohraya jata hai. Protein aur calories (kcal) standard food tables ke hisaab se mera andaza hain (±10%), tel/ghee roz ke 3 chhote chamach ginke. Fat loss ka asli lever calories hi hain, isliye pehle 2 hafte portion naapo.</p>
    <div class="menus"><details class="dd"><summary><span>Mon / Sat</span><span class="tot">~157 g · ~2,055 kcal</span></summary><ul class="meals"><li><span class="tm">8:30</span><div><strong>Naashta</strong><p>3 moong dal chilla (60 g paneer bhara) + 100 g dahi</p></div><span class="pr">~28 g<small>~430 kcal</small></span></li><li><span class="tm">11:30</span><div><strong>Snack</strong><p>1 scoop whey (paani ya toned milk) + 1 seb</p></div><span class="pr">~24 g<small>~200 kcal</small></span></li><li><span class="tm">14:00</span><div><strong>Lunch</strong><p>2 roti + 1 katori dal + soya chunks sabzi (60 g sukhe) + salad</p></div><span class="pr">~46 g<small>~605 kcal</small></span></li><li><span class="tm">17:00</span><div><strong>Workout se pehle</strong><p>200 g Greek yogurt + 10 badam + 20 g bhuna chana</p></div><span class="pr">~26 g<small>~280 kcal</small></span></li><li><span class="tm">20:30</span><div><strong>Dinner (workout ke baad)</strong><p>150 g paneer bhurji + 1 roti + 1 glass chhaas</p></div><span class="pr">~33 g<small>~540 kcal</small></span></li></ul></details><details class="dd"><summary><span>Tue / Sun</span><span class="tot">~164 g · ~1,965 kcal</span></summary><ul class="meals"><li><span class="tm">8:30</span><div><strong>Naashta</strong><p>Protein oats: 40 g oats + 250 ml toned milk + 1 scoop whey</p></div><span class="pr">~37 g<small>~415 kcal</small></span></li><li><span class="tm">11:30</span><div><strong>Snack</strong><p>1 scoop whey + 1 katori sprouts chaat</p></div><span class="pr">~30 g<small>~210 kcal</small></span></li><li><span class="tm">14:00</span><div><strong>Lunch</strong><p>2 roti + 1 katori rajma + 100 g paneer sabzi + salad + 1 glass chhaas</p></div><span class="pr">~36 g<small>~690 kcal</small></span></li><li><span class="tm">17:00</span><div><strong>Workout se pehle</strong><p>200 g Greek yogurt + 20 g bhuna moongfali</p></div><span class="pr">~24 g<small>~255 kcal</small></span></li><li><span class="tm">20:30</span><div><strong>Dinner (workout ke baad)</strong><p>150 g tofu + 40 g sukhe soya chunks ki curry + 1 roti</p></div><span class="pr">~37 g<small>~395 kcal</small></span></li></ul></details><details class="dd"><summary><span>Wednesday</span><span class="tot">~153 g · ~2,065 kcal</span></summary><ul class="meals"><li><span class="tm">8:30</span><div><strong>Naashta</strong><p>3 besan chilla (60 g paneer bhara) + 100 g dahi</p></div><span class="pr">~28 g<small>~460 kcal</small></span></li><li><span class="tm">11:30</span><div><strong>Snack</strong><p>1 scoop whey + 1 kela</p></div><span class="pr">~25 g<small>~220 kcal</small></span></li><li><span class="tm">14:00</span><div><strong>Lunch</strong><p>2 roti + 1 katori chole + 80 g paneer sabzi + salad + 1 glass chhaas</p></div><span class="pr">~33 g<small>~670 kcal</small></span></li><li><span class="tm">17:00</span><div><strong>Workout se pehle</strong><p>300 g Greek yogurt</p></div><span class="pr">~28 g<small>~210 kcal</small></span></li><li><span class="tm">20:30</span><div><strong>Dinner (workout ke baad)</strong><p>Soya pulao (60 g sukhe soya + 1 katori chawal + sabzi) + 100 g dahi</p></div><span class="pr">~39 g<small>~505 kcal</small></span></li></ul></details><details class="dd"><summary><span>Thursday</span><span class="tot">~155 g · ~2,050 kcal</span></summary><ul class="meals"><li><span class="tm">8:30</span><div><strong>Naashta</strong><p>2 brown bread + 100 g paneer bhurji</p></div><span class="pr">~24 g<small>~430 kcal</small></span></li><li><span class="tm">11:30</span><div><strong>Snack</strong><p>1 scoop whey + 1 katori sprouts</p></div><span class="pr">~30 g<small>~210 kcal</small></span></li><li><span class="tm">14:00</span><div><strong>Lunch</strong><p>2 roti + 1 katori moong dal + 200 g tofu bhurji + salad + 1 glass chhaas</p></div><span class="pr">~36 g<small>~600 kcal</small></span></li><li><span class="tm">17:00</span><div><strong>Workout se pehle</strong><p>1 scoop whey + 10 badam</p></div><span class="pr">~26 g<small>~190 kcal</small></span></li><li><span class="tm">20:30</span><div><strong>Dinner (workout ke baad)</strong><p>200 g paneer tikka (tawe/grill par) + 1 roti</p></div><span class="pr">~39 g<small>~620 kcal</small></span></li></ul></details><details class="dd"><summary><span>Friday</span><span class="tot">~157 g · ~2,055 kcal</span></summary><ul class="meals"><li><span class="tm">8:30</span><div><strong>Naashta</strong><p>3 paneer-bhare besan chilla + 100 g dahi</p></div><span class="pr">~28 g<small>~460 kcal</small></span></li><li><span class="tm">11:30</span><div><strong>Snack</strong><p>1 scoop whey + 1 seb</p></div><span class="pr">~24 g<small>~200 kcal</small></span></li><li><span class="tm">14:00</span><div><strong>Lunch</strong><p>2 roti + 1 katori rajma + soya chunks sabzi (60 g sukhe) + salad</p></div><span class="pr">~46 g<small>~615 kcal</small></span></li><li><span class="tm">17:00</span><div><strong>Workout se pehle</strong><p>200 g Greek yogurt + 10 badam + 20 g bhuna chana</p></div><span class="pr">~26 g<small>~280 kcal</small></span></li><li><span class="tm">20:30</span><div><strong>Dinner (workout ke baad)</strong><p>100 g paneer + 100 g tofu ki curry + 1 roti + 1 glass chhaas</p></div><span class="pr">~33 g<small>~500 kcal</small></span></li></ul></details></div>
    <p class="note">Ye menu aapke asli khane ke hisaab se nahi bana, kyunki aapne abhi tak nahi bataya ki aap roz kya khate hain. Bata dein to main ise badal dunga.</p>
  </div>

  <details class="panel acc"><summary><h2>Calories control karne ke tareeke</h2></summary><div class="accbody">
    <ul class="rules">
      <li>Tel/ghee roz kul <strong>3 chhote chamach (~15 ml)</strong> se zyada nahi. Yahi sabse chhupi calories hoti hain.</li>
      <li>Low-fat ya toned milk ka paneer lein. Full-fat paneer 100 g mein ~260 kcal hota hai. Ye bhi mera andaza hai.</li>
      <li>Roti 1 medium ~100 kcal, 1 katori pakka chawal ~200 kcal. Atta ya chawal ki portion naapo, andaze se mat khao.</li>
      <li>Pehle 2 hafte koi bhi calorie app mein sab likhein, taaki pata chale kitna khate hain. Uske baad roz likhne ki zarurat nahi.</li>
      <li>Weight 2 hafte mein 0.5 kg/hafta se kam gir raha hai: ek roti ya 50 g paneer kam karein, ya steps badhao. Agar 1 kg/hafta se tez gir raha hai aur thakaan hai: thoda khana badhao.</li>
      <li>Fiber ke liye roz sabzi aur salad ki 2 bade katori. Pet bharne mein madad karta hai.</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Protein ke swaps</h2></summary><div class="accbody">
    <p>Kisi cheez ki jagah doosri lena ho to lagbhag 25 g protein ke barabar:</p>
    <div class="tablewrap"><table class="fit">
      <thead><tr><th>Cheez</th><th>Matra (25 g protein ke liye)</th></tr></thead>
      <tbody>
        <tr><td>Whey</td><td>1 scoop</td></tr>
        <tr><td>Paneer</td><td>130–140 g</td></tr>
        <tr><td>Greek yogurt</td><td>250 g</td></tr>
        <tr><td>Tofu</td><td>250–300 g</td></tr>
        <tr><td>Soya chunks (sukhe)</td><td>~50 g</td></tr>
        <tr><td>Dal / rajma / chole (pakka)</td><td>3 katori (kam pasand, calories zyada)</td></tr>
        <tr><td>Toned milk</td><td>3 glass (calories zyada)</td></tr>
      </tbody>
    </table></div>
    <p class="foot">Matra mere andaze hain (standard food tables). Brand ke hisaab se label dekh kar adjust karein.</p>
  </div></details>

  <details class="panel acc"><summary><h2>Weekly shopping list (andaza)</h2></summary><div class="accbody">
    <ul class="rules">
      <li>Paneer ~1.2 kg · Greek yogurt ~1.2 kg · dahi ~1 kg · toned milk ~2 L</li>
      <li>Soya chunks ~300 g · tofu ~600 g · whey 7 scoops</li>
      <li>Moong dal ~400 g · besan ~250 g · rajma ~200 g · chole ~150 g · sprouts (moong) ~250 g</li>
      <li>Atta ~1 kg · oats ~100 g · chawal thoda · brown bread 1 pack</li>
      <li>Badam ~50 g · moongfali ~50 g · bhuna chana ~150 g · seb, kela, mausami fal, sabzi aur salad</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Bahar khana, weekend, aur diet rules</h2></summary><div class="accbody">
    <ul class="rules">
      <li>Hafte mein <strong>1 free meal</strong> (200–400 kcal zyada) chalta hai, jaise Sunday dinner. Poora din "cheat day" na banayein, ek din mein 2,000 extra calories bahut aasani se aa jaati hain.</li>
      <li>Restaurant mein: tandoori paneer/tikka, dal, roti, salad. Cream, butter, fried, naan, biryani kam.</li>
      <li>Cold drink aur juice band. Chai mein cheeni kam. Alcohol kam ya band, kyunki ye calories ke saath neend aur recovery bigaadta hai.</li>
      <li>Pani 3–4 litre. Kam pani mein workout par chakkar aa sakta hai.</li>
      <li><strong>Diet break (mera sujhav, optional):</strong> 8–10 hafte baad 1 hafta maintenance calories (~2,400) par kha sakte hain. Ek <a href="https://www.frontiersin.org/articles/10.3389/fnut.2024.1467406/full">2024 Frontiers editorial</a> kehta hai ki high protein ke saath intermittent (ruk-ruk kar) calorie kami se muscle bacha sakte hain, par ye pakka saboot nahi hai.</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Supplements</h2></summary><div class="accbody">
    <ul class="rules">
      <li><strong>Whey protein:</strong> khane se protein poora na ho to. Zaroori nahi, bas suvidha hai.</li>
      <li><strong>Creatine monohydrate</strong> 3–5 g/din: sabse zyada researched. Optional. Pani zyada piyein.</li>
      <li><strong>Vitamin B12 aur D:</strong> veg logon mein kami aam hai. Pehle test karwa lein, phir doctor ki salah se lein.</li>
      <li>BCAA, fat burner aur "testosterone booster" zyadatar logon ke liye zaroori nahi, aur fat loss ke liye inka saboot kamzor hai.</li>
    </ul>
    <p class="foot">Supplements ki ye baatein meri general jaankari hain, upar ki searches se nahi.</p>
  </div></details>
</section>

<section class="panel-tab" id="track" data-tab="track">
  <header class="dayhead"><span class="dk">T</span><div><h2>Track</h2><p>Roz ki habits, weight ka graph, calculator, backup</p></div></header>

  <div class="panel" id="hab">
    <div class="habhead"><h2>Habits</h2><div class="habdate"><strong id="hab-date">Aaj</strong><button type="button" id="hab-today" class="linkb" hidden>Aaj par jao</button></div></div>
    <p class="streakrow"><strong id="streak-n">0</strong> din ka streak <span>(4 mein se 3 habits roz poori karo)</span></p>
    <div class="habs">
      <div class="hab" data-k="water"><div class="hl"><b>Pani</b><small>1 glass = 250 ml, target 12 (3 litre)</small></div><div class="stepper"><button type="button" data-h="water" data-d="-1" aria-label="Ek glass kam karein">−</button><span id="v-water">0</span><button type="button" data-h="water" data-d="1" aria-label="Ek glass jodein">+</button></div></div>
      <div class="hab" data-k="steps"><div class="hl"><b>Steps</b><small>target 8,000</small></div><input id="i-steps" type="number" inputmode="numeric" min="0" step="100" placeholder="0" aria-label="Aaj ke steps"></div>
      <div class="hab" data-k="sleep"><div class="hl"><b>Neend (ghante)</b><small>target 7</small></div><input id="i-sleep" type="number" inputmode="decimal" min="0" max="24" step="0.5" placeholder="0" aria-label="Neend ke ghante"></div>
      <div class="hab col" data-k="protein"><div class="hl"><b>Protein</b><small><span id="v-prot">0</span> / <span id="t-prot">160</span> g</small></div>
        <div class="bar" aria-hidden="true"><i id="b-prot"></i></div>
        <div class="pchips"><button type="button" data-p="24">Whey +24</button><button type="button" data-p="18">Paneer 100 g +18</button><button type="button" data-p="18">Greek yogurt +18</button><button type="button" data-p="26">Soya 50 g +26</button><button type="button" data-p="8">Doodh +8</button><button type="button" data-p="8">Dal/rajma +8</button></div>
        <div class="padd"><input id="i-pcustom" type="number" inputmode="numeric" min="1" placeholder="apna (g)" aria-label="Protein grams"><button type="button" id="b-padd">Jodein</button><button type="button" id="b-pundo" class="linkb">Aakhri hatayein</button></div></div>
      <div class="hab"><div class="hl"><b>Workout</b><small>Din ke 60% sets tick karte hi apne aap gina jata hai</small></div><span class="pill" id="v-train">Nahi hua</span></div>
    </div>
    <div class="calwrap">
      <p class="eyebrow">Pichle 5 hafte (dabbe par tap karke us din ki habits dekhein)</p>
      <div class="calhead"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
      <div class="cal" id="cal"></div>
      <p class="legend2"><span class="cd l0 key"></span> 0 <span class="cd l2 key"></span> 2 <span class="cd l4 key"></span> 4 habits &nbsp; <span class="cd tr key"></span> workout hua &nbsp; <span class="cd wk key"></span> walk hua</p>
      <div class="qdone chipsrow" id="qdone"></div>
    </div>
  </div>

  <div class="panel" id="cdpanel">
    <h2>Cardio</h2>
    <p class="muted2">Kya kiya, kitni der, kitna tez: calories ka andaza aur is hafte ka 150 min target. Gym ke baad ya walk wale din.</p>
    <div class="strow"><div class="st"><span>Is hafte</span><strong id="cd-wk">0 min</strong></div><div class="st"><span>Sessions</span><strong id="cd-wks">0</strong></div><div class="st"><span>Calories</span><strong id="cd-wkc">0</strong></div></div>
    <div class="bar" aria-hidden="true"><i id="cd-bar"></i></div>
    <p class="cdhint" id="cd-pct"></p>
    <h3 class="pph">Aaj ka suggestion</h3>
    <div id="cd-plan" class="cdplan"></div>
    <h3 class="pph">Cardio log karein</h3>
    <div class="cdacts" id="cd-acts" role="group" aria-label="Cardio ka type"></div>
    <div class="seg3" role="group" aria-label="Kitna tez"><button type="button" data-cd-l="0" aria-pressed="false">Halka</button><button type="button" data-cd-l="1" aria-pressed="true">Madhyam</button><button type="button" data-cd-l="2" aria-pressed="false">Tez</button></div>
    <p class="cdhint" id="cd-lvh"></p>
    <p class="note cdwarn" id="cd-warn" hidden></p>
    <div class="cgrid">
      <label>Minutes<input id="cd-min" type="number" inputmode="numeric" min="1" max="300" value="30"></label>
      <label>Date<input id="cd-date" type="date"></label>
    </div>
    <div class="pchips" aria-label="Jaldi minutes"><button type="button" data-cd-m="10">10</button><button type="button" data-cd-m="20">20</button><button type="button" data-cd-m="30">30</button><button type="button" data-cd-m="40">40</button><button type="button" data-cd-m="60">60</button></div>
    <p class="cdest" id="cd-est" aria-live="polite"></p>
    <div class="bkrow"><button type="button" class="btnp" id="cd-save">Cardio save karein</button></div>
    <p class="note" id="cd-msg" aria-live="polite"></p>
    <h3 class="pph">Pichle sessions</h3>
    <ul class="cdlist" id="cd-list"></ul>
    <details class="sec"><summary>Heart-rate zones</summary><div id="cd-zones"></div></details>
    <p class="foot">Calories MET method se nikli hain (aapke latest weight par), kam se kam ±20% galat ho sakti hain. Smartwatch ya machine ka number alag aa sakta hai. Chakkar, seene mein dard ya saans ki dikkat ho to rukein aur doctor se milein.</p>
  </div>

  <div class="panel" id="wpanel">
    <h2>Weight aur kamar</h2>
    <p class="muted2">Subah khali pet naapein, hafte mein 3–4 baar kaafi hai. Roz ka weight upar-neeche hota hai, isliye graph mein 7 din ka average bhi dikhta hai.</p>
    <form id="lg-form" class="lgform" autocomplete="off">
      <label>Tarikh<input type="date" id="lg-date"></label>
      <label>Weight (kg)<input type="number" id="lg-w" inputmode="decimal" step="0.1" min="20" max="400" placeholder="100"></label>
      <label>Kamar (cm)<input type="number" id="lg-c" inputmode="decimal" step="0.5" min="30" max="300" placeholder="optional"></label>
      <button type="submit" class="btnp">Save</button>
    </form>
    <p id="lg-msg" class="muted2" role="status"></p>
    <div id="lg-stats"></div>
    <div id="lg-chart" class="chartbox"></div>
    <ul id="lg-list" class="lglist"></ul>
  </div>

  <div class="panel" id="cpanel">
    <h2>Profile aur calculator</h2>
    <p class="muted2">Apni details daalein, calories aur protein ka target apne aap nikal jayega. "Save" karne par Home ke upar aapki details aur target bhi badal jate hain.</p>
    <div class="cgrid">
      <label>Umar<input id="c-age" type="number" inputmode="numeric" value="29" min="14" max="90"></label>
      <label>Sex<select id="c-sex"><option value="m">Male</option><option value="f">Female</option></select></label>
      <label>Height (cm)<input id="c-h" type="number" inputmode="decimal" value="183" min="120" max="230"></label>
      <label>Weight (kg)<input id="c-w" type="number" inputmode="decimal" value="100" min="30" max="300"></label>
      <label class="wide">Roz ki activity<select id="c-act"><option value="1.2">Kam: poora din baithe, exercise nahi</option><option value="1.375" selected>Halki: desk job + hafte mein 1–3 din gym</option><option value="1.55">Medium: desk job + 4–5 din gym</option><option value="1.725">Zyada: 6–7 din gym ya physical kaam</option></select></label>
      <label class="wide">Deficit (roz kitni calories kam)<select id="c-def"><option value="300">300 (dheemi, aaram se)</option><option value="500" selected>500 (aam, meri salah)</option><option value="700">700 (tez, thakaan ho sakti hai)</option></select></label>
    </div>
    <div id="c-out" class="cout"></div>
    <button type="button" id="c-save" class="btnp">Ye meri target banao</button>
    <p id="c-msg" class="muted2" role="status"></p>
    <p class="foot">Mifflin-St Jeor formula se andaza. Asli maintenance aapki body, neend aur activity par alag ho sakti hai, isliye 2–3 hafte ke weight graph se adjust karein. Diet tab ka menu lagbhag 2,000 kcal ke hisaab se bana hai. Agar calculator isse zyada de, to roti/chawal ki portion thodi badha lein.</p>
  </div>

  <div class="panel" id="vpanel">
    <h2>Is hafte ka volume</h2>
    <p class="muted2">Har muscle ke kitne sets hue, plan ke target ke saamne (Mon se Sun). Sets tab ginte hain jab aap exercise mein set ka number tap karte ho.</p>
    <ul class="vol" id="vol-list"></ul>
    <p class="foot">Research ke hisaab se ek muscle ke liye hafte mein lagbhag 10+ sets se growth shuru hoti hai. Target phase aur deload ke hisaab se badalta hai.</p>
  </div>


  <div class="panel" id="scpanel">
    <h2>System check</h2>
    <p class="muted2">Ek tap mein dekhein ki login, server, sync, theme, offline mode aur screen-on aapke phone par theek chal rahe hain. Koi password ya personal data nahi dikhta.</p>
    <div class="bkrow"><button type="button" class="btnp" id="sc-run">Check chalayein</button><button type="button" class="btns" id="sc-copy" hidden>Report copy karein</button></div>
    <p class="scsum" id="sc-sum"></p>
    <ul class="sclist" id="sc-out"></ul>
  </div>

  <div class="panel" id="bpanel">
    <h2>Data backup</h2>
    <p class="muted2">Aapka data server par bhi save hota hai (login ke baad). Phir bhi ek extra copy chahiye to yahan se backup file download kar sakte hain.</p>
    <div class="bkrow">
      <button type="button" id="bk-export" class="btnp">Backup download karein</button>
      <label class="btns filebtn">Backup wapas laayein<input type="file" id="bk-file" accept="application/json,.json"></label>
      <button type="button" id="bk-reset" class="btnd">Saara data mitayein</button>
    </div>
    <p id="bk-msg" class="muted2" role="status"></p>
  </div>
</section>

<section class="panel-tab" id="advanced" data-tab="advanced">
  <header class="dayhead"><span class="dk">+</span><div><h2>Advanced</h2><p>Jab basics set ho jayein</p></div></header>

  <details class="panel acc" open><summary><h2>Hafte ke sets (6 din ka phase)</h2></summary><div class="accbody">
    <p>Ek muscle ke liye hafte mein kitne hard sets. Research ke hisaab se lagbhag 10+ sets/hafte se growth shuru hoti hai, aur 12–20 ki range trained logon ke liye suggest hui hai (<a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8884877/">review</a>). Ye ginti is plan ke sets se meri nikali hui hai.</p>
    <div class="tablewrap"><table class="fit">
      <thead><tr><th>Muscle</th><th>Direct sets / hafta</th><th>Kahan se</th></tr></thead>
      <tbody>
        <tr><td>Seena</td><td>14</td><td>Din A mein 7 sets × 2</td></tr>
        <tr><td>Peeth (lats + beech)</td><td>14</td><td>Din B mein 7 sets × 2</td></tr>
        <tr><td>Kandhe</td><td>10 + 4 (rear)</td><td>Din C press 2 + lateral 3, × 2; face pull 2 × 2</td></tr>
        <tr><td>Triceps / Biceps</td><td>8 / 8</td><td>Direct sets, press/rows se bhi milta hai</td></tr>
        <tr><td>Aage ki jaanghein</td><td>10</td><td>Leg press 3 + goblet squat 2, × 2</td></tr>
        <tr><td>Peeche ki jaanghein</td><td>10</td><td>RDL 3 + leg curl 2, × 2</td></tr>
        <tr><td>Pindliyan</td><td>6</td><td>Calf press 3 × 2</td></tr>
      </tbody>
    </table></div>
    <p class="note">Naye ho aur deficit mein ho, to ye numbers upar ki taraf hain. Phase 2 mein agar thakaan zyada ho to har exercise ka 1 set kam kar do. Volume kam karke bhi naye logon mein growth hoti hai, zyada karne ki zarurat nahi.</p>
  </div></details>

  <details class="panel acc"><summary><h2>Progression (double progression)</h2></summary><div class="accbody">
    <ol class="steps">
      <li>Ek reps range chuno, jaise 8–12.</li>
      <li>Pehle hafte weight aisa lo ki 8 reps ho sakein. Har hafte ek rep badhao.</li>
      <li>Jab sabhi sets 12 reps ho jayein, weight thoda badhao (1–2 kg dumbbell, 5 kg machine) aur reps phir 8 se shuru.</li>
      <li>Agar 2 hafte reps nahi badh rahe: neend, khana aur steps check karo, phir deload.</li>
    </ol>
  </div></details>

  <details class="panel acc"><summary><h2>Intensity: RIR</h2></summary><div class="accbody">
    <p>RIR yaani "kitne reps aur bacha sakta tha". Is plan mein zyadatar sets 2 RIR par ruko, matlab aakhri rep ke baad 2 reps aur nikalne ki jagah ho. Aakhri set 1 RIR tak ja sakta hai. Failure tak (0 RIR) har set mat jao, khaaskar compound lifts aur deficit mein.</p>
  </div></details>

  <details class="panel acc"><summary><h2>Deload (har 6–8 hafte)</h2></summary><div class="accbody">
    <p>Ek hafta sets aadhe (har exercise 1–2 sets) aur weight 10–20% kam. Jodon ko aaram milta hai aur performance wapas badhti hai. Ye general training practice hai, kisi ek study se nahi liya gaya. Dard ya lagatar thakaan ho to jaldi deload karo.</p>
  </div></details>

  <details class="panel acc"><summary><h2>Desk job ke liye mobility (roz 5 min)</h2></summary><div class="accbody">
    <ul class="rules">
      <li><strong>Seene ka stretch:</strong> darwaze ke frame mein haath rakhkar halka aage jhuko. 30 sec har taraf.</li>
      <li><strong>Hip flexor stretch:</strong> ghutne ke bal, ek pair aage, kulhe aage dhakelo. 30 sec har pair.</li>
      <li><strong>Upper back ghumaao:</strong> bench ya kursi par baith kar haath sir ke peeche, upar ki peeth ko peeche jhukao. 10 baar.</li>
      <li><strong>Gardan aur kandhe:</strong> kandhe peeche ghumaao 10 baar, gardan ko dono taraf halka jhukao.</li>
      <li>Monitor aankhon ki seedh mein, kursi mein kamar ko support.</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Cardio aur steps</h2></summary><div class="accbody">
    <ul class="rules">
      <li>Pehli priority roz <strong>8,000–10,000 steps</strong>.</li>
      <li>Optional: hafte mein 2 baar 20–30 min incline walk (treadmill par 6–10% incline, tez chalna). Ghutne par asaan hai.</li>
      <li>Cardio log, calories ka andaza, 150 min weekly target aur heart-rate zones: <strong>Track</strong> tab mein <strong>Cardio</strong> panel. <button type="button" class="linkb" data-cd-open>Cardio panel kholein</button></li>
      <li>Heavy HIIT shuru mein na karein, 100 kg par joints par bojh padta hai aur recovery se takrata hai.</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Progress track karna</h2></summary><div class="accbody">
    <ul class="rules">
      <li><strong>Weight:</strong> subah uthke, toilet ke baad, khali pet. Hafte mein 3–4 baar likho aur <strong>hafte ka average</strong> dekho. Roz ka weight upar-neeche hota hai.</li>
      <li><strong>Kamar:</strong> naabhi ke level par, hafte mein 1 baar, subah. Weight ke saath ye bhi dekhna zaroori hai, kyunki muscle badhne par weight kam girta hai par kamar ghatati hai.</li>
      <li><strong>Photos:</strong> har 2 hafte mein, wahi roshni, wahi jagah, saamne, side, peeche.</li>
      <li><strong>Strength:</strong> kya weight ya reps badh rahe hain. Ye sabse zaroori sanket hai ki muscle bacha hua hai.</li>
    </ul>
  </div></details>

  <details class="panel acc"><summary><h2>Plateau aaye to</h2></summary><div class="accbody">
    <ol class="steps">
      <li>2–3 hafte tak weight/kamar nahi badla? Pehle check karo ki khana sach mein naap kar kha rahe ho ya nahi (sabse aam wajah).</li>
      <li>Steps check karo. Kai log thakaan mein steps kam kar dete hain.</li>
      <li>Neend 7+ ghante hai ya nahi.</li>
      <li>Phir calories 100–150 kam karo, ya steps 1,000–2,000 badhao. Ek baar mein ek hi badlav.</li>
    </ol>
  </div></details>

  <details class="panel acc"><summary><h2>Kab ruk jaana hai</h2></summary><div class="accbody">
    <ul class="rules">
      <li>Seene mein dard ya dabav, saans phoolna, chakkar: turant ruko aur doctor se milo.</li>
      <li>Joint mein tez ya chubhne waala dard, sunn hona, jhanjhanahat.</li>
      <li>2–3 din se zyada rehne wala dard jo har session mein badh raha ho.</li>
      <li>Lagatar thakaan, neend na aana, bhookh bilkul na lagna: calories ya volume bahut zyada ho sakte hain.</li>
    </ul>
  </div></details>

  <details class="panel acc sources"><summary><h2>Research</h2></summary><div class="accbody">
    <ul>
      <li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5477153">ISSN position stand: protein and exercise (2017)</a></li>
      <li><a href="https://pubmed.ncbi.nlm.nih.gov/27102172/">Training frequency meta-analysis (Schoenfeld, 2016)</a>: hafte mein 2 baar 1 baar se behtar</li>
      <li><a href="https://lida.sport-iat.de/ta/Record/4052540">Training frequency meta-analysis (Schoenfeld, 2019)</a>: volume barabar ho to frequency ka bada fark nahi</li>
      <li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8884877/">Weekly set volume and hypertrophy</a>: lagbhag 10+ sets per muscle per week</li>
      <li><a href="https://pubmed.ncbi.nlm.nih.gov/19910830/">Time-of-day strength training and hypertrophy</a>: subah vs dopahar mein fark nahi</li>
      <li><a href="https://mennohenselmans.com/best-time-to-work-out-meta-analysis/">Time-of-day meta-analysis review (Henselmans)</a></li>
      <li><a href="https://bmcsportsscimedrehabil.biomedcentral.com/articles/10.1186/s13102-022-00481-7">Split vs full-body trial</a></li>
      <li><a href="https://lida.sport-iat.de/ta/Record/4017680">Garthe et al.: weight-loss rate and body composition</a></li>
      <li><a href="https://www.frontiersin.org/articles/10.3389/fnut.2024.1467406/full">Frontiers editorial on body recomposition (2024)</a></li>
    </ul>
    <p class="foot">Exercise photos aur muscle labels: free-exercise-db (open-source), github.com/yuhonas/free-exercise-db. Muscle diagrams: wger.de (CC BY-SA 3.0). Sets, weights, grip, diet menu aur hindi steps mere hain. Research ke baare mein yaad rakhein: zyadatar studies chhoti hain aur naye ya young logon par hain. Ye general jaankari hai, doctor ki salah ka vikalp nahi. BP, sugar, thyroid ya koi dard ho to pehle doctor se milein.</p>
  </div></details>
</section>

</main>
<nav class="bnav" id="bnav" aria-label="Menu">
  <button type="button" data-go="overview" class="on"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></button>
  <button type="button" data-go="din-a"><b>A</b><span>Chest</span></button>
  <button type="button" data-go="din-b"><b>B</b><span>Back</span></button>
  <button type="button" data-go="din-c"><b>C</b><span>Legs</span></button>
  <button type="button" data-go="muscle"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg><span>Focus</span></button>
  <button type="button" data-go="body"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4.5" r="2.3"/><path d="M5 9h14M12 8v7M12 15l-3.5 6M12 15l3.5 6"/></svg><span>Body</span></button>
  <button type="button" data-go="diet"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"><path d="M5 19c0-8 5-13 14-14 0 9-5 14-14 14z"/><path d="M5 19l7-7"/></svg><span>Diet</span></button>
  <button type="button" data-go="track"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h16"/><path d="M8 15l4-5 3 3 5-6"/></svg><span>Track</span></button>
  <button type="button" data-go="advanced"><svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg><span>Zyada</span></button>
</nav>
<div class="rt" id="rt" hidden role="status" aria-live="polite"><span class="rtl" id="rtl">Rest</span><span class="rtt" id="rtt">0:00</span><button type="button" data-rt="add">+15s</button><button type="button" data-rt="stop" aria-label="Timer band karein">✕</button></div>
<button type="button" class="totop" id="totop" hidden aria-label="Upar jaayein"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
<div class="lb" id="lb" hidden><img alt=""><button type="button" aria-label="Band karein">✕</button></div>
<div class="wu" id="wu" hidden role="dialog" aria-modal="true" aria-label="Guided warm-up">
  <div class="wuin">
    <div class="wuhead"><strong id="wu-t">Warm-up</strong><span id="wu-n">1 / 6</span><button type="button" data-wu-act="close" aria-label="Band karein">✕</button></div>
    <div class="wuimg"><img id="wu-img" alt=""></div>
    <h3 id="wu-name"></h3>
    <p id="wu-cue"></p>
    <div class="wutime" id="wu-time">0:30</div>
    <div class="bar" aria-hidden="true"><i id="wu-bar"></i></div>
    <div class="wubtns"><button type="button" data-wu-act="prev">Pichla</button><button type="button" data-wu-act="pause" id="wu-pause" class="btnp">Pause</button><button type="button" data-wu-act="next">Agla</button></div>
    <p class="wunext" id="wu-next"></p>
  </div>
</div>
<div class="wm" id="wm" hidden role="dialog" aria-modal="true" aria-label="Workout mode">
  <div class="wmin">
    <div class="wmhead"><button type="button" class="wmx" data-wm-act="close" aria-label="Workout mode band karein">✕</button><div class="wmt"><strong id="wm-day">Din A</strong><span id="wm-pos">1 / 6</span></div><span class="wmwake" id="wm-wake"></span></div>
    <div class="bar wmbar" aria-hidden="true"><i id="wm-bar"></i></div>
    <div class="wmdots" id="wm-dots" aria-hidden="true"></div>
    <div class="wmstage" id="wm-stage"><div class="wmbody" id="wm-body"></div></div>
    <div class="wmnav">
      <button type="button" class="wmgo" id="wm-go"></button>
      <p class="wmswipe" id="wm-swipe" aria-hidden="true"></p>
      <div class="wmnav2"><button type="button" data-wm-act="prev">← Pichla</button><button type="button" data-wm-act="next" class="btnp">Agla →</button></div>
    </div>
  </div>
</div>
<div class="toast" id="toast" hidden role="status"></div>

<div class="sheet" id="menu" hidden role="dialog" aria-modal="true" aria-label="Menu">
  <div class="sheet-back" data-menu-close></div>
  <div class="sheet-card">
    <div class="sheet-grab" aria-hidden="true"></div>
    <header class="mn-head">
      <span class="av lg" id="mn-av">G</span>
      <div><strong id="mn-email"></strong><small id="mn-last"></small></div>
      <button type="button" class="mn-x" data-menu-close aria-label="Band karein">✕</button>
    </header>
    <div class="mn-body">
      <div id="mn-main">
        <section class="mn-sec">
          <h3>Bhasha</h3>
          <div class="seg3" role="group" aria-label="Bhasha">
            <button type="button" data-lang="hl" aria-pressed="true">Hinglish</button>
            <button type="button" data-lang="en" aria-pressed="false">English</button>
            <button type="button" data-lang="hi" aria-pressed="false">हिन्दी</button>
          </div>
        </section>
        <section class="mn-sec">
          <h3>Theme</h3>
          <div class="seg3" role="group" aria-label="Theme">
            <button type="button" data-theme-set="auto" aria-pressed="true">Auto</button>
            <button type="button" data-theme-set="light" aria-pressed="false">Light</button>
            <button type="button" data-theme-set="dark" aria-pressed="false">Dark</button>
          </div>
        </section>
        <section class="mn-sec">
          <h3>Display</h3>
          <button type="button" class="mn-row" data-sw="motion" role="switch" aria-checked="false"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg></span><span><b>Kam motion</b><small>Animation aur blur kam: purane phone par smooth</small></span><i class="swt" aria-hidden="true"></i></button>
          <button type="button" class="mn-row" data-sw="compact" role="switch" aria-checked="false"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/></svg></span><span><b>Compact list</b><small>Exercise list mein chhoti photo, ek screen par zyada</small></span><i class="swt" aria-hidden="true"></i></button>
        </section>
        <section class="mn-sec">
          <h3>Suraksha</h3>
          <button type="button" class="mn-row" data-mn="pin"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span><span><b id="mn-pin-t">PIN set karein</b><small id="mn-pin-s"></small></span><i>›</i></button>
          <button type="button" class="mn-row" data-mn="pw"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3"/></svg></span><span><b>Password badlein</b></span><i>›</i></button>
          <button type="button" class="mn-row" data-mn="email"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 8l9 6 9-6"/></svg></span><span><b>Email badlein</b></span><i>›</i></button>
        </section>
        <section class="mn-sec">
          <h3>Data</h3>
          <button type="button" class="mn-row" data-mn="sync"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8 8 0 0 0-14-4M4 5v4h4"/><path d="M4 13a8 8 0 0 0 14 4M20 19v-4h-4"/></svg></span><span><b>Abhi sync karein</b><small id="mn-sync-s"></small></span><i>›</i></button>
          <button type="button" class="mn-row" data-mn-go="track#bpanel"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12M7 10l5 5 5-5M4 20h16"/></svg></span><span><b>Backup aur restore</b></span><i>›</i></button>
          <button type="button" class="mn-row" data-mn-go="track#scpanel"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg></span><span><b>System check</b></span><i>›</i></button>
        </section>
        <button type="button" class="btnp mn-logout" id="mn-logout">Logout</button>
        <details class="mn-danger">
          <summary>Account hataayein</summary>
          <div class="mn-form">
            <p class="hint">Ye account aur uska saara data (weight, habits, history) hamesha ke liye hat jayega.</p>
            <label>Abhi ka password<span class="pwbox"><input type="password" id="mn-del-pw" autocomplete="current-password"></span></label>
            <button type="button" class="btns" id="mn-del-go">Account hamesha ke liye hatayein</button>
          </div>
        </details>
        <p class="mn-msg" id="mn-msg" role="status"></p>
      </div>

      <div class="mn-ok" id="mn-ok" data-view hidden>
        <svg class="okring" viewBox="0 0 100 100" aria-hidden="true"><circle class="c" cx="50" cy="50" r="46" transform="rotate(-90 50 50)"/><path class="t" d="M30 52l14 14 27-30"/></svg>
        <h3 id="mn-ok-t">Ho gaya</h3>
        <p id="mn-ok-s"></p>
        <button type="button" class="btnp" data-mn="main">Theek hai</button>
      </div>

      <form class="mn-form" id="mn-f-pin" data-view hidden autocomplete="off" novalidate>
        <button type="button" class="mn-back" data-mn="main">← Wapas</button>
        <h3 id="mn-pin-h">PIN set karein</h3>
        <p class="hint">Is PIN se login hoga, email nahi poochha jayega. 123456 jaisa seedha ya sab ank ek jaise PIN allow nahi. PIN sirf aapke account ka hona chahiye.</p>
        <label>Naya PIN (6 se 8 ank)<span class="pwbox"><input type="password" id="mn-pin-new" inputmode="numeric" pattern="[0-9]*" maxlength="8" autocomplete="new-password"></span></label>
        <label>Naya PIN dobara<span class="pwbox"><input type="password" id="mn-pin-new2" inputmode="numeric" pattern="[0-9]*" maxlength="8" autocomplete="new-password"></span></label>
        <label>Abhi ka PIN ya password<span class="pwbox"><input type="password" id="mn-pin-cur" autocomplete="current-password"></span></label>
        <p class="mn-msg" id="mn-pin-msg" role="status"></p>
        <button type="submit" class="btnp" id="mn-pin-save">PIN save karein</button>
        <button type="button" class="linkb" id="mn-pin-off" hidden>PIN hatayein</button>
      </form>

      <form class="mn-form" id="mn-f-pw" data-view hidden autocomplete="off" novalidate>
        <button type="button" class="mn-back" data-mn="main">← Wapas</button>
        <h3>Password badlein</h3>
        <label>Purana password<span class="pwbox"><input type="password" id="mn-pw-old" autocomplete="current-password"></span></label>
        <label>Naya password (kam se kam 8 akshar)<span class="pwbox"><input type="password" id="mn-pw-new" autocomplete="new-password"></span></label>
        <div class="strength" aria-hidden="true"><i id="mn-pw-bar"></i></div>
        <p class="mn-msg" id="mn-pw-msg" role="status"></p>
        <button type="submit" class="btnp">Password save karein</button>
      </form>

      <form class="mn-form" id="mn-f-email" data-view hidden autocomplete="off" novalidate>
        <button type="button" class="mn-back" data-mn="main">← Wapas</button>
        <h3>Email badlein</h3>
        <label>Naya email<span class="pwbox"><input type="email" id="mn-em-new" autocomplete="email"></span></label>
        <label>Abhi ka password<span class="pwbox"><input type="password" id="mn-em-pw" autocomplete="current-password"></span></label>
        <p class="mn-msg" id="mn-em-msg" role="status"></p>
        <button type="submit" class="btnp">Email save karein</button>
      </form>
    </div>
  </div>
</div>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
  <linearGradient id="gGold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#c8fb5e"/><stop offset=".55" stop-color="#a6f23a"/><stop offset="1" stop-color="#3f8a00"/></linearGradient>
  <linearGradient id="gArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a6f23a" stop-opacity=".38"/><stop offset="1" stop-color="#3f8a00" stop-opacity="0"/></linearGradient>
  <linearGradient id="gLogo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#080808"/><stop offset=".42" stop-color="#264d00"/><stop offset=".72" stop-color="#3f8a00"/><stop offset="1" stop-color="#a6f23a"/></linearGradient>
  <symbol id="logo" viewBox="0 0 64 64"><rect width="64" height="64" rx="14.4" fill="url(#gLogo)"/><g transform="rotate(35 32 32)" fill="#fff"><rect x="12.2" y="29.6" width="39.6" height="4.8" rx="1.9"/><rect x="15.2" y="19.2" width="6.1" height="25.6" rx="2.6"/><rect x="42.7" y="19.2" width="6.1" height="25.6" rx="2.6"/><rect x="9.4" y="22.7" width="4.5" height="18.6" rx="2"/><rect x="50.1" y="22.7" width="4.5" height="18.6" rx="2"/><rect x="6.5" y="27.5" width="2.9" height="9" rx="1.3"/><rect x="54.6" y="27.5" width="2.9" height="9" rx="1.3"/></g></symbol>
</defs></svg>
<div class="snack" id="snack" role="status" aria-live="polite" hidden></div>

<div class="sheet" id="plansheet" hidden role="dialog" aria-modal="true" aria-label="Aaj ka plan badlo">
  <div class="sheet-back" data-sheet-close="plansheet"></div>
  <div class="sheet-card">
    <div class="sheet-grab" aria-hidden="true"></div>
    <header class="mn-head"><div><strong>Aaj ka plan badlo</strong><small id="ps-sub"></small></div><button type="button" class="mn-x" data-sheet-close="plansheet" aria-label="Band karein">✕</button></header>
    <div class="mn-body">
      <section class="mn-sec">
        <h3>Aaj kuch aur karna hai</h3>
        <div class="altgrid" id="ps-alt">
          <button type="button" data-alt="A"><b>A</b><span>Chest + Triceps</span></button>
          <button type="button" data-alt="B"><b>B</b><span>Back + Biceps</span></button>
          <button type="button" data-alt="C"><b>C</b><span>Legs + Shoulders</span></button>
        </div>
        <button type="button" class="mn-row" data-ps="focus"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg></span><span><b>Muscle focus workout</b><small>Jo muscle chunenge, usi ke exercise milenge</small></span><i>›</i></button>
        <button type="button" class="mn-row" data-ps="record"><span class="ic"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h11l3 3v13H5z"/><path d="M9 12h6M9 16h4"/></svg></span><span><b>Ghar par kiya ya baad mein bharna</b><small>Din ka record: exercise, feel, pani, weight</small></span><i>›</i></button>
      </section>
      <section class="mn-sec">
        <h3>Gym nahi ja paunga</h3>
        <label class="fld">Wajah (optional)<input type="text" id="ps-why" maxlength="80" placeholder="jaise: office, thakaan, baarish" autocomplete="off"></label>
        <div class="two"><button type="button" class="btns" data-ps="skip">Aaj gym nahi gaya</button><button type="button" class="btns" data-ps="skipy">Kal miss hua</button></div>
      </section>
      <button type="button" class="linkb" data-ps="reset">Aaj ka plan wapas normal karein</button>
    </div>
  </div>
</div>

<div class="sheet tall" id="dayrec" hidden role="dialog" aria-modal="true" aria-label="Din ka record">
  <div class="sheet-back" data-sheet-close="dayrec"></div>
  <div class="sheet-card">
    <div class="sheet-grab" aria-hidden="true"></div>
    <header class="mn-head"><div><strong>Din ka record</strong><small>Gym mein ya ghar par, jo kiya wo yahan bhar dein</small></div><button type="button" class="mn-x" data-sheet-close="dayrec" aria-label="Band karein">✕</button></header>
    <div class="mn-body" id="dr-body"></div>
    <footer class="sheet-foot"><p class="mn-msg" id="dr-msg" role="status"></p><button type="button" class="btnp wide" id="dr-save">Save karein</button></footer>
  </div>
</div>

<div class="sheet tall" id="focus" data-fcroot="fc" hidden role="dialog" aria-modal="true" aria-label="Exercise chunein">
  <div class="sheet-back" data-sheet-close="focus"></div>
  <div class="sheet-card">
    <div class="sheet-grab" aria-hidden="true"></div>
    <header class="mn-head"><div><strong id="fc-title">Exercise chunein</strong><small>Muscle chunein, phir exercise tick karein</small></div><button type="button" class="mn-x" data-sheet-close="focus" aria-label="Band karein">✕</button></header>
    <div class="mn-body">
      <div class="fc-presets" id="fc-presets" role="group" aria-label="Jaldi chunav"></div>
      <div class="fc-chips" id="fc-chips" role="group" aria-label="Muscles"></div>
      <label class="fld fc-search"><input type="search" id="fc-q" placeholder="Exercise dhoondhein" autocomplete="off"></label>
      <p class="muted2" id="fc-hint">Upar se muscle chunein, uske exercise yahan aa jayenge.</p>
      <div id="fc-list" class="fc-list"></div>
    </div>
    <footer class="sheet-foot"><span class="fc-count" id="fc-count"></span><button type="button" class="btnp" id="fc-go">Workout shuru</button></footer>
  </div>
</div>

<div class="sheet" id="wsheet" hidden role="dialog" aria-modal="true" aria-label="Weight daalein">
  <div class="sheet-back" data-sheet-close="wsheet"></div>
  <div class="sheet-card">
    <div class="sheet-grab" aria-hidden="true"></div>
    <header class="mn-head"><div><strong>Aaj ka weight</strong><small id="ws-sub"></small></div><button type="button" class="mn-x" data-sheet-close="wsheet" aria-label="Band karein">✕</button></header>
    <form class="mn-body mn-form" id="ws-form" novalidate>
      <label class="fld">Weight (kg)<input type="number" id="ws-w" inputmode="decimal" step="0.1" min="20" max="400" placeholder="jaise 98.6"></label>
      <p class="mn-msg" id="ws-msg" role="status"></p>
      <button type="submit" class="btnp">Save karein</button>
    </form>
  </div>
</div>

<script type="application/json" id="wu-data">{"warm": [{"id": "Walking_Treadmill", "name": "Tez chalna ya march", "secs": 90, "cue": "Treadmill, cycle ya jagah par tez chalo/march karo. Body garam honi chahiye."}, {"id": "Arm_Circles", "name": "Arm circles", "secs": 30, "cue": "Haath side mein, chhote se bade gol ghumao. 15 sec aage, 15 sec peeche."}, {"id": "Cat_Stretch", "name": "Cat-cow", "secs": 30, "cue": "Haath-ghutne par. Saans lekar peeth neeche, chhodte hue upar gol karo."}, {"id": "Standing_Hip_Circles", "name": "Hip circles", "secs": 30, "cue": "Ek pair par khade, doosra ghutna uthakar kulhe se gol ghumao. 15 sec har taraf."}, {"id": "Bodyweight_Squat", "name": "Bodyweight squat", "secs": 40, "cue": "Pair kandhon jitne, seena upar, kursi par baithne jaisa neeche. Dheere aur control se."}, {"id": "Inchworm", "name": "Inchworm", "secs": 40, "cue": "Khade hokar aage jhuko, haath chalate hue plank tak jao, phir wapas pair tak aao."}], "cool": [{"id": "Chest_And_Front_Of_Shoulder_Stretch", "name": "Seene ka stretch", "secs": 30, "cue": "Darwaze ya khambhe par haath rakh kar halka aage jhuko. Zor se nahi."}, {"id": "Shoulder_Stretch", "name": "Kandhe ka stretch", "secs": 30, "cue": "Ek haath seene ke aar-paar, doosre haath se halka dabao. 15 sec har taraf."}, {"id": "Kneeling_Hip_Flexor", "name": "Hip flexor stretch", "secs": 60, "cue": "Ghutne ke bal, ek pair aage, kulhe aage dhakelo. 30 sec har pair."}, {"id": "Hamstring_Stretch", "name": "Hamstring stretch", "secs": 60, "cue": "Ek pair aage seedha, aage jhuko. 30 sec har pair."}, {"id": "Quad_Stretch", "name": "Quad stretch", "secs": 60, "cue": "Khade hokar ek pair peeche pakdo, ghutna paas rakho. 30 sec har pair."}, {"id": "Lying_Glute", "name": "Glute stretch", "secs": 60, "cue": "Peeth ke bal, ek ghutna seene ki taraf. 30 sec har pair."}, {"id": "Side_Neck_Stretch", "name": "Gardan ka stretch", "secs": 30, "cue": "Sir ko ek taraf halka jhukao. 15 sec har taraf. Haath se zor mat lagao."}]}</script>
<script type="application/json" id="plan-data">{"names": {"chest": "Seena", "back": "Peeth", "shoulders": "Kandhe", "biceps": "Biceps", "triceps": "Triceps", "quads": "Aage ki jaanghein", "hams": "Peeche ki jaanghein", "calves": "Pindliyan", "core": "Pet", "glutes": "Glutes"}, "map": {"Dumbbell_Bench_Press": "chest", "Incline_Dumbbell_Press": "chest", "Butterfly": "chest", "Triceps_Pushdown": "triceps", "Triceps_Overhead_Extension_with_Rope": "triceps", "Plank": "core", "Wide-Grip_Lat_Pulldown": "back", "Seated_Cable_Rows": "back", "One-Arm_Dumbbell_Row": "back", "Face_Pull": "back", "Dumbbell_Bicep_Curl": "biceps", "Hammer_Curls": "biceps", "Cable_Crunch": "core", "Leg_Press": "quads", "Goblet_Squat": "quads", "Romanian_Deadlift": "hams", "Seated_Leg_Curl": "hams", "Calf_Press": "calves", "Dumbbell_Shoulder_Press": "shoulders", "Side_Lateral_Raise": "shoulders", "Dumbbell_Flyes": "chest", "Incline_Dumbbell_Flyes": "chest", "Dumbbell_Floor_Press": "triceps", "Close-Grip_Dumbbell_Press": "triceps", "Straight-Arm_Dumbbell_Pullover": "chest", "Standing_Dumbbell_Triceps_Extension": "triceps", "Lying_Dumbbell_Tricep_Extension": "triceps", "Tricep_Dumbbell_Kickback": "triceps", "Pushups": "chest", "Incline_Push-Up": "chest", "Bench_Dips": "triceps", "Leverage_Chest_Press": "chest", "Cable_Crossover": "chest", "Bent_Over_Two-Dumbbell_Row": "back", "Dumbbell_Incline_Row": "back", "Dumbbell_Shrug": "back", "Reverse_Flyes": "back", "Incline_Dumbbell_Curl": "biceps", "Concentration_Curls": "biceps", "Leverage_Iso_Row": "back", "Machine_Bicep_Curl": "biceps", "Close-Grip_Front_Lat_Pulldown": "back", "Crunches": "core", "Flat_Bench_Lying_Leg_Raise": "core", "Russian_Twist": "core", "Dumbbell_Side_Bend": "core", "Dumbbell_Lunges": "quads", "Split_Squat_with_Dumbbells": "quads", "Dumbbell_Step_Ups": "quads", "Stiff-Legged_Dumbbell_Deadlift": "hams", "Standing_Dumbbell_Calf_Raise": "calves", "Single_Leg_Glute_Bridge": "glutes", "Plie_Dumbbell_Squat": "quads", "Dumbbell_Squat": "quads", "Arnold_Dumbbell_Press": "shoulders", "Front_Dumbbell_Raise": "shoulders", "Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench": "back", "Leg_Extensions": "quads", "Lying_Leg_Curls": "hams", "Leverage_Shoulder_Press": "shoulders", "Reverse_Machine_Flyes": "back"}, "day": {"A": [{"id": "Dumbbell_Bench_Press", "g": "chest", "n": 3}, {"id": "Incline_Dumbbell_Press", "g": "chest", "n": 2}, {"id": "Butterfly", "g": "chest", "n": 2}, {"id": "Triceps_Overhead_Extension_with_Rope", "g": "triceps", "n": 2}, {"id": "Triceps_Pushdown", "g": "triceps", "n": 2}, {"id": "Plank", "g": "core", "n": 3}], "B": [{"id": "Wide-Grip_Lat_Pulldown", "g": "back", "n": 3}, {"id": "Seated_Cable_Rows", "g": "back", "n": 2}, {"id": "One-Arm_Dumbbell_Row", "g": "back", "n": 2}, {"id": "Face_Pull", "g": "back", "n": 2}, {"id": "Dumbbell_Bicep_Curl", "g": "biceps", "n": 2}, {"id": "Hammer_Curls", "g": "biceps", "n": 2}, {"id": "Cable_Crunch", "g": "core", "n": 3}], "C": [{"id": "Leg_Press", "g": "quads", "n": 3}, {"id": "Goblet_Squat", "g": "quads", "n": 2}, {"id": "Romanian_Deadlift", "g": "hams", "n": 3}, {"id": "Seated_Leg_Curl", "g": "hams", "n": 2}, {"id": "Calf_Press", "g": "calves", "n": 3}, {"id": "Dumbbell_Shoulder_Press", "g": "shoulders", "n": 2}, {"id": "Side_Lateral_Raise", "g": "shoulders", "n": 3}, {"id": "Plank", "g": "core", "n": 3}]}, "ex": [{"e": "ex-A1", "id": "Dumbbell_Bench_Press", "n": "Dumbbell Bench Press", "g": ["chest"], "s": ["shoulders", "triceps"], "t": "3 × 8–12", "r": "90 sec", "d": "A", "o": 0}, {"e": "ex-A2", "id": "Incline_Dumbbell_Press", "n": "Incline Dumbbell Press", "g": ["chest"], "s": ["shoulders", "triceps"], "t": "2 × 8–12", "r": "90 sec", "d": "A", "o": 0}, {"e": "ex-A3", "id": "Butterfly", "n": "Pec Deck (Butterfly)", "g": ["chest"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "A", "o": 0}, {"e": "ex-A5", "id": "Triceps_Overhead_Extension_with_Rope", "n": "Overhead Rope Extension", "g": ["triceps"], "s": [], "t": "2 × 12", "r": "60 sec", "d": "A", "o": 0}, {"e": "ex-A4", "id": "Triceps_Pushdown", "n": "Triceps Pushdown", "g": ["triceps"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 0}, {"e": "ex-A6", "id": "Plank", "n": "Plank", "g": ["core"], "s": [], "t": "3 × 30–45 sec", "r": "45 sec", "d": "A", "o": 0}, {"e": "ex-B1", "id": "Wide-Grip_Lat_Pulldown", "n": "Lat Pulldown", "g": ["back"], "s": ["biceps", "back"], "t": "3 × 8–12", "r": "90 sec", "d": "B", "o": 0}, {"e": "ex-B2", "id": "Seated_Cable_Rows", "n": "Seated Cable Row", "g": ["back"], "s": ["back", "biceps"], "t": "2 × 8–12", "r": "90 sec", "d": "B", "o": 0}, {"e": "ex-B3", "id": "One-Arm_Dumbbell_Row", "n": "One-Arm Dumbbell Row", "g": ["back"], "s": ["back", "biceps"], "t": "2 × 10 (har haath)", "r": "60 sec", "d": "B", "o": 0}, {"e": "ex-B4", "id": "Face_Pull", "n": "Face Pull", "g": ["back"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "B", "o": 0}, {"e": "ex-B5", "id": "Dumbbell_Bicep_Curl", "n": "Dumbbell Curl", "g": ["biceps"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "B", "o": 0}, {"e": "ex-B6", "id": "Hammer_Curls", "n": "Hammer Curl", "g": ["biceps"], "s": [], "t": "2 × 12", "r": "60 sec", "d": "B", "o": 0}, {"e": "ex-B7", "id": "Cable_Crunch", "n": "Cable Crunch", "g": ["core"], "s": [], "t": "3 × 12–15", "r": "60 sec", "d": "B", "o": 0}, {"e": "ex-C1", "id": "Leg_Press", "n": "Leg Press", "g": ["quads"], "s": ["glutes", "hams", "calves"], "t": "3 × 10–12", "r": "2 min", "d": "C", "o": 0}, {"e": "ex-C2", "id": "Goblet_Squat", "n": "Goblet Squat", "g": ["quads"], "s": ["glutes", "hams", "calves"], "t": "2 × 10", "r": "90 sec", "d": "C", "o": 0}, {"e": "ex-C3", "id": "Romanian_Deadlift", "n": "Romanian Deadlift", "g": ["hams"], "s": ["glutes", "calves"], "t": "3 × 10", "r": "90 sec", "d": "C", "o": 0}, {"e": "ex-C4", "id": "Seated_Leg_Curl", "n": "Seated Leg Curl", "g": ["hams"], "s": [], "t": "2 × 12", "r": "60 sec", "d": "C", "o": 0}, {"e": "ex-C5", "id": "Calf_Press", "n": "Calf Press", "g": ["calves"], "s": [], "t": "3 × 15", "r": "45 sec", "d": "C", "o": 0}, {"e": "ex-C6", "id": "Dumbbell_Shoulder_Press", "n": "Dumbbell Shoulder Press", "g": ["shoulders"], "s": ["triceps"], "t": "2 × 8–12", "r": "90 sec", "d": "C", "o": 0}, {"e": "ex-C7", "id": "Side_Lateral_Raise", "n": "Side Lateral Raise", "g": ["shoulders"], "s": [], "t": "3 × 12–15", "r": "60 sec", "d": "C", "o": 0}, {"e": "ex-C8", "id": "Plank", "n": "Plank", "g": ["core"], "s": [], "t": "3 × 30–45 sec", "r": "45 sec", "d": "C", "o": 0}, {"e": "ex-AO1", "id": "Dumbbell_Flyes", "n": "Dumbbell Fly", "g": ["chest"], "s": ["shoulders"], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO2", "id": "Incline_Dumbbell_Flyes", "n": "Incline Dumbbell Fly", "g": ["chest"], "s": ["shoulders"], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO3", "id": "Dumbbell_Floor_Press", "n": "Dumbbell Floor Press", "g": ["triceps"], "s": ["chest", "shoulders"], "t": "2 × 8–12", "r": "90 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO4", "id": "Close-Grip_Dumbbell_Press", "n": "Close-Grip Dumbbell Press", "g": ["triceps"], "s": ["chest", "shoulders"], "t": "2 × 8–12", "r": "90 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO5", "id": "Straight-Arm_Dumbbell_Pullover", "n": "Dumbbell Pullover", "g": ["chest"], "s": ["back", "triceps"], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO6", "id": "Standing_Dumbbell_Triceps_Extension", "n": "Overhead Dumbbell Extension", "g": ["triceps"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO7", "id": "Lying_Dumbbell_Tricep_Extension", "n": "Lying Dumbbell Triceps Extension", "g": ["triceps"], "s": ["chest", "shoulders"], "t": "2 × 10–12", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO8", "id": "Tricep_Dumbbell_Kickback", "n": "Triceps Kickback", "g": ["triceps"], "s": [], "t": "2 × 12 (har haath)", "r": "60 sec", "d": "A", "o": 1, "q": "db"}, {"e": "ex-AO9", "id": "Pushups", "n": "Push-Up", "g": ["chest"], "s": ["shoulders", "triceps", "core"], "t": "2 × jitne saaf ho sakein", "r": "60 sec", "d": "A", "o": 1, "q": "bw"}, {"e": "ex-AO10", "id": "Incline_Push-Up", "n": "Incline Push-Up (aasaan)", "g": ["chest"], "s": ["shoulders", "triceps"], "t": "2 × 10–15", "r": "60 sec", "d": "A", "o": 1, "q": "bw"}, {"e": "ex-AO11", "id": "Bench_Dips", "n": "Bench Dips", "g": ["triceps"], "s": ["chest", "shoulders"], "t": "2 × 8–12", "r": "60 sec", "d": "A", "o": 1, "q": "bw"}, {"e": "ex-AO12", "id": "Leverage_Chest_Press", "n": "Chest Press Machine", "g": ["chest"], "s": ["shoulders", "triceps"], "t": "2 × 10–12", "r": "90 sec", "d": "A", "o": 1, "q": "mc"}, {"e": "ex-AO13", "id": "Cable_Crossover", "n": "Cable Crossover", "g": ["chest"], "s": ["shoulders"], "t": "2 × 12–15", "r": "60 sec", "d": "A", "o": 1, "q": "mc"}, {"e": "ex-BO1", "id": "Bent_Over_Two-Dumbbell_Row", "n": "Two-Dumbbell Bent-Over Row", "g": ["back"], "s": ["back", "biceps"], "t": "2 × 8–12", "r": "90 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO2", "id": "Dumbbell_Incline_Row", "n": "Chest-Supported Dumbbell Row", "g": ["back"], "s": ["back", "biceps"], "t": "2 × 10–12", "r": "90 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO3", "id": "Dumbbell_Shrug", "n": "Dumbbell Shrug", "g": ["back"], "s": [], "t": "3 × 12–15", "r": "60 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO4", "id": "Reverse_Flyes", "n": "Reverse Fly (rear delt)", "g": ["back"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO5", "id": "Incline_Dumbbell_Curl", "n": "Incline Dumbbell Curl", "g": ["biceps"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO6", "id": "Concentration_Curls", "n": "Concentration Curl", "g": ["biceps"], "s": [], "t": "2 × 10–12 (har haath)", "r": "60 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-BO7", "id": "Leverage_Iso_Row", "n": "Row Machine (chest-supported)", "g": ["back"], "s": ["biceps", "back"], "t": "2 × 10–12", "r": "90 sec", "d": "B", "o": 1, "q": "mc"}, {"e": "ex-BO8", "id": "Machine_Bicep_Curl", "n": "Biceps Curl Machine", "g": ["biceps"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "B", "o": 1, "q": "mc"}, {"e": "ex-BO9", "id": "Close-Grip_Front_Lat_Pulldown", "n": "Close-Grip Lat Pulldown", "g": ["back"], "s": ["biceps", "back"], "t": "2 × 10–12", "r": "90 sec", "d": "B", "o": 1, "q": "mc"}, {"e": "ex-BO10", "id": "Crunches", "n": "Crunch", "g": ["core"], "s": [], "t": "2 × 15–20", "r": "45 sec", "d": "B", "o": 1, "q": "bw"}, {"e": "ex-BO11", "id": "Flat_Bench_Lying_Leg_Raise", "n": "Lying Leg Raise", "g": ["core"], "s": [], "t": "2 × 10–15", "r": "60 sec", "d": "B", "o": 1, "q": "bw"}, {"e": "ex-BO12", "id": "Russian_Twist", "n": "Russian Twist", "g": ["core"], "s": [], "t": "2 × 20 (10 har taraf)", "r": "60 sec", "d": "B", "o": 1, "q": "bw"}, {"e": "ex-BO13", "id": "Dumbbell_Side_Bend", "n": "Dumbbell Side Bend", "g": ["core"], "s": ["core"], "t": "2 × 12 (har taraf)", "r": "60 sec", "d": "B", "o": 1, "q": "db"}, {"e": "ex-CO1", "id": "Dumbbell_Lunges", "n": "Dumbbell Lunges", "g": ["quads"], "s": ["glutes", "hams", "calves"], "t": "2 × 8 (har pair)", "r": "60 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO2", "id": "Split_Squat_with_Dumbbells", "n": "Dumbbell Split Squat", "g": ["quads"], "s": ["glutes", "hams"], "t": "2 × 8–10 (har pair)", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO3", "id": "Dumbbell_Step_Ups", "n": "Dumbbell Step-Up", "g": ["quads"], "s": ["glutes", "hams", "calves"], "t": "2 × 8–10 (har pair)", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO4", "id": "Stiff-Legged_Dumbbell_Deadlift", "n": "Stiff-Leg Dumbbell Deadlift", "g": ["hams"], "s": ["glutes"], "t": "2 × 10", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO5", "id": "Standing_Dumbbell_Calf_Raise", "n": "Dumbbell Calf Raise", "g": ["calves"], "s": [], "t": "3 × 15", "r": "45 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO6", "id": "Single_Leg_Glute_Bridge", "n": "Single-Leg Glute Bridge", "g": ["glutes"], "s": ["hams"], "t": "2 × 10 (har pair)", "r": "60 sec", "d": "C", "o": 1, "q": "bw"}, {"e": "ex-CO7", "id": "Plie_Dumbbell_Squat", "n": "Plié Dumbbell Squat", "g": ["quads"], "s": ["glutes", "hams"], "t": "2 × 10–12", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO8", "id": "Dumbbell_Squat", "n": "Dumbbell Squat", "g": ["quads"], "s": ["glutes", "hams", "calves"], "t": "2 × 10", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO9", "id": "Arnold_Dumbbell_Press", "n": "Arnold Press", "g": ["shoulders"], "s": ["triceps"], "t": "2 × 8–12", "r": "90 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO10", "id": "Front_Dumbbell_Raise", "n": "Front Dumbbell Raise", "g": ["shoulders"], "s": [], "t": "2 × 10–12", "r": "60 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO11", "id": "Bent_Over_Dumbbell_Rear_Delt_Raise_With_Head_On_Bench", "n": "Rear Delt Raise (sahare ke saath)", "g": ["back"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "C", "o": 1, "q": "db"}, {"e": "ex-CO12", "id": "Leg_Extensions", "n": "Leg Extension Machine", "g": ["quads"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "C", "o": 1, "q": "mc"}, {"e": "ex-CO13", "id": "Lying_Leg_Curls", "n": "Lying Leg Curl Machine", "g": ["hams"], "s": [], "t": "2 × 12", "r": "60 sec", "d": "C", "o": 1, "q": "mc"}, {"e": "ex-CO14", "id": "Leverage_Shoulder_Press", "n": "Shoulder Press Machine", "g": ["shoulders"], "s": ["triceps"], "t": "2 × 10–12", "r": "90 sec", "d": "C", "o": 1, "q": "mc"}, {"e": "ex-CO15", "id": "Reverse_Machine_Flyes", "n": "Reverse Pec Deck", "g": ["back"], "s": [], "t": "2 × 12–15", "r": "60 sec", "d": "C", "o": 1, "q": "mc"}]}</script>

<?= $bootTag ?>
<script src="js/i18n.js?v=32"></script>
<script src="js/sync.js?v=32"></script>
<script src="js/app.js?v=32"></script>
<script src="js/bodymap.js?v=32"></script>
<script src="js/prep.js?v=32"></script>
<script src="js/track.js?v=32"></script>
<script src="js/workout.js?v=32"></script>
<script src="js/cardio.js?v=32"></script>
<script src="js/dash.js?v=32"></script>
<script src="js/check.js?v=32"></script>
<script src="js/menu.js?v=32"></script>
<script src="js/extra.js?v=32"></script>
<script src="js/library.js?v=32"></script>
<script src="js/best.js?v=32"></script>
<script src="js/ppl.js?v=32"></script>
</body>
</html>
