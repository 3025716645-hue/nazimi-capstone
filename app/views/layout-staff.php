<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Nazimi staff') ?></title>
<link rel="stylesheet" href="<?= e(defined('ASSET_BASE') ? ASSET_BASE : '') ?>css/style.css">
</head>
<body class="staff-body">
<header class="staff-bar">
  <div class="wrap staff-bar-inner">
    <a class="brand brand-staff" href="<?= e(url('staff/overview')) ?>">Nazimi<span class="brand-dot">.</span> <small>staff</small></a>
    <nav class="staff-nav" aria-label="Staff">
      <a href="<?= e(url('staff/overview')) ?>">Overview</a>
      <a href="<?= e(url('staff/inventory')) ?>">Inventory</a>
      <a href="<?= e(url('staff/kitchen')) ?>">Kitchen</a>
      <a href="<?= e(url('staff/orders')) ?>">Orders</a>
      <span class="staff-user"><?= e($_SESSION['staff']['name'] ?? '') ?> · <?= e($_SESSION['staff']['role'] ?? '') ?></span>
      <a class="staff-out" href="<?= e(url('staff/logout')) ?>">Sign out</a>
    </nav>
  </div>
</header>

<main class="wrap staff-main">
<?php if (!empty($flash)): ?><p class="alert alert-ok"><?= e($flash) ?></p><?php endif; ?>
<?php if (!empty($error)): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php require __DIR__ . '/' . $view . '.php'; ?>
</main>

<footer class="site-footer">
  <div class="wrap footer-inner">
    <div>Nazimi staff area · <?= e(SITE_TAGLINE) ?></div>
    <div class="footer-meta">ICTWEB513 capstone · Zhang Li (Even) 243190835</div>
  </div>
</footer>
</body>
</html>
