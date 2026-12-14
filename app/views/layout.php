<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? SITE_NAME) ?></title>
<link rel="stylesheet" href="<?= e(defined('ASSET_BASE') ? ASSET_BASE : '') ?>css/style.css">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%23b5342b'/%3E%3Ctext x='16' y='23' font-family='Georgia,serif' font-size='19' fill='white' text-anchor='middle'%3EN%3C/text%3E%3C/svg%3E">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e(url('')) ?>">Nazimi<span class="brand-dot">.</span></a>
    <nav class="site-nav" aria-label="Main">
      <a href="<?= e(url('')) ?>">Home</a>
      <a href="<?= e(url('menu')) ?>">Menu</a>
      <a href="<?= e(url('menu-db')) ?>">Menu (database)</a>
      <a href="<?= e(url('chat')) ?>">Ask the menu</a>
      <?php if (!empty($_SESSION['customer'])): ?>
        <span class="nav-user">Signed in: <?= e($_SESSION['customer']['name']) ?></span>
        <a href="<?= e(url('logout')) ?>">Sign out</a>
      <?php else: ?>
        <a href="<?= e(url('login')) ?>">Customer login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main id="main">
<?php require __DIR__ . '/' . $view . '.php'; ?>
</main>

<footer class="site-footer">
  <div class="wrap footer-inner">
    <div>
      <strong>Nazimi</strong> · <?= e(SITE_TAGLINE) ?><br>
      12 Kent Street, Sydney NSW 2000 · (02) 9000 0000
    </div>
    <div class="footer-meta">
      ICTWEB513 Capstone · Zhang Li (Even) 243190835<br>
      PHP 8 + SQLite · MVC · no framework
    </div>
  </div>
</footer>
<script src="<?= e(defined('ASSET_BASE') ? ASSET_BASE : '') ?>js/app.js" defer></script>
</body>
</html>
