<?php
/**
 * Shared site header. Set $page (nav key) and $page_title before including.
 *   $page: home | how | signals | history | about
 */
$page       = $page       ?? 'home';
$page_title = $page_title ?? 'TruthLens';

$nav = [
    'home'    => ['Home',         'index.php'],
    'how'     => ['How it works', 'how-it-works.php'],
    'signals' => ['Signals',      'signals.php'],
    'history' => ['History',      'history.php'],
    'about'   => ['About',        'about.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="TruthLens — your decisive shield against cognitive manipulation. Analyze any news text and reveal manipulation tactics, clickbait, and credibility signals." />
  <title><?= htmlspecialchars($page_title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <div class="bg-mesh" aria-hidden="true">
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
  </div>

  <header class="nav">
    <a class="brand" href="index.php">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path><path d="M11 8v6M8 11h6"></path>
        </svg>
      </span>
      <span class="brand-text">Truth<strong>Lens</strong></span>
    </a>
    <nav class="nav-links">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= $href ?>"<?= $key === $page ? ' class="active"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="btn btn-ghost nav-cta" href="index.php#analyze">Scan a story →</a>
    <button class="nav-toggle" id="navToggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
      <span></span><span></span><span></span>
    </button>
  </header>

  <!-- Mobile menu -->
  <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="mobile-backdrop" data-close></div>
    <aside class="mobile-panel">
      <div class="mobile-top">
        <span class="brand-text">Truth<strong>Lens</strong></span>
        <button class="mobile-close" id="navClose" type="button" aria-label="Close menu">✕</button>
      </div>
      <nav class="mobile-links">
        <?php foreach ($nav as $key => [$label, $href]): ?>
          <a href="<?= $href ?>"<?= $key === $page ? ' class="active"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
      </nav>
      <a class="btn btn-primary mobile-cta" href="index.php#analyze">Scan a story →</a>
      <div class="mobile-legal">
        <a href="terms.php">Terms</a>
        <a href="privacy.php">Privacy</a>
        <a href="disclaimer.php">Disclaimer</a>
        <a href="contact.php">Contact</a>
      </div>
    </aside>
  </div>
