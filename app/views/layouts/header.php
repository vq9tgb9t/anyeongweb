<?php

declare(strict_types=1);

$currentPath = $currentPath ?? '/';
$pageTitle = $pageTitle ?? 'Anyeong Gift Admin';
$showNavbar = $showNavbar ?? true;

$navItems = [
    '/dashboard' => 'Dashboard',
    '/produk' => 'Produk',
    '/pesanan' => 'Pesanan',
    '/pelanggan' => 'Pelanggan',
    '/laporan' => 'Laporan',
    '/pengaturan' => 'Pengaturan',
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?php if ($showNavbar): ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-ag">
  <div class="container-fluid" style="max-width: 1280px;">
    <a class="navbar-brand brand-ag" href="/dashboard">↻ ANYEONG GIFT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto gap-lg-2">
        <?php foreach ($navItems as $path => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $currentPath === $path ? 'active' : ''; ?>" href="<?= $path; ?>"><?= $label; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
      <a class="logout-link" href="/logout">⌂ Logout</a>
    </div>
  </div>
</nav>
<?php endif; ?>
