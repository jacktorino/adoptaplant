<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Plant Registry — Adopt a Plant Program</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

<style>
  :root{
    --bg:#F6F3EC;
    --paper:#FBFAF6;
    --primary:#2F6B4F;
    --primary-dark:#234F3B;
    --sage:#6E8F5C;
    --light-green:#E2EBDD;
    --text:#223529;
    --muted:#65736B;
    --border:#E4E0D2;
  }

  html{scroll-behavior:smooth;}
  html,body{background:var(--bg); overflow-x:hidden;}
  .font-display{font-family:'Fraunces',serif;}
  .font-body{font-family:'Inter',sans-serif;}
  .font-tag{font-family:'IBM Plex Mono',monospace;}
  ::selection{background:#CFE3D6;}
  [data-lucide]{display:inline-block;}

  /* ---------- paper texture ---------- */
  .paper-grain{
    background-image: radial-gradient(circle at 1px 1px, rgba(34,53,41,0.035) 1px, transparent 0);
    background-size: 22px 22px;
  }

  /* ---------- scroll reveal ---------- */
  .reveal{opacity:0; transform:translateY(28px); transition:opacity .9s cubic-bezier(.16,.8,.28,1), transform .9s cubic-bezier(.16,.8,.28,1);}
  .reveal.is-visible{opacity:1; transform:translateY(0);}
  .reveal-delay-1{transition-delay:.08s;}
  .reveal-delay-2{transition-delay:.16s;}
  .reveal-delay-3{transition-delay:.24s;}
  .reveal-delay-4{transition-delay:.32s;}

  /* ---------- floating leaves ---------- */
  .leaf-float{animation: sway 9s ease-in-out infinite; transform-origin:center;}
  .leaf-float-slow{animation-duration:13s;}
  .leaf-float-slower{animation-duration:17s;}
  @keyframes sway{
    0%{transform: translateY(0) rotate(-3deg);}
    50%{transform: translateY(-14px) rotate(3deg);}
    100%{transform: translateY(0) rotate(-3deg);}
  }

  /* ---------- nav ---------- */
  #site-nav{transition: box-shadow .4s ease, padding .4s ease, background-color .4s ease, color .4s ease;}
  #site-nav .nav-link, #site-nav .nav-word, #site-nav .nav-tag{transition: color .4s ease;}
  #site-nav:not(.nav-scrolled){color:#F6F3EC;}
  #site-nav:not(.nav-scrolled) .nav-link{color:rgba(246,243,236,.88);}
  #site-nav:not(.nav-scrolled) .nav-link:hover{color:#ffffff;}
  #site-nav:not(.nav-scrolled) .nav-tag{color:#BFD8C4;}
  #site-nav:not(.nav-scrolled) .nav-badge{background-color:rgba(255,255,255,.14); border-color:rgba(255,255,255,.22);}
  #site-nav:not(.nav-scrolled) .hamburger-line{background-color:#F6F3EC;}
  #site-nav.nav-scrolled{
    box-shadow: 0 8px 30px -18px rgba(34,53,41,.35);
    padding-top:.6rem; padding-bottom:.6rem;
    background-color: rgba(246,243,236,.86);
    backdrop-filter: blur(10px);
  }

  /* ---------- buttons ---------- */
  .btn-primary{transition: transform .25s ease, box-shadow .25s ease, background-color .25s ease;}
  .btn-primary:hover{transform: translateY(-2px); box-shadow: 0 16px 34px -14px rgba(47,107,79,.55);}
  .btn-primary:active{transform: translateY(0px) scale(.98);}

  .btn-secondary{transition: transform .25s ease, border-color .25s ease, background-color .25s ease;}
  .btn-secondary:hover{transform: translateY(-2px); border-color: var(--primary); background-color: rgba(47,107,79,.05);}
  .btn-secondary:active{transform: translateY(0) scale(.98);}

  a:focus-visible, button:focus-visible, [tabindex]:focus-visible{
    outline: 2px solid var(--primary);
    outline-offset: 3px;
    border-radius: 6px;
  }

  /* ---------- plant card ---------- */
  .plant-card{transition: transform .45s cubic-bezier(.16,.8,.28,1), box-shadow .45s ease, border-color .35s ease;}
  .plant-card:hover, .plant-card:focus-within{
    transform: translateY(-7px);
    box-shadow: 0 30px 60px -30px rgba(34,53,41,.35), 0 0 0 1px rgba(47,107,79,.08);
    border-color: #B9C9AD;
  }
  .plant-card .plant-img{transition: transform .7s cubic-bezier(.16,.8,.28,1);}
  .plant-card:hover .plant-img, .plant-card:focus-within .plant-img{transform: scale(1.06);}
  .plant-card .card-arrow{transition: transform .35s ease;}
  .plant-card:hover .card-arrow, .plant-card:focus-within .card-arrow{transform: translateX(5px);}
  .plant-card .card-leaf{transition: transform .5s ease;}
  .plant-card:hover .card-leaf, .plant-card:focus-within .card-leaf{transform: rotate(18deg) translateY(-2px);}

  /* ---------- status pill ---------- */
  .status-dot{width:6px;height:6px;border-radius:9999px;}

  /* ---------- process line ---------- */
  .process-line-fill{transform-origin: top; transform: scaleY(0); transition: transform 1.4s cubic-bezier(.16,.8,.28,1);}
  .process-line-fill.filled{transform: scaleY(1);}
  .process-line-h-fill{transform-origin: left; transform: scaleX(0); transition: transform 1.4s cubic-bezier(.16,.8,.28,1);}
  .process-line-h-fill.filled{transform: scaleX(1);}

  /* ---------- modal ---------- */
  .modal-overlay{transition: opacity .3s ease;}
  .modal-panel{transition: transform .35s cubic-bezier(.16,.8,.28,1), opacity .35s ease;}

  /* ---------- scanner ---------- */
  .scan-line{animation: scanmove 2.2s ease-in-out infinite;}
  @keyframes scanmove{
    0%{ top: 8%; opacity:.2;}
    50%{ top: 90%; opacity:1;}
    100%{ top: 8%; opacity:.2;}
  }

  /* ---------- campus map pin pulse ---------- */
  .pin-ring{animation: ringpulse 2.4s ease-out infinite;}
  @keyframes ringpulse{
    0%{ transform: scale(.6); opacity:.6;}
    100%{ transform: scale(2.1); opacity:0;}
  }

  /* ---------- hamburger ---------- */
  .hamburger-line{transition: transform .35s ease, opacity .25s ease;}
  #mobile-menu{transition: max-height .45s cubic-bezier(.16,.8,.28,1), opacity .35s ease;}

  /* scrollbar for horizontal chip rows */
  .no-scrollbar::-webkit-scrollbar{display:none;}
  .no-scrollbar{-ms-overflow-style:none; scrollbar-width:none;}

  /* ---------- ambient background greenery (fixed, decorative) ---------- */
  .leaf-float{transform-box: fill-box;} /* lets .leaf-float sway correctly on inner SVG <g> clusters too */

  #bg-greenery{ z-index: 3; }
  #bg-greenery svg{ display:block; }
  .vine-stem{ opacity: .5; }
  .vine-trunk{
    animation: vineSway 15s ease-in-out infinite;
    transform-box: fill-box;
    transform-origin: bottom center;
  }
  .vine-trunk-rev{
    animation: vineSwayRev 17s ease-in-out infinite;
    transform-box: fill-box;
    transform-origin: bottom center;
  }
  @keyframes vineSway{
    0%{ transform: rotate(-1.4deg); }
    50%{ transform: rotate(1.4deg); }
    100%{ transform: rotate(-1.4deg); }
  }
  @keyframes vineSwayRev{
    0%{ transform: rotate(1.4deg); }
    50%{ transform: rotate(-1.4deg); }
    100%{ transform: rotate(1.4deg); }
  }

  /* ---------- glass / clear surfaces ---------- */
  .glass-surface{
    background-color: rgba(251,250,246,.55);
    backdrop-filter: blur(14px) saturate(1.1);
    -webkit-backdrop-filter: blur(14px) saturate(1.1);
    border: 1px solid rgba(255,255,255,.55);
  }
  .glass-surface-strong{
    background-color: rgba(251,250,246,.82);
    backdrop-filter: blur(18px) saturate(1.1);
    -webkit-backdrop-filter: blur(18px) saturate(1.1);
    border: 1px solid rgba(255,255,255,.6);
  }
  .glass-tint-dark{
    background-color: rgba(47,107,79,.86);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
  }

  @media (prefers-reduced-motion: reduce){
    html{scroll-behavior:auto;}
    .leaf-float, .leaf-float-slow, .leaf-float-slower, .scan-line, .pin-ring, .vine-trunk, .vine-trunk-rev{animation: none !important;}
    .reveal{opacity:1 !important; transform:none !important; transition:none !important;}
    .plant-card, .plant-card .plant-img, .plant-card .card-arrow, .plant-card .card-leaf{transition:none !important;}
    .process-line-fill, .process-line-h-fill{transition:none !important;}
  }
