<?php
require_once __DIR__ . '/../config/db.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = $pageTitle ?? 'MedChem Laboratory | Chemical and Medical Laboratory';
$pageDescription = $pageDescription ?? 'MedChem Laboratory in Moratuwa, Sri Lanka — Chemistry Laboratory and Medical Laboratory.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <title><?= e($pageTitle) ?></title>

  <script>
    (function () {
      try {
        var saved = localStorage.getItem('medchem-theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
      } catch (e) {}
    })();
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,60&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,60&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>

  <?php if ($currentPage === 'index'): ?>
  <link rel="preload" as="image" href="assets/images/about-facility.jpg" fetchpriority="high">
  <?php endif; ?>

  <link rel="icon" type="image/svg+xml" href="assets/images/medchem-logo.svg">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: '1' ?>">
</head>
<body class="page-<?= e($currentPage) ?><?= $currentPage === 'index' ? ' is-preloading' : '' ?>">
  <?php if ($currentPage === 'index'): ?>
  <!-- Home-Page-Only Animated Loader -->
  <div class="page-loader" id="homeLoader" role="status" aria-live="polite" aria-label="Loading MedChem Laboratory">
    <div class="page-loader__inner">
      <div class="page-loader__orb" aria-hidden="true">
        <span class="page-loader__ring"></span>
        <span class="page-loader__ring page-loader__ring--inner"></span>
        <span class="page-loader__bubble page-loader__bubble--1"></span>
        <span class="page-loader__bubble page-loader__bubble--2"></span>
        <span class="page-loader__bubble page-loader__bubble--3"></span>
        <svg class="page-loader__logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 130" fill="none" width="74" height="80">
          <circle cx="62" cy="14" r="4.5" fill="#1B9CE5"/>
          <circle cx="71" cy="8" r="2.8" fill="#1B9CE5"/>
          <path d="M48 25 H72 C74.5 25 75.5 28 73.5 29.8 L70 32.5 V48 L95 96 C99 103.5 94 112 85.5 112 H34.5 C26 112 21 103.5 25 96 L50 48 V32.5 L46.5 29.8 C44.5 28 45.5 25 48 25 Z"
                fill="#FFFFFF" stroke="#1B9CE5" stroke-width="6.5" stroke-linejoin="round" stroke-linecap="round"/>
          <path class="page-loader__liquid" d="M27.5 98 C35 106 85 106 92.5 98 L94.5 102 C97 107.5 92.5 112 85.5 112 H34.5 C27.5 112 23 107.5 25.5 102 Z"
                fill="#1B9CE5"/>
          <path class="page-loader__cross" d="M55.5 63 H64.5 V72.5 H74 V81.5 H64.5 V91 H55.5 V81.5 H46 V72.5 H55.5 Z"
                fill="#1FA84F"/>
          <path d="M16 111 C38 117 78 110 92 86 C100 72 95 55 83 49 C91 58 92 73 83 86 C69 106 37 113 16 111 Z"
                fill="#E84E1B"/>
          <path d="M21 114 C46 118 83 108 95 83 C102 68 96 52 82 47 C93 54 97 69 89 84 C77 107 44 115 21 114 Z"
                fill="#E84E1B"/>
        </svg>
      </div>
      <div class="page-loader__brand">MedChem <em>Laboratory</em></div>
      <div class="page-loader__sub">Chemical &amp; Medical Laboratory</div>
      <div class="page-loader__bar" aria-hidden="true">
        <span class="page-loader__bar-fill"></span>
      </div>
      <span class="page-loader__status">Initializing Analytics...</span>
    </div>
  </div>
  <script>
    (function () {
      var loader = document.getElementById('homeLoader');
      if (!loader) return;
      var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var start = Date.now();
      var minShow = reduced ? 0 : 950;
      var done = false;
      function dismiss() {
        if (done) return;
        done = true;
        loader.classList.add('is-done');
        document.body.classList.remove('is-preloading');
        setTimeout(function () { if (loader.parentNode) loader.parentNode.removeChild(loader); }, 550);
      }
      function scheduleDismiss() {
        var wait = Math.max(0, minShow - (Date.now() - start));
        setTimeout(dismiss, wait);
      }
      if (document.readyState === 'interactive' || document.readyState === 'complete') {
        scheduleDismiss();
      } else {
        document.addEventListener('DOMContentLoaded', scheduleDismiss, { once: true });
      }
      setTimeout(dismiss, 2200);
    })();
  </script>
  <?php endif; ?>

  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  <header class="site-header" id="siteHeader">
    <div class="container site-header__inner">
      <a href="index.php" class="brand-lockup" aria-label="MedChem Laboratory Home">
        <img src="assets/images/medchem-logo.svg" alt="MedChem Laboratory Logo" class="brand-logo" width="52" height="57" decoding="async">
        <div class="brand-text">
          <span class="brand-title">MedChem Laboratory</span>
          <span class="brand-subtitle">Chemical &amp; Medical Laboratory</span>
        </div>
      </a>

      <nav class="main-nav" aria-label="Primary Navigation">
        <ul class="main-nav__list">
          <li><a href="index.php" class="nav-link <?= $currentPage === 'index' ? 'is-active' : '' ?>">Home</a></li>
          <li><a href="services.php" class="nav-link <?= $currentPage === 'services' ? 'is-active' : '' ?>">Laboratory Services</a></li>
          <li><a href="quality-policy.php" class="nav-link <?= $currentPage === 'quality-policy' ? 'is-active' : '' ?>">Quality Policy</a></li>
          <li><a href="training-consultancy.php" class="nav-link <?= $currentPage === 'training-consultancy' ? 'is-active' : '' ?>">Training &amp; Consultancy</a></li>
          <li><a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About</a></li>
          <li><a href="contact.php" class="nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch Light and Dark Mode">
          <svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="5"/>
            <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
            <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
          </svg>
          <svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
          </svg>
          <span class="theme-toggle__label">Mode</span>
        </button>

        <a href="contact.php#inquiry-form" class="btn btn-primary btn-sm header-cta">Book a Test</a>

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer">
          <span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer__backdrop" id="mobileDrawerBackdrop"></div>
    <div class="mobile-drawer__panel" role="dialog" aria-label="Mobile Navigation">
      <div class="mobile-drawer__header">
        <a href="index.php" class="brand-lockup">
          <img src="assets/images/medchem-logo.svg" alt="MedChem Logo" class="brand-logo" width="42" height="46" decoding="async">
          <div class="brand-text">
            <span class="brand-title">MedChem Laboratory</span>
            <span class="brand-subtitle">Moratuwa, Sri Lanka</span>
          </div>
        </a>
        <button type="button" class="mobile-drawer__close" id="mobileDrawerClose" aria-label="Close menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>

      <nav class="mobile-drawer__nav">
        <a href="index.php" class="mobile-nav-link <?= $currentPage === 'index' ? 'is-active' : '' ?>">Home</a>
        <a href="services.php" class="mobile-nav-link <?= $currentPage === 'services' ? 'is-active' : '' ?>">Laboratory Services</a>
        <a href="quality-policy.php" class="mobile-nav-link <?= $currentPage === 'quality-policy' ? 'is-active' : '' ?>">Quality Policy</a>
        <a href="training-consultancy.php" class="mobile-nav-link <?= $currentPage === 'training-consultancy' ? 'is-active' : '' ?>">Training &amp; Consultancy</a>
        <a href="about.php" class="mobile-nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About Us</a>
        <a href="contact.php" class="mobile-nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact Us</a>
      </nav>

      <div>
        <p style="font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Mon–Sun, 7.00 a.m – 7.00 p.m &bull; <a href="tel:0117790140" style="font-weight:700;color:var(--text-primary);">011 7790140</a></p>
        <a href="contact.php#inquiry-form" class="btn btn-primary btn-block">Book a Laboratory Test</a>
      </div>
    </div>
  </div>

  <main id="mainContent">
