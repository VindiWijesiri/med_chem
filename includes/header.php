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
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,60&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="icon" type="image/svg+xml" href="assets/images/medchem-logo.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-<?= e($currentPage) ?>">
  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  <header class="site-header" id="siteHeader">
    <div class="container site-header__inner">
      <a href="index.php" class="brand-lockup" aria-label="MedChem Laboratory Home">
        <img src="assets/images/medchem-logo.svg" alt="MedChem Laboratory Logo" class="brand-logo" width="40" height="44">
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
          <img src="assets/images/medchem-logo.svg" alt="MedChem Logo" class="brand-logo" width="36" height="40">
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