</style>
</head>

<body class="font-body text-[#223529] antialiased">

<!-- ============================================================
     AMBIENT BACKGROUND GREENERY
     Fixed vines climbing the left/right edges of the viewport,
     visible behind every section as you scroll. Sways gently and
     stays clear of the centered content column. Purely decorative.
============================================================= -->
<div id="bg-greenery" class="hidden sm:block fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
  <svg class="vine-trunk absolute -left-10 top-0 h-full w-[90px] lg:w-[130px] opacity-[0.4]" viewBox="0 0 140 900" preserveAspectRatio="xMinYMin slice" fill="none">
    <path class="vine-stem" d="M28 -20C48 40 6 100 30 170C54 240 8 300 32 380C56 450 10 520 34 600C58 670 14 740 30 900" stroke="#6E8F5C" stroke-width="2.2" stroke-linecap="round"/>
    <g class="leaf-float" transform="translate(14,60) scale(1.1)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#6E8F5C" opacity="0.75"/></g>
    <g class="leaf-float leaf-float-slow" transform="translate(2,190) scale(0.85) rotate(-8)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#2F6B4F" opacity="0.7"/></g>
    <g class="leaf-float leaf-float-slower" transform="translate(20,320) scale(1.25) rotate(10)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#8FAE85" opacity="0.7"/></g>
    <g class="leaf-float leaf-float-slow" transform="translate(4,440) scale(0.95) rotate(-14)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#6E8F5C" opacity="0.75"/></g>
    <g class="leaf-float" transform="translate(18,570) scale(1.1) rotate(6)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#2F6B4F" opacity="0.65"/></g>
    <g class="leaf-float leaf-float-slower" transform="translate(6,700) scale(0.9) rotate(-6)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#8FAE85" opacity="0.7"/></g>
    <g class="leaf-float leaf-float-slow" transform="translate(16,820) scale(1) rotate(12)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#6E8F5C" opacity="0.7"/></g>
  </svg>
  <svg class="vine-trunk-rev absolute -right-10 top-0 h-full w-[90px] lg:w-[130px] opacity-[0.35]" viewBox="0 0 140 900" preserveAspectRatio="xMaxYMin slice" fill="none">
    <path class="vine-stem" d="M112 -20C92 50 132 110 108 180C84 250 128 310 106 390C84 460 128 530 104 610C82 680 124 750 108 900" stroke="#2F6B4F" stroke-width="2.2" stroke-linecap="round"/>
    <g class="leaf-float leaf-float-slow" transform="translate(100,50) scale(1) rotate(8)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#2F6B4F" opacity="0.7"/></g>
    <g class="leaf-float leaf-float-slower" transform="translate(88,180) scale(1.15) rotate(-10)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#6E8F5C" opacity="0.7"/></g>
    <g class="leaf-float" transform="translate(102,310) scale(0.9) rotate(4)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#8FAE85" opacity="0.7"/></g>
    <g class="leaf-float leaf-float-slow" transform="translate(90,440) scale(1.1) rotate(-6)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#2F6B4F" opacity="0.65"/></g>
    <g class="leaf-float leaf-float-slower" transform="translate(104,570) scale(0.95) rotate(12)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#6E8F5C" opacity="0.7"/></g>
    <g class="leaf-float" transform="translate(92,700) scale(1.05) rotate(-8)"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" fill="#8FAE85" opacity="0.65"/></g>
  </svg>
</div>

<!-- ============================================================
     SKIP LINK
