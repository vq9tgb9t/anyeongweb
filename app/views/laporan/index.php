<?php

declare(strict_types=1);

$reports = [
    ['month' => 'Januari', 'revenue' => 'Rp25.000.000', 'orders' => 75],
    ['month' => 'Februari', 'revenue' => 'Rp30.000.000', 'orders' => 80],
    ['month' => 'Maret', 'revenue' => 'Rp45.000.000', 'orders' => 85],
];

require __DIR__ . '/../layouts/header.php';
?>
<main class="page-container laporan-container">
  <h1 class="mb-4 text-center">Laporan</h1>
  <div class="card-ag table-responsive mb-4">
    <table class="table table-ag mb-0">
      <thead>
      <tr>
        <th>Bulan</th>
        <th>Pendapatan</th>
        <th>Pesanan</th>
      </tr>
      </thead>
      <tbody>
      <?php foreach ($reports as $report): ?>
      <tr>
        <td><?= htmlspecialchars($report['month'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars($report['revenue'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= $report['orders']; ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="text-center">
    <button class="btn btn-gold px-4">Tambah Pelanggan</button>
  </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
