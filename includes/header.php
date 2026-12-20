<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/logo.php';
$pageTitle = $pageTitle ?? 'AURELIA SALON — Your Style. Your Confidence.';
$pageDesc = $pageDesc ?? 'Modern luxury hair salon featuring an interactive Virtual Hairstyle Try-On studio, precision haircuts, and bespoke beauty services.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <meta name="description" content="<?= h($pageDesc) ?>">
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div id="salon-preloader" class="salon-preloader" aria-hidden="true">
    <div class="preloader-inner">
      <div class="preloader-crest">
        <svg class="preloader-ring" width="92" height="92" viewBox="0 0 92 92" fill="none">
          <circle cx="46" cy="46" r="42" stroke="rgba(201, 166, 107, 0.22)" stroke-width="2"/>
          <circle class="preloader-arc" cx="46" cy="46" r="42" stroke="#C9A66B" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="190 80"/>
        </svg>
        <svg class="preloader-mark" width="48" height="48" viewBox="0 0 64 64" fill="none">
          <path d="M19 47L32 16L45 47" stroke="#111111" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M23 36H41" stroke="#C9A66B" stroke-width="2.6" stroke-linecap="round"/>
          <circle cx="43" cy="36" r="2.5" stroke="#C9A66B" stroke-width="1.6"/>
        </svg>
      </div>
      <div class="preloader-brand">AURELIA SALON</div>
      <div class="preloader-tagline">Crafting Your Signature Look</div>
      <div class="preloader-bar"><span class="preloader-bar-fill"></span></div>
    </div>
  </div>
  <script>
    (function () {
      var el = document.getElementById('salon-preloader');
      if (!el) return;
      var start = Date.now();
      var dismissed = false;
      function dismiss() {
        if (dismissed) return;
        dismissed = true;
        var elapsed = Date.now() - start;
        var wait = Math.max(0, 850 - elapsed);
        setTimeout(function () {
          el.classList.add('loaded');
          setTimeout(function () { el.remove(); }, 700);
        }, wait);
      }
      window.addEventListener('load', dismiss, { once: true });
      setTimeout(dismiss, 2600);
    })();
  </script>
  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <a href="/#home" aria-label="Aurelia Salon Home">
        <?= render_logo('light') ?>
      </a>

      <nav class="nav-links" aria-label="Primary Navigation">
        <a href="/#home" class="nav-link <?= ($_SERVER['REQUEST_URI'] ?? '/') === '/' ? 'active' : '' ?>">Home</a>
        <a href="/hair-colours" class="nav-link <?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/hair-colours') ? 'active' : '' ?>">Hair Colour</a>
        <a href="/#services" class="nav-link">Services</a>
        <a href="/contact" class="nav-link <?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/contact') ? 'active' : '' ?>">Contact</a>
      </nav>

      <div class="header-actions">
        <a href="/#appointment" class="btn btn-gold btn-sm header-cta-desktop">Book Appointment</a>
        <button type="button" class="icon-btn mobile-menu-btn" id="mobile-menu-open" aria-label="Open menu">☰</button>
      </div>
    </div>
  </header>

  <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
    <button type="button" class="icon-btn" id="mobile-menu-close" style="position:absolute;top:1.25rem;right:1.25rem;" aria-label="Close menu">✕</button>
    <a href="/#home" class="mobile-nav-link">Home</a>
    <a href="/hair-colours" class="mobile-nav-link">Hair Colour</a>
    <a href="/#services" class="mobile-nav-link">Services</a>
    <a href="/contact" class="mobile-nav-link">Contact</a>
    <a href="/#appointment" class="btn btn-gold mobile-nav-link">Book Appointment</a>
  </div>

  <div class="toast-container" id="toast-container" aria-live="polite"></div>