============================================================= -->
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[999] focus:bg-white focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg font-body text-sm text-[#2F6B4F]">Skip to content</a>

<!-- ============================================================
     HEADER / NAVIGATION
============================================================= -->
<header id="site-nav" class="fixed top-0 left-0 right-0 z-50 px-5 md:px-10 py-4">
  <div class="max-w-6xl mx-auto flex items-center justify-between">

    <a href="#main-content" class="flex items-center gap-2.5 group">
      <span class="nav-badge w-9 h-9 rounded-full bg-[#E2EBDD] border border-transparent flex items-center justify-center shrink-0 group-hover:bg-[#d6e4cd] transition-colors">
        <i data-lucide="leaf" style="width:18px;height:18px;color:#2F6B4F"></i>
      </span>
      <span class="flex flex-col leading-none">
        <span class="nav-word font-display text-[15px] text-[#223529]">Campus Plant Registry</span>
        <span class="nav-tag font-tag text-[9px] tracking-[0.16em] uppercase text-[#8FAE85]">University Campus</span>
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-9" aria-label="Primary">
      <a href="#registry" class="nav-link font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F] transition-colors">Explore Plants</a>
      <a href="#how-it-works" class="nav-link font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F] transition-colors">How It Works</a>
      <a href="#about" class="nav-link font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F] transition-colors">About</a>
    </nav>

    <button id="menu-toggle" class="md:hidden relative w-9 h-9 flex flex-col items-center justify-center gap-[5px]" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
      <span class="hamburger-line block w-5 h-[1.5px] bg-[#223529]"></span>
      <span class="hamburger-line block w-5 h-[1.5px] bg-[#223529]"></span>
      <span class="hamburger-line block w-5 h-[1.5px] bg-[#223529]"></span>
    </button>
  </div>

  <div id="mobile-menu" class="md:hidden max-h-0 opacity-0 overflow-hidden">
    <nav class="max-w-6xl mx-auto mt-4 pb-2 flex flex-col gap-1 border-t border-[#E4E0D2] pt-4" aria-label="Mobile">
      <a href="#registry" class="font-body text-[15px] text-[#3A473F] py-2.5 px-1">Explore Plants</a>
      <a href="#how-it-works" class="font-body text-[15px] text-[#3A473F] py-2.5 px-1">How It Works</a>
      <a href="#about" class="font-body text-[15px] text-[#3A473F] py-2.5 px-1">About</a>
     
    </nav>
  </div>
</header>

<main id="main-content">

<!-- ============================================================
     HERO — full-bleed foliage backdrop with a single glass panel
============================================================= -->
<section class="relative min-h-[100svh] flex items-center px-4 md:px-8 py-6 md:py-10 overflow-hidden">

  <!-- photographic-style foliage backdrop, fills the entire viewport edge to edge -->
  <div class="absolute inset-0 z-0 bg-[#0F1E15]" aria-hidden="true">
    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1600 1000" preserveAspectRatio="xMidYMid slice">
      <defs>
        <radialGradient id="heroGlow" cx="50%" cy="38%" r="75%">
          <stop offset="0%" stop-color="#3E6E52"/>
          <stop offset="55%" stop-color="#1D3A2A"/>
          <stop offset="100%" stop-color="#0B1810"/>
        </radialGradient>
        <linearGradient id="leafA" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stop-color="#5C8A63"/>
          <stop offset="100%" stop-color="#213F2C"/>
        </linearGradient>
        <linearGradient id="leafB" x1="0" y1="1" x2="1" y2="0">
          <stop offset="0%" stop-color="#123222"/>
          <stop offset="100%" stop-color="#3C6B4A"/>
        </linearGradient>
        <linearGradient id="leafC" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#7FA274"/>
          <stop offset="100%" stop-color="#2C4E37"/>
        </linearGradient>
        <filter id="softBlur" x="-40%" y="-40%" width="180%" height="180%">
          <feGaussianBlur stdDeviation="18"/>
        </filter>
        <filter id="softBlurLg" x="-60%" y="-60%" width="220%" height="220%">
          <feGaussianBlur stdDeviation="34"/>
        </filter>
      </defs>

      <rect width="1600" height="1000" fill="url(#heroGlow)"/>

      <!-- soft, out-of-focus leaf masses (background depth) -->
      <g filter="url(#softBlurLg)" opacity="0.85">
        <ellipse cx="140" cy="150" rx="260" ry="190" fill="url(#leafA)" transform="rotate(-18 140 150)"/>
        <ellipse cx="220" cy="620" rx="230" ry="170" fill="url(#leafB)" transform="rotate(12 220 620)"/>
        <ellipse cx="1460" cy="180" rx="280" ry="200" fill="url(#leafB)" transform="rotate(24 1460 180)"/>
        <ellipse cx="1500" cy="760" rx="260" ry="210" fill="url(#leafC)" transform="rotate(-10 1500 760)"/>
        <ellipse cx="800" cy="60" rx="300" ry="120" fill="url(#leafA)" transform="rotate(4 800 60)"/>
      </g>

      <!-- mid-depth leaf clusters, a touch sharper -->
      <g filter="url(#softBlur)" opacity="0.9" class="leaf-float leaf-float-slower">
        <path d="M70 260C170 210 260 270 300 380C330 465 260 520 170 500C90 482 20 330 70 260Z" fill="url(#leafA)"/>
        <path d="M60 700C150 660 230 710 260 800C285 872 220 915 145 895C75 877 15 760 60 700Z" fill="url(#leafC)"/>
      </g>
      <g filter="url(#softBlur)" opacity="0.9" class="leaf-float leaf-float-slow">
        <path d="M1530 60C1440 30 1360 90 1340 190C1322 275 1390 330 1470 305C1545 282 1600 140 1530 60Z" fill="url(#leafB)"/>
        <path d="M1560 560C1470 520 1390 580 1370 680C1352 765 1420 818 1500 793C1575 770 1630 640 1560 560Z" fill="url(#leafA)"/>
      </g>

      <!-- vignette so the glass panel keeps contrast -->
      <ellipse cx="800" cy="470" rx="720" ry="430" fill="#0B1710" opacity="0.28"/>
    </svg>

    <!-- crisp foreground leaves for depth-of-field pop, upper-left corner -->
    <svg class="leaf-float absolute -top-6 left-4 md:left-10 opacity-90" width="150" height="150" viewBox="0 0 46 46" fill="none">
      <path d="M23 2C33 9 43 15 43 27C43 37 34 44 23 44C12 44 3 37 3 27C3 15 13 9 23 2Z" fill="#4C7C57"/>
      <path d="M23 8V40" stroke="#1D3A2A" stroke-width="1"/>
    </svg>
    <svg class="leaf-float leaf-float-slow absolute top-[40%] -left-8 opacity-80 hidden md:block" width="120" height="120" viewBox="0 0 46 46" fill="none">
      <path d="M23 2C33 9 43 15 43 27C43 37 34 44 23 44C12 44 3 37 3 27C3 15 13 9 23 2Z" fill="#3A6248"/>
    </svg>
  </div>

  <!-- glass panel -->
  <div class="relative z-10 w-full max-w-[1400px] mx-auto">
    <div class="relative glass-tint-dark rounded-[32px] md:rounded-[40px] border border-white/10 shadow-[0_60px_120px_-50px_rgba(6,15,10,.75)] px-6 sm:px-10 md:px-16 pt-8 md:pt-10 pb-16 md:pb-24 overflow-hidden">

      <!-- panel-local nav row (mirrors the fixed header for the first viewport) -->
      <div class="relative z-20 flex items-center justify-between mb-16 md:mb-24">
        <nav class="hidden md:flex items-center gap-9" aria-label="Hero">
          <a href="#registry" class="font-body text-[13.5px] font-medium text-white/85 hover:text-white transition-colors">Plant Registry</a>
          <a href="#how-it-works" class="font-body text-[13.5px] font-medium text-white/85 hover:text-white transition-colors">How It Works</a>
          <a href="#about" class="font-body text-[13.5px] font-medium text-white/85 hover:text-white transition-colors">About</a>
          <a href="#adopt" class="font-body text-[13.5px] font-medium text-white/85 hover:text-white transition-colors">Contact</a>
        </nav>
      </div>

      <div class="relative z-20 grid lg:grid-cols-[1.05fr_.95fr] gap-10 items-end">
        <div class="max-w-xl">
          <p class="font-tag text-[10px] tracking-[0.24em] uppercase text-[#BFE0C8]/90 mb-5">Est. 2026 · University of the Visayas</p>

          <h1 class="font-display font-semibold text-white leading-[1.03] text-[42px] sm:text-[56px] md:text-[64px]">
            Explore the stories rooted across our campus
          </h1>

          <p class="font-body text-[15.5px] md:text-[16.5px] leading-relaxed text-[#DDE9DF]/90 mt-6 max-w-md">
            Every plant on campus carries a QR tag and a story. Scan one to meet it, learn who cares for it, and see where it grows.
          </p>

          <div class="flex flex-col sm:flex-row gap-3 mt-9">
            <button id="open-scanner" class="btn-primary inline-flex items-center justify-center gap-2.5 bg-white text-[#1C3E2E] font-semibold text-[14.5px] px-7 py-4 rounded-full shadow-[0_16px_34px_-14px_rgba(0,0,0,.45)]">
              <i data-lucide="qr-code" style="width:18px;height:18px"></i>
              Scan a Plant QR
            </button>
            <a href="#registry" class="btn-secondary inline-flex items-center justify-center gap-2 border border-white/30 text-white font-medium text-[14.5px] px-7 py-4 rounded-full">
              Explore the Registry
              <i data-lucide="arrow-right" style="width:16px;height:16px"></i>
            </a>
          </div>

          <div class="flex items-center gap-6 mt-11 font-tag text-[10px] tracking-[0.1em] uppercase text-[#BFE0C8]/80">
            <span class="flex items-center gap-1.5"><i data-lucide="sprout" style="width:13px;height:13px"></i>0 registered</span>
            <span class="flex items-center gap-1.5"><i data-lucide="users" style="width:13px;height:13px"></i>0 caretakers</span>
          </div>
        </div>

        <!-- signature element: a specimen branch breaking past the panel's edge -->
        <div class="relative hidden lg:block h-[420px]">
          <svg class="absolute -right-16 xl:-right-24 -top-4 h-[520px] w-auto max-w-none drop-shadow-[0_30px_50px_rgba(0,0,0,.45)]" viewBox="0 0 360 640" fill="none">
            <defs>
              <linearGradient id="leafA" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#5C8A63"/>
                <stop offset="100%" stop-color="#213F2C"/>
              </linearGradient>
              <linearGradient id="leafB" x1="0" y1="1" x2="1" y2="0">
                <stop offset="0%" stop-color="#123222"/>
                <stop offset="100%" stop-color="#3C6B4A"/>
              </linearGradient>
              <linearGradient id="leafC" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#7FA274"/>
                <stop offset="100%" stop-color="#2C4E37"/>
              </linearGradient>
            </defs>
            <path d="M330 10C300 90 250 140 260 220C270 300 200 340 210 420C220 495 150 540 160 620" stroke="#1C3A28" stroke-width="6" stroke-linecap="round"/>
            <g transform="translate(258,40) rotate(18)"><path d="M0 0C40 -10 78 14 84 56C90 96 58 124 20 116C-16 108 -38 26 0 0Z" fill="url(#leafC)"/></g>
            <g transform="translate(200,150) rotate(-12)"><path d="M0 0C44 -12 86 12 92 58C99 102 64 132 22 122C-16 113 -40 24 0 0Z" fill="url(#leafA)"/></g>
            <g transform="translate(270,190) rotate(30)"><path d="M0 0C36 -8 70 12 76 50C82 87 52 112 18 104C-14 96 -34 22 0 0Z" fill="url(#leafB)"/></g>
            <g transform="translate(190,320) rotate(-20)"><path d="M0 0C42 -11 82 12 88 55C95 97 61 126 21 117C-15 108 -38 24 0 0Z" fill="url(#leafC)"/></g>
            <g transform="translate(250,370) rotate(22)"><path d="M0 0C34 -8 66 11 72 48C78 83 50 106 18 99C-12 92 -32 20 0 0Z" fill="url(#leafA)"/></g>
            <g transform="translate(150,470) rotate(-8)"><path d="M0 0C40 -10 78 13 84 54C90 93 58 120 20 112C-16 104 -37 24 0 0Z" fill="url(#leafB)"/></g>
            <g transform="translate(210,540) rotate(16)"><path d="M0 0C32 -7 62 10 68 45C74 78 47 100 17 93C-11 87 -30 19 0 0Z" fill="url(#leafC)"/></g>
          </svg>

          <div class="absolute left-0 bottom-2 glass-surface-strong rounded-2xl px-5 py-4 max-w-[210px]">
            <span class="font-tag text-[9px] tracking-[0.16em] uppercase text-[#4E7A5B]">Specimen No. 014</span>
            <p class="font-display text-[17px] text-[#223529] mt-1.5">Great Bougainvillea</p>
            <p class="font-tag text-[10px] tracking-wide uppercase text-[#8A9587] mt-1">CAS · Healthy</p>
          </div>
        </div>
      </div>
    </div>

    <p class="mt-4 text-center font-tag text-[9px] tracking-[0.18em] uppercase text-[#7C8A80] md:hidden">Scroll to explore the registry</p>
  </div>
</section>

<!-- ============================================================
     SECTION 1 — THE PLANT REGISTRY
============================================================= -->
<section id="registry" class="px-5 md:px-10 py-24 md:py-32">
  <div class="max-w-6xl mx-auto">

    <div class="reveal max-w-xl mb-14">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">The Registry</p>
      <h2 class="font-display text-[36px] md:text-[46px] text-[#223529] leading-tight">A Living Registry of Our Campus</h2>
      <p class="font-display italic text-[19px] text-[#6E8F5C] mt-3">Every plant has a story.</p>
      <p class="font-body text-[15px] leading-relaxed text-[#65736B] mt-4">
        Each entry holds a plant's identity: its common and scientific name, uses, campus location, assigned caretaker, and adoption status — all attached to a physical QR tag in the ground.
      </p>
    </div>

    <div id="registry-status" class="font-tag text-[11px] tracking-wide uppercase text-[#8A9587] mb-6">Loading registry…</div>
    <div id="plant-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5"></div>

    <div class="reveal mt-10 text-center">
      <a href="#adopt" class="inline-flex items-center gap-2 font-body text-[14px] text-[#2F6B4F] font-medium hover:gap-3 transition-all">
        View the full registry <i data-lucide="arrow-right" style="width:15px;height:15px"></i>
      </a>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 2 — HOW IT WORKS
============================================================= -->
<section id="how-it-works" class="relative px-5 md:px-10 py-24 md:py-32 bg-[#EFEDE3]/90 backdrop-blur-sm">
  <div class="max-w-5xl mx-auto">

    <div class="reveal max-w-lg mb-16">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">The Process</p>
      <h2 class="font-display text-[36px] md:text-[44px] text-[#223529] leading-tight">From tag to story, in four steps</h2>
    </div>

    <div id="process-steps" class="relative">
      <!-- vertical line (mobile) -->
      <div class="md:hidden absolute left-[19px] top-2 bottom-2 w-px bg-[#D8D3C2]">
        <div class="process-line-fill w-full h-full bg-[#2F6B4F]"></div>
      </div>
      <!-- horizontal line (desktop) -->
      <div class="hidden md:block absolute left-0 right-0 top-[19px] h-px bg-[#D8D3C2]">
        <div class="process-line-h-fill w-full h-full bg-[#2F6B4F]"></div>
      </div>

      <div class="grid md:grid-cols-4 gap-10 md:gap-6">
        <div class="reveal relative pl-14 md:pl-0">
          <div class="md:mb-8 absolute md:relative left-0 top-0 w-10 h-10 rounded-full bg-[#F6F3EC] border border-[#2F6B4F] flex items-center justify-center font-tag text-[12px] text-[#2F6B4F]">01</div>
          <h3 class="font-display text-xl text-[#223529] mt-0 md:mt-0">Scan</h3>
          <p class="font-body text-[13.5px] leading-relaxed text-[#65736B] mt-2">Scan the QR tag attached to a campus plant with your phone's camera.</p>
        </div>
        <div class="reveal reveal-delay-1 relative pl-14 md:pl-0">
          <div class="md:mb-8 absolute md:relative left-0 top-0 w-10 h-10 rounded-full bg-[#F6F3EC] border border-[#2F6B4F] flex items-center justify-center font-tag text-[12px] text-[#2F6B4F]">02</div>
          <h3 class="font-display text-xl text-[#223529]">Discover</h3>
          <p class="font-body text-[13.5px] leading-relaxed text-[#65736B] mt-2">Learn the plant's identity, story, uses, and exact location on campus.</p>
        </div>
        <div class="reveal reveal-delay-2 relative pl-14 md:pl-0">
          <div class="md:mb-8 absolute md:relative left-0 top-0 w-10 h-10 rounded-full bg-[#F6F3EC] border border-[#2F6B4F] flex items-center justify-center font-tag text-[12px] text-[#2F6B4F]">03</div>
          <h3 class="font-display text-xl text-[#223529]">Connect</h3>
          <p class="font-body text-[13.5px] leading-relaxed text-[#65736B] mt-2">See who cares for the plant and discover its role on campus.</p>
        </div>
        <div class="reveal reveal-delay-3 relative pl-14 md:pl-0">
          <div class="md:mb-8 absolute md:relative left-0 top-0 w-10 h-10 rounded-full bg-[#F6F3EC] border border-[#2F6B4F] flex items-center justify-center font-tag text-[12px] text-[#2F6B4F]">04</div>
          <h3 class="font-display text-xl text-[#223529]">Care</h3>
          <p class="font-body text-[13.5px] leading-relaxed text-[#65736B] mt-2">Help build a greener, more connected campus community.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 3 — DISCOVER THE CAMPUS
============================================================= -->
<section id="campus" class="px-5 md:px-10 py-24 md:py-32">
  <div class="max-w-6xl mx-auto grid lg:grid-cols-[1fr_1.1fr] gap-14 items-start">

    <div class="reveal">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">Explore</p>
      <h2 class="font-display text-[34px] md:text-[42px] text-[#223529] leading-tight">Explore Plants Across Campus</h2>
      <p class="font-body text-[15px] leading-relaxed text-[#65736B] mt-4 max-w-md">
        Tap a location on the map to see how many plants are registered there and browse a few examples.
      </p>

      <div id="location-detail" class="mt-8 glass-surface rounded-2xl p-6 min-h-[180px]">
        <p class="font-tag text-[9px] tracking-[0.16em] uppercase text-[#8FAE85]">Select a location</p>
        <p class="font-display text-xl text-[#223529] mt-2">Tap a pin on the map</p>
        <p class="font-body text-[13.5px] text-[#65736B] mt-2 leading-relaxed">Details about registered plants at that location will appear here.</p>
      </div>
    </div>

    <div class="reveal reveal-delay-1">
      <svg viewBox="0 0 480 380" class="w-full h-auto" role="img" aria-label="Abstract map of campus locations">
        <path d="M40 60 C120 20 260 10 380 50 C460 80 460 180 420 240 C380 300 260 340 160 320 C60 300 20 220 30 150 C34 110 40 80 40 60Z" fill="#EFEDE3" stroke="#D8D3C2" stroke-width="1.5"/>
        <path d="M120 90 C200 130 260 130 340 100" stroke="#D8D3C2" stroke-width="1" stroke-dasharray="3 5" fill="none"/>
        <path d="M90 220 C180 250 300 250 400 190" stroke="#D8D3C2" stroke-width="1" stroke-dasharray="3 5" fill="none"/>
        <g id="campus-pins" class="cursor-pointer"></g>
      </svg>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 4 — PLANT STATISTICS
============================================================= -->
<section class="relative px-5 md:px-10 py-24 md:py-28 glass-tint-dark">
  <div class="max-w-6xl mx-auto">
    <p class="reveal font-tag text-[10px] tracking-[0.22em] uppercase text-[#B9D5C0] mb-12 text-center">By The Numbers</p>
    <div id="stats-grid" class="grid grid-cols-2 md:grid-cols-4 gap-10 md:gap-6 text-center">
      <div class="reveal">
        <p class="font-display text-[52px] md:text-[64px] leading-none text-white"><span id="stat-registered" class="stat-num" data-target="0">0</span></p>
        <p class="font-tag text-[10px] tracking-[0.14em] uppercase text-[#B9D5C0] mt-3">Registered Plants</p>
      </div>
      <div class="reveal reveal-delay-1">
        <p class="font-display text-[52px] md:text-[64px] leading-none text-white"><span id="stat-species" class="stat-num" data-target="0">0</span></p>
        <p class="font-tag text-[10px] tracking-[0.14em] uppercase text-[#B9D5C0] mt-3">Plant Species</p>
      </div>
      <div class="reveal reveal-delay-2">
        <p class="font-display text-[52px] md:text-[64px] leading-none text-white"><span id="stat-caretakers" class="stat-num" data-target="0">0</span></p>
        <p class="font-tag text-[10px] tracking-[0.14em] uppercase text-[#B9D5C0] mt-3">Active Caretakers</p>
      </div>
      <div class="reveal reveal-delay-3">
        <p class="font-display text-[52px] md:text-[64px] leading-none text-white"><span id="stat-locations" class="stat-num" data-target="0">0</span></p>
        <p class="font-tag text-[10px] tracking-[0.14em] uppercase text-[#B9D5C0] mt-3">Campus Locations</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 6 — PLANT OF THE MONTH
============================================================= -->
<section id="about" class="px-5 md:px-10 py-24 md:py-32">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">

    <div class="reveal order-2 md:order-1">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">Plant of the Month</p>
      <h2 id="potm-name" class="font-display text-[36px] md:text-[44px] text-[#223529] leading-tight">—</h2>
      <p id="potm-desc" class="font-body text-[15px] leading-relaxed text-[#65736B] mt-4 max-w-md"></p>

      <div class="grid grid-cols-2 gap-4 mt-8 max-w-sm">
        <div>
          <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Campus</p>
          <p id="potm-campus" class="font-body text-[13.5px] text-[#223529] mt-1">—</p>
        </div>
        <div>
          <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Assigned Unit</p>
          <p id="potm-unit" class="font-body text-[13.5px] text-[#223529] mt-1">—</p>
        </div>
        <div>
          <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Caretaker</p>
          <p id="potm-personnel" class="font-body text-[13.5px] text-[#223529] mt-1">—</p>
        </div>
        <div>
          <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Uses</p>
          <p id="potm-uses" class="font-body text-[13.5px] text-[#223529] mt-1">—</p>
        </div>
      </div>

      <button id="potm-view-btn" class="view-plant-btn btn-secondary mt-8 inline-flex items-center gap-2 border border-[#D8D3C2] text-[#223529] font-medium text-[14px] px-6 py-3.5 rounded-full" data-plant-id="">
      
        <a href="admin-login.php">  View Plant Record <i data-lucide="arrow-right" style="width:15px;height:15px"></i></a>
      </button>
    </div>

    <div class="reveal reveal-delay-1 order-1 md:order-2">
      <div id="potm-image" class="aspect-[4/5] rounded-[28px] bg-gradient-to-br from-[#E2EBDD] to-[#F6F3EC] border border-[#E4E0D2] flex items-center justify-center max-w-sm mx-auto overflow-hidden">
        <svg width="200" height="240" viewBox="0 0 150 190" fill="none">
          <path d="M75 190C75 150 75 110 75 80" stroke="#2F6B4F" stroke-width="2.5"/>
          <path d="M75 100C45 90 25 65 20 30C55 35 75 60 78 100Z" fill="#2F6B4F" opacity="0.9"/>
          <path d="M75 130C105 118 122 92 126 55C93 62 76 88 74 130Z" fill="#6E8F5C" opacity="0.9"/>
          <path d="M75 160C50 152 34 132 30 105C58 110 74 130 75 160Z" fill="#8FAE85" opacity="0.85"/>
        </svg>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 7 — CAMPUS PLANT COMMUNITY
============================================================= -->
<section class="relative px-5 md:px-10 py-24 md:py-32 bg-[#EFEDE3]/90 backdrop-blur-sm">
  <div class="max-w-6xl mx-auto">
    <div class="reveal max-w-lg mb-14">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">Community</p>
      <h2 class="font-display text-[34px] md:text-[42px] text-[#223529] leading-tight">The People Behind the Registry</h2>
      <p class="font-body text-[15px] leading-relaxed text-[#65736B] mt-4">Caretakers, departments, and campus units working together to keep our campus green.</p>
    </div>

    <div id="community-grid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5"></div>
  </div>
</section>

<!-- ============================================================
     SECTION 5 — ADOPT A PLANT (CTA)
============================================================= -->
<section id="adopt" class="relative px-5 md:px-10 py-28 md:py-36 overflow-hidden">
  <div class="absolute inset-0 bg-[#F6F3EC]" aria-hidden="true"></div>
  <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
    <svg class="leaf-float absolute top-[16%] left-[8%] opacity-50" width="40" height="40" viewBox="0 0 46 46" fill="none"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" stroke="#6E8F5C" stroke-width="1.3"/></svg>
    <svg class="leaf-float leaf-float-slow absolute bottom-[18%] right-[10%] opacity-50" width="52" height="52" viewBox="0 0 46 46" fill="none"><path d="M23 4C31 10 40 16 40 26C40 35 32 42 23 42C14 42 6 35 6 26C6 16 15 10 23 4Z" stroke="#2F6B4F" stroke-width="1.3"/></svg>
  </div>
</section>

</main>

<!-- ============================================================
     FOOTER
============================================================= -->
<footer class="px-5 md:px-10 py-16 border-t border-[#E4E0D2]">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between gap-10">
    <div class="max-w-xs">
      <div class="flex items-center gap-2.5">
        <span class="w-8 h-8 rounded-full bg-[#E2EBDD] flex items-center justify-center"><i data-lucide="leaf" style="width:15px;height:15px;color:#2F6B4F"></i></span>
        <span class="font-display text-[15px] text-[#223529]">Campus Plant Registry</span>
      </div>
      <p class="font-display italic text-[15px] text-[#6E8F5C] mt-3">Grow. Care. Connect.</p>
    </div>

    <div class="flex gap-14">
      <div class="flex flex-col gap-2.5">
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587] mb-1">Program</p>
        <a href="#registry" class="font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F]">Explore Plants</a>
        <a href="#how-it-works" class="font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F]">How It Works</a>
        <a href="#about" class="font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F]">About the Program</a>
      </div>
    </div>
  </div>

  <div class="max-w-6xl mx-auto border-t border-[#E4E0D2] mt-12 pt-6 flex flex-col sm:flex-row justify-between gap-3">
    <p class="font-tag text-[10px] tracking-[0.1em] uppercase text-[#8A9587]">University Campus</p>
    <p class="font-body text-[12px] text-[#9AA69C]">&copy; <span id="year"></span> Campus Plant Registry. All rights reserved.</p>
  </div>
