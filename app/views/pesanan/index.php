<?php

declare(strict_types=1);

$orders = [
    ['no' => 1, 'customer' => 'Siti Nurhaliza', 'product' => 'Bouquet Cokelat Sweet Moment', 'date' => '12 April 2024'],
    ['no' => 2, 'customer' => 'Siti Nurhaliza', 'product' => 'Bouquet Mawar Premium', 'date' => '10 April 2024'],
];

require __DIR__ . '/../layouts/header.php';
?>
<main class="page-container">
  <h1 class="mb-4">Pesanan</h1>
  <div class="card-ag table-responsive mb-3">
    <table class="table table-ag mb-0">
      <thead>
      <tr>
        <th>No.</th>
        <th>Nama Pelanggan</th>
        <th>Produk</th>
        <th>Tanggal</th>
      </tr>
      </thead>
      <tbody>
      <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= $order['no']; ?></td>
        <td><?= htmlspecialchars($order['customer'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars($order['product'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars($order['date'], ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="text-end">
    <button class="btn btn-gold px-4">Lihat Detail</button>
  </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
