<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#010207">
  <meta name="description" content="Ctrl+Alt+Repairs — Hit reset on your tech troubles.">
  <title><?php echo isset($pageTitle) ? e($pageTitle) . " | Ctrl+Alt+Repairs" : "Ctrl+Alt+Repairs"; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Playfair+Display:wght@500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=neon3">
  <script src="js/script.js?v=final1" defer></script>
  <link rel="stylesheet" href="css/systemx.css?v=1"><link rel="stylesheet" href="css/revamp.css?v=final1"><script src="js/systemx.js?v=2" defer></script>
  <noscript><style>#systemLoader{display:none!important}</style></noscript>
</head>
<body class="page-<?php echo e(strtolower($pageTitle ?? "home")); ?>">
<div class="welcome-overlay" id="welcomeOverlay" role="dialog" aria-modal="true" aria-labelledby="welcomeTitle" hidden>
  <div class="hud-grid" aria-hidden="true"></div><div class="hud-scan" aria-hidden="true"></div>
  <div class="welcome-card hud-card">
    <div class="hud-corners" aria-hidden="true"></div>
    <button class="welcome-close" id="welcomeClose" type="button" aria-label="Close welcome message">×</button>
    <p class="hud-label">◈ &nbsp; SYSTEM INTERFACE / 001</p><div class="hud-line"></div>
    <div class="hud-instrument" aria-hidden="true"><span>SYS<br><span id="hudSys">100%</span></span><div class="hud-orb">X</div><span>NET<br>ONLINE</span></div>
    <div class="hud-phase"><div id="hudLoading" hidden><h2>System loading</h2><div class="loader-track"><span id="loaderProgress"></span></div><p id="loaderPercent" role="status">0%</p></div><div id="hudGreeting"><h2 id="welcomeTitle">Welcome to<strong>SYSTEM X</strong></h2><div class="hud-line"></div>
    <button class="hud-enter" id="welcomeEnter" type="button">ENTER SYSTEM</button></div></div>
    <div class="hud-status"><span>● SYSTEM ONLINE</span><span>V.2.0 / READY</span></div>
  </div><div class="hud-beam" aria-hidden="true"></div>
</div>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
  <div class="container nav-container">
    <a class="logo" href="index.php" aria-label="Ctrl Alt Repairs home"><img class="brand-mark" src="images/ctrl-alt-logo.svg" alt=""><span class="brand-name">Ctrl<span>+</span>Alt<span>+</span>Repairs</span><small>HIT RESET ON YOUR TECH TROUBLES</small></a>
    <div class="header-tools"><span id="headerClock" class="header-clock">--:--:--</span>
      <label class="search-wrap" for="siteSearch"><span aria-hidden="true">⌕</span><input id="siteSearch" type="search" placeholder="Search this site..." autocomplete="off"><kbd>/</kbd></label>
      <a class="settings-shortcut" href="settings.php" aria-label="Settings" title="Settings">⚙</a>
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation" aria-controls="navLinks" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
    <nav class="nav-links" id="navLinks" aria-label="Main navigation">
      <a href="index.php">Home</a><a href="about.php">About</a><a href="services.php">Services</a><a href="contact.php">Contact</a>
      <?php if (is_logged_in()): ?>
        <a href="appointments.php">Appointments</a><a href="dashboard.php">Dashboard</a><?php if(is_admin()):?><a href="admin.php">Admin</a><?php endif;?><a href="systemx.php">SYSTEM X</a>
        <form action="logout.php" method="POST" class="logout-form"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><button class="nav-logout" type="submit">Logout</button></form>
      <?php else: ?>
        <a href="login.php">Login</a><a class="nav-cta" href="register.php">Create Account</a>
      <?php endif; ?>
    </nav>
  </div>
  <div class="search-results" id="searchResults" aria-live="polite"></div>
</header>
<main id="main-content">