</footer>

<!-- ============================================================
     PLANT DETAIL MODAL
============================================================= -->
<div id="plant-modal" class="fixed inset-0 z-[80] hidden items-center justify-center px-4" role="dialog" aria-modal="true" aria-labelledby="plant-modal-title">
  <div id="plant-modal-overlay" class="modal-overlay absolute inset-0 bg-[#223529]/50 backdrop-blur-sm opacity-0"></div>
  <div id="plant-modal-panel" class="modal-panel relative glass-surface-strong w-full max-w-lg max-h-[88vh] overflow-y-auto rounded-[26px] shadow-2xl p-7 opacity-0 translate-y-4">
    <button id="close-plant-modal" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-white border border-[#E4E0D2] flex items-center justify-center hover:bg-[#EFEDE3]" aria-label="Close plant details">
      <i data-lucide="x" style="width:16px;height:16px"></i>
    </button>

    <div id="plant-modal-body"></div>
  </div>
</div>

<!-- ============================================================
     QR SCANNER MODAL
============================================================= -->
<div id="scanner-modal" class="fixed inset-0 z-[90] hidden items-center justify-center px-4" role="dialog" aria-modal="true" aria-labelledby="scanner-title">
  <div id="scanner-overlay" class="modal-overlay absolute inset-0 bg-[#101a14]/85 opacity-0"></div>

  <div id="scanner-panel" class="modal-panel relative w-full max-w-sm opacity-0 translate-y-4">
    <div class="flex items-center justify-between mb-4 px-1">
      <h2 id="scanner-title" class="font-display text-lg text-white">Scan a Plant Tag</h2>
      <button id="close-scanner" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20" aria-label="Close scanner">
        <i data-lucide="x" style="width:16px;height:16px;color:white"></i>
      </button>
    </div>

    <div class="relative aspect-square rounded-[24px] overflow-hidden bg-black">
      <video id="scanner-video" class="w-full h-full object-cover hidden" playsinline muted autoplay></video>

      <div id="scanner-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-center px-8 gap-3">
        <i data-lucide="camera" style="width:34px;height:34px;color:#8FAE85"></i>
        <p id="scanner-status" class="font-body text-[13px] text-[#CFE3D6] leading-relaxed">Requesting camera access…</p>
      </div>

      <!-- corner brackets -->
      <div class="pointer-events-none absolute inset-6" aria-hidden="true">
        <span class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-[#8FAE85] rounded-tl-lg"></span>
        <span class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-[#8FAE85] rounded-tr-lg"></span>
        <span class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-[#8FAE85] rounded-bl-lg"></span>
        <span class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-[#8FAE85] rounded-br-lg"></span>
        <div id="scan-line" class="scan-line absolute left-0 right-0 h-[2px] bg-[#8FAE85] shadow-[0_0_12px_2px_rgba(143,174,133,.8)] hidden"></div>
      </div>
    </div>

    <p class="font-tag text-[10px] tracking-[0.1em] uppercase text-[#B9D5C0] text-center mt-5">Point your camera at a plant QR tag</p>
  </div>
</div>

<script>
/* ================================================================
   LIVE DATA
   Plant records now come from plants_api.php, which reads directly
   from the same `plants` table admin.php manages. The arrays below
   start empty and are populated once the fetch resolves; every
   render function further down reads from `plants` (and the derived
   `locations` / `community` / `statistics`), so nothing else in this
   file needs to change when your data changes.
================================================================= */

let plants = [];
let locations = [];
let community = [];
let statistics = { registered:0, species:0, caretakers:0, locations:0 };

// Rough layout slots for pins on the abstract campus map. Extra
// campuses beyond this list still render, just stacked toward the
// bottom-right corner of the map.
const MAP_SLOTS = [
  { cx:130, cy:150 }, { cx:230, cy:90 }, { cx:330, cy:120 },
  { cx:380, cy:210 }, { cx:170, cy:260 }, { cx:280, cy:270 },
  { cx:110, cy:230 }, { cx:400, cy:130 },
];

function mapApiPlant(row){
  return {
    id: row.id,
    name: row.common_name || 'Unnamed Plant',
    scientific: row.scientific_name || '—',
    location: row.campus || 'Unassigned',
    unit: row.assigned_unit || '—',
    personnel: row.assigned_personnel || '',
    status: row.status === 'adopted' ? 'adopted' : 'available',
    uses: row.uses || 'Not recorded yet.',
    remarks: row.remarks || 'No additional remarks.',
    desc: row.description || 'No description has been added for this plant yet.',
    image: row.image || '',
  };
}

function deriveLocations(plantList){
  const counts = {};
  plantList.forEach(p => { counts[p.location] = (counts[p.location] || 0) + 1; });
  return Object.keys(counts).map((name, i) => ({
    name,
    count: counts[name],
    cx: (MAP_SLOTS[i] || MAP_SLOTS[MAP_SLOTS.length - 1]).cx,
    cy: (MAP_SLOTS[i] || MAP_SLOTS[MAP_SLOTS.length - 1]).cy,
  }));
}

function deriveCommunity(plantList){
  const seen = new Map();
  plantList.forEach(p => {
    if(!p.personnel) return;
    const key = p.personnel + '|' + p.unit;
    if(!seen.has(key)) seen.set(key, { name:p.personnel, role:'Plant Caretaker', unit:p.unit || 'Unassigned' });
  });
  return Array.from(seen.values());
}

function deriveStatistics(plantList){
  const species = new Set(plantList.map(p => p.scientific).filter(Boolean));
  const caretakers = new Set(plantList.map(p => p.personnel).filter(Boolean));
  const campuses = new Set(plantList.map(p => p.location).filter(Boolean));
  return {
    registered: plantList.length,
    species: species.size,
    caretakers: caretakers.size,
    locations: campuses.size,
  };
}

async function loadPlants(){
  const registryStatus = document.getElementById('registry-status');
  try {
    const res = await fetch('plants_api.php');
    if(!res.ok) throw new Error('Request failed with status ' + res.status);
    const data = await res.json();
    if(data.error) throw new Error(data.error);

    plants = (data.plants || []).map(mapApiPlant);
    locations = deriveLocations(plants);
    community = deriveCommunity(plants);
    statistics = deriveStatistics(plants);

    if(registryStatus) registryStatus.remove();
    renderPlantGrid();
    renderCampusMap();
    renderCommunity();
    renderPlantOfMonth();
    setStatTargets();
  } catch (err){
    if(registryStatus){
      registryStatus.textContent = 'Could not load the plant registry right now. Please try again shortly.';
      registryStatus.classList.add('text-[#B0473F]');
    }
    console.error('Failed to load plants:', err);
  }
}

/* ================================================================
   ICONS
================================================================= */
if (window.lucide) lucide.createIcons();

document.getElementById('year').textContent = new Date().getFullYear();

/* ================================================================
   NAV: scroll state + mobile menu
================================================================= */
const siteNav = document.getElementById('site-nav');
window.addEventListener('scroll', () => {
  siteNav.classList.toggle('nav-scrolled', window.scrollY > 24);
}, { passive:true });

const menuToggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
let menuOpen = false;
function setMenu(open){
  menuOpen = open;
  menuToggle.setAttribute('aria-expanded', String(open));
  if(open){
    mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
    mobileMenu.style.opacity = '1';
  } else {
    mobileMenu.style.maxHeight = '0px';
    mobileMenu.style.opacity = '0';
  }
  const lines = menuToggle.querySelectorAll('.hamburger-line');
  lines[0].style.transform = open ? 'translateY(6.5px) rotate(45deg)' : '';
  lines[1].style.opacity = open ? '0' : '1';
  lines[2].style.transform = open ? 'translateY(-6.5px) rotate(-45deg)' : '';
}
menuToggle.addEventListener('click', () => setMenu(!menuOpen));
mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenu(false)));

/* ================================================================
   SCROLL REVEAL
================================================================= */
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('is-visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });

function observeReveals(root=document){
  root.querySelectorAll('.reveal').forEach(el => {
    if(prefersReducedMotion){ el.classList.add('is-visible'); }
    else { revealObserver.observe(el); }
  });
}

/* ================================================================
   HERO LEAF PARALLAX (desktop only, gentle)
================================================================= */
if(!prefersReducedMotion && window.matchMedia('(pointer:fine)').matches){
  const heroLeaves = document.querySelector('#main-content > section:first-of-type > .absolute.inset-0.z-0');
  if(heroLeaves){
    document.addEventListener('mousemove', (e) => {
      const x = (e.clientX / window.innerWidth - 0.5) * 8;
      const y = (e.clientY / window.innerHeight - 0.5) * 8;
      heroLeaves.style.transform = `translate(${x}px, ${y}px)`;
    }, { passive:true });
  }
}

/* ================================================================
   PLANT REGISTRY: render cards (called after plants load)
================================================================= */
const plantGrid = document.getElementById('plant-grid');

// Fallback botanical SVG used whenever a plant has no image URL, or
// its image URL fails to load.
const PLANT_IMG_FALLBACK_SVG = `
  <svg class="plant-img w-full h-full" viewBox="0 0 150 150" fill="none" aria-hidden="true">
    <path d="M75 145C75 110 75 75 75 55" stroke="#2F6B4F" stroke-width="2"/>
    <path d="M75 70C50 62 34 42 30 15C58 20 74 42 77 70Z" fill="#6E8F5C" opacity="0.85"/>
    <path d="M75 95C100 85 114 62 118 32C90 38 76 60 74 95Z" fill="#2F6B4F" opacity="0.9"/>
  </svg>`;

function plantMediaHTML(plant, extraClasses=''){
  if(plant.image){
    return `<img class="plant-img w-full h-full object-cover ${extraClasses}" src="${plant.image}" alt="${plant.name}" loading="lazy"
             onerror="this.closest('.plant-media-slot').innerHTML = PLANT_IMG_FALLBACK_SVG;">`;
  }
  return PLANT_IMG_FALLBACK_SVG;
}

function renderPlantGrid(){
  plantGrid.innerHTML = '';
  plants.forEach((plant, i) => {
    const card = document.createElement('article');
    card.className = 'reveal is-visible plant-card glass-surface rounded-2xl overflow-hidden cursor-pointer';
    card.style.transitionDelay = (i % 3) * 0.08 + 's';
    card.tabIndex = 0;
    card.setAttribute('role','button');
    card.setAttribute('aria-label', `View details for ${plant.name}`);

    const statusColor = plant.status === 'available' ? '#2F6B4F' : '#B08A4E';
    const statusLabel = plant.status === 'available' ? 'Available' : 'Adopted';

    card.innerHTML = `
      <div class="plant-media-slot relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#E2EBDD] to-[#F1EFE6]">
        ${plantMediaHTML(plant)}
        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 bg-white/90 backdrop-blur px-2.5 py-1 rounded-full font-tag text-[9px] tracking-wide uppercase text-[#3A473F]">
          <span class="status-dot" style="background:${statusColor}"></span>${statusLabel}
        </span>
        <i data-lucide="leaf" class="card-leaf absolute bottom-3 right-3" style="width:16px;height:16px;color:#ffffffcc"></i>
      </div>
      <div class="p-5">
        <p class="font-display text-lg text-[#223529]">${plant.name}</p>
        <p class="font-body italic text-[12.5px] text-[#8A9587] mt-0.5">${plant.scientific}</p>
        <div class="flex items-center gap-1.5 mt-3 font-tag text-[10px] tracking-wide uppercase text-[#8A9587]">
          <i data-lucide="map-pin" style="width:11px;height:11px"></i>${plant.location}
        </div>
        <div class="flex items-center gap-1.5 mt-4 text-[#2F6B4F] font-body text-[13px] font-medium">
          View Plant <i data-lucide="arrow-right" class="card-arrow" style="width:14px;height:14px"></i>
        </div>
      </div>
    `;

    card.addEventListener('click', () => openPlantModal(plant.id));
    card.addEventListener('keydown', (e) => { if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); openPlantModal(plant.id); } });

    plantGrid.appendChild(card);
  });
  if(window.lucide) lucide.createIcons();
}

/* ================================================================
   PLANT MODAL
================================================================= */
const plantModal = document.getElementById('plant-modal');
const plantModalOverlay = document.getElementById('plant-modal-overlay');
const plantModalPanel = document.getElementById('plant-modal-panel');
const plantModalBody = document.getElementById('plant-modal-body');
const closePlantModalBtn = document.getElementById('close-plant-modal');
let lastFocusedEl = null;

function openPlantModal(plantId){
  const plant = plants.find(p => p.id === plantId);
  if(!plant) return;
  const statusColor = plant.status === 'available' ? '#2F6B4F' : '#B08A4E';
  const statusLabel = plant.status === 'available' ? 'Available for Adoption' : 'Adopted';

  plantModalBody.innerHTML = `
    <div class="plant-media-slot aspect-[4/3] rounded-2xl bg-gradient-to-br from-[#E2EBDD] to-[#F1EFE6] flex items-center justify-center mb-6 overflow-hidden">
      ${plantMediaHTML(plant, 'rounded-2xl')}
    </div>
    <span class="inline-flex items-center gap-1.5 font-tag text-[9px] tracking-wide uppercase text-[#3A473F] bg-[#F1EFE6] px-2.5 py-1 rounded-full">
      <span class="status-dot" style="background:${statusColor}"></span>${statusLabel}
    </span>
    <h2 id="plant-modal-title" class="font-display text-2xl text-[#223529] mt-4">${plant.name}</h2>
    <p class="font-body italic text-[14px] text-[#8A9587] mt-0.5">${plant.scientific}</p>
    <p class="font-body text-[14px] leading-relaxed text-[#65736B] mt-4">${plant.desc}</p>

    <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-[#E4E0D2]">
      <div>
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Campus</p>
        <p class="font-body text-[13.5px] text-[#223529] mt-1">${plant.location}</p>
      </div>
      <div>
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Assigned Unit</p>
        <p class="font-body text-[13.5px] text-[#223529] mt-1">${plant.unit}</p>
      </div>
      <div>
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Caretaker</p>
        <p class="font-body text-[13.5px] text-[#223529] mt-1">${plant.personnel || 'Unassigned'}</p>
      </div>
      <div>
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Uses</p>
        <p class="font-body text-[13.5px] text-[#223529] mt-1">${plant.uses}</p>
      </div>
      <div class="col-span-2">
        <p class="font-tag text-[9px] tracking-[0.14em] uppercase text-[#8A9587]">Remarks</p>
        <p class="font-body text-[13.5px] text-[#223529] mt-1">${plant.remarks}</p>
      </div>
    </div>
  `;

  lastFocusedEl = document.activeElement;
  plantModal.classList.remove('hidden');
  plantModal.classList.add('flex');
  requestAnimationFrame(() => {
    plantModalOverlay.style.opacity = '1';
    plantModalPanel.style.opacity = '1';
    plantModalPanel.style.transform = 'translateY(0)';
  });
  document.body.style.overflow = 'hidden';
  closePlantModalBtn.focus();
  if(window.lucide) lucide.createIcons();
}

function closePlantModal(){
  plantModalOverlay.style.opacity = '0';
  plantModalPanel.style.opacity = '0';
  plantModalPanel.style.transform = 'translateY(16px)';
  document.body.style.overflow = '';
  setTimeout(() => { plantModal.classList.add('hidden'); plantModal.classList.remove('flex'); }, 300);
  if(lastFocusedEl) lastFocusedEl.focus();
}

closePlantModalBtn.addEventListener('click', closePlantModal);
plantModalOverlay.addEventListener('click', closePlantModal);
document.addEventListener('keydown', (e) => {
  if(e.key === 'Escape' && !plantModal.classList.contains('hidden')) closePlantModal();
});
document.body.addEventListener('click', (e) => {
  const btn = e.target.closest('.view-plant-btn');
  if(btn && btn.dataset.plantId) openPlantModal(parseInt(btn.dataset.plantId, 10));
});

/* focus trap for plant modal */
plantModal.addEventListener('keydown', (e) => {
  if(e.key !== 'Tab') return;
  const focusables = plantModalPanel.querySelectorAll('button, a, [tabindex]:not([tabindex="-1"])');
  if(!focusables.length) return;
  const first = focusables[0], last = focusables[focusables.length - 1];
  if(e.shiftKey && document.activeElement === first){ e.preventDefault(); last.focus(); }
  else if(!e.shiftKey && document.activeElement === last){ e.preventDefault(); first.focus(); }
});

/* ================================================================
   HOW IT WORKS: animate process line on view
================================================================= */
const processSection = document.getElementById('process-steps');
new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      processSection.querySelectorAll('.process-line-fill, .process-line-h-fill').forEach(l => l.classList.add('filled'));
    }
  });
}, { threshold: 0.4 }).observe(processSection);

/* ================================================================
   CAMPUS MAP: render pins + interaction (called after plants load)
================================================================= */
const pinsGroup = document.getElementById('campus-pins');
const locationDetail = document.getElementById('location-detail');

function renderCampusMap(){
  pinsGroup.innerHTML = '';
  locations.forEach((loc) => {
    const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    g.setAttribute('tabindex', '0');
    g.setAttribute('role', 'button');
    g.setAttribute('aria-label', `${loc.name}, ${loc.count} registered plants`);
    g.innerHTML = `
      <circle class="pin-ring" cx="${loc.cx}" cy="${loc.cy}" r="10" fill="#2F6B4F" opacity="0.25"></circle>
      <circle cx="${loc.cx}" cy="${loc.cy}" r="7" fill="#2F6B4F" stroke="white" stroke-width="2"></circle>
    `;
    function selectLocation(){
      pinsGroup.querySelectorAll('circle:nth-child(2)').forEach(c => c.setAttribute('fill', '#2F6B4F'));
      g.querySelector('circle:nth-child(2)').setAttribute('fill', '#B08A4E');

      const samples = plants.filter(p => p.location === loc.name).slice(0,3);
      locationDetail.innerHTML = `
        <p class="font-tag text-[9px] tracking-[0.16em] uppercase text-[#8FAE85]">${loc.count} Registered Plant${loc.count === 1 ? '' : 's'}</p>
        <p class="font-display text-xl text-[#223529] mt-2">${loc.name}</p>
        <p class="font-body text-[13.5px] text-[#65736B] mt-2 leading-relaxed">A cluster of ${loc.count} plant${loc.count === 1 ? '' : 's'} call this campus home, cared for by nearby students and staff.</p>
        ${samples.length ? `<div class="flex flex-wrap gap-2 mt-4">${samples.map(s => `<span class="font-tag text-[10px] uppercase tracking-wide bg-[#F1EFE6] text-[#3A473F] px-2.5 py-1 rounded-full">${s.name}</span>`).join('')}</div>` : ''}
      `;
    }
    g.addEventListener('click', selectLocation);
    g.addEventListener('keydown', (e) => { if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); selectLocation(); } });
    pinsGroup.appendChild(g);
  });
}

/* ================================================================
   STATISTICS: animated counters
================================================================= */
const statNums = document.querySelectorAll('.stat-num');
function animateCount(el){
  const target = parseInt(el.dataset.target, 10) || 0;
  if(prefersReducedMotion){ el.textContent = target; return; }
  const duration = 1400;
  const start = performance.now();
  function tick(now){
    const progress = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(eased * target);
    if(progress < 1) requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
}
const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      animateCount(entry.target);
      statsObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });
statNums.forEach(el => statsObserver.observe(el));

function setStatTargets(){
  const map = {
    'stat-registered': statistics.registered,
    'stat-species': statistics.species,
    'stat-caretakers': statistics.caretakers,
    'stat-locations': statistics.locations,
  };
  Object.entries(map).forEach(([id, value]) => {
    const el = document.getElementById(id);
    if(el) el.dataset.target = value;
  });
}

/* ================================================================
   COMMUNITY: render cards (called after plants load)
================================================================= */
const communityGrid = document.getElementById('community-grid');

function renderCommunity(){
  communityGrid.innerHTML = '';
  if(!community.length){
    communityGrid.innerHTML = `<p class="font-body text-[13.5px] text-[#8A9587] col-span-full text-center">No caretakers have been assigned yet.</p>`;
    return;
  }
  community.forEach((person, i) => {
    const initials = person.name.split(' ').map(w => w[0]).join('').slice(0,2).toUpperCase();
    const card = document.createElement('div');
    card.className = 'reveal is-visible glass-surface rounded-2xl p-5 text-center';
    card.style.transitionDelay = (i % 4) * 0.08 + 's';
    card.innerHTML = `
      <div class="w-14 h-14 rounded-full bg-[#E2EBDD] text-[#2F6B4F] font-display text-lg flex items-center justify-center mx-auto">${initials}</div>
      <p class="font-body font-semibold text-[14px] text-[#223529] mt-4">${person.name}</p>
      <p class="font-tag text-[10px] tracking-wide uppercase text-[#8FAE85] mt-1">${person.role}</p>
      <p class="font-body text-[12.5px] text-[#8A9587] mt-1">${person.unit}</p>
    `;
    communityGrid.appendChild(card);
  });
}

/* ================================================================
   PLANT OF THE MONTH: pick the most recently added plant
================================================================= */
function renderPlantOfMonth(){
  if(!plants.length) return;
  const plant = plants[0]; // plants_api.php orders by id DESC, so this is the newest entry
  document.getElementById('potm-name').textContent = plant.scientific !== '—' ? plant.scientific : plant.name;
  document.getElementById('potm-desc').textContent = plant.desc;
  document.getElementById('potm-campus').textContent = plant.location;
  document.getElementById('potm-unit').textContent = plant.unit;
  document.getElementById('potm-personnel').textContent = plant.personnel || 'Unassigned';
  document.getElementById('potm-uses').textContent = plant.uses;

  const btn = document.getElementById('potm-view-btn');
  if(btn) btn.dataset.plantId = plant.id;

  const imageSlot = document.getElementById('potm-image');
  if(imageSlot){
    imageSlot.classList.add('plant-media-slot');
    imageSlot.innerHTML = plantMediaHTML(plant);
  }
  if(window.lucide) lucide.createIcons();
}

/* ================================================================
   QR SCANNER MODAL
================================================================= */
const scannerModal = document.getElementById('scanner-modal');
const scannerOverlay = document.getElementById('scanner-overlay');
const scannerPanel = document.getElementById('scanner-panel');
const scannerVideo = document.getElementById('scanner-video');
const scannerPlaceholder = document.getElementById('scanner-placeholder');
const scannerStatus = document.getElementById('scanner-status');
const scanLine = document.getElementById('scan-line');
const openScannerBtn = document.getElementById('open-scanner');
const closeScannerBtn = document.getElementById('close-scanner');
let activeStream = null;

async function openScanner(){
  lastFocusedEl = document.activeElement;
  scannerModal.classList.remove('hidden');
  scannerModal.classList.add('flex');
  requestAnimationFrame(() => {
    scannerOverlay.style.opacity = '1';
    scannerPanel.style.opacity = '1';
    scannerPanel.style.transform = 'translateY(0)';
  });
  document.body.style.overflow = 'hidden';
  closeScannerBtn.focus();

  scannerStatus.textContent = 'Requesting camera access…';
  scannerVideo.classList.add('hidden');
  scannerPlaceholder.classList.remove('hidden');
  scanLine.classList.add('hidden');

  if(!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia){
    scannerStatus.textContent = 'Camera access is not supported on this browser or device.';
    return;
  }

  try {
    activeStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
    scannerVideo.srcObject = activeStream;
    scannerVideo.classList.remove('hidden');
    scannerPlaceholder.classList.add('hidden');
    scanLine.classList.remove('hidden');

    /* --------------------------------------------------------------
       QR DECODING HOOK
       Real-time decoding is not wired up in this build. To connect
       a decoder (e.g. the html5-qrcode library), read frames from
       `scannerVideo` on an interval or via requestAnimationFrame,
       decode them, and on a successful match call
       handlePlantScanResult(decodedPlantId) below to close the
       scanner and open that plant's record. No scan result is
       simulated here — each plant's QR tag should encode its `id`
       from the `plants` table.
    ---------------------------------------------------------------- */

  } catch (err){
    scannerVideo.classList.add('hidden');
    scannerPlaceholder.classList.remove('hidden');
    if(err && err.name === 'NotAllowedError'){
      scannerStatus.textContent = 'Camera access was denied. Enable camera permissions in your browser settings to scan a plant tag.';
    } else if(err && err.name === 'NotFoundError'){
      scannerStatus.textContent = 'No camera was found on this device.';
    } else {
      scannerStatus.textContent = 'Camera is currently unavailable. You can still browse the registry below.';
    }
  }
}

function closeScanner(){
  scannerOverlay.style.opacity = '0';
  scannerPanel.style.opacity = '0';
  scannerPanel.style.transform = 'translateY(16px)';
  document.body.style.overflow = '';
  if(activeStream){
    activeStream.getTracks().forEach(t => t.stop());
    activeStream = null;
  }
  setTimeout(() => { scannerModal.classList.add('hidden'); scannerModal.classList.remove('flex'); }, 300);
  if(lastFocusedEl) lastFocusedEl.focus();
}

// Call this once a QR decoder (see hook above) successfully reads a
// plant's id from its tag. Closes the scanner and opens that plant's
// record, or shows a friendly message if the id isn't in the registry.
function handlePlantScanResult(decodedPlantId){
  closeScanner();
  const id = parseInt(decodedPlantId, 10);
  const plant = plants.find(p => p.id === id);
  if(plant){
    setTimeout(() => openPlantModal(id), 320);
  } else {
    console.warn('Scanned QR did not match a known plant id:', decodedPlantId);
  }
}

openScannerBtn.addEventListener('click', openScanner);
closeScannerBtn.addEventListener('click', closeScanner);
scannerOverlay.addEventListener('click', closeScanner);
document.addEventListener('keydown', (e) => {
  if(e.key === 'Escape' && !scannerModal.classList.contains('hidden')) closeScanner();
});
scannerModal.addEventListener('keydown', (e) => {
  if(e.key !== 'Tab') return;
  const focusables = scannerPanel.querySelectorAll('button, a, [tabindex]:not([tabindex="-1"])');
  if(!focusables.length) return;
  const first = focusables[0], last = focusables[focusables.length - 1];
  if(e.shiftKey && document.activeElement === first){ e.preventDefault(); last.focus(); }
  else if(!e.shiftKey && document.activeElement === last){ e.preventDefault(); first.focus(); }
});

/* ================================================================
   INIT
================================================================= */
observeReveals();
if(window.lucide) lucide.createIcons();
loadPlants();
</script>

</body>
</html>