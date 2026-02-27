<?php

declare(strict_types=1);

$customers = [
    ['no' => 1, 'name' => 'Siti Nurhaliza', 'email' => 's.nurhaliza@gmail.com', 'phone' => '081234567890'],
    ['no' => 2, 'name' => 'Nathania Harini', 'email' => 'n.harini@gmail.com', 'phone' => '081345678901'],
    ['no' => 3, 'name' => 'Andrian Putra', 'email' => 'ap.putra@gmail.com', 'phone' => '081456789012'],
    ['no' => 4, 'name' => 'Rizka Basuki', 'email' => 'r.basuki@gmail.com', 'phone' => '081567890123'],
    ['no' => 5, 'name' => 'Dewi Kurniawati', 'email' => 'dewi.kurniawati@gmail.com', 'phone' => '081678901234'],
    ['no' => 6, 'name' => 'Rina Apriyani', 'email' => 'r.apriyani@gmail.com', 'phone' => '081789012345'],
    ['no' => 7, 'name' => 'Firman Satria', 'email' => 'f.satria@gmail.com', 'phone' => '081890123456'],
    ['no' => 8, 'name' => 'Ardiansyah Pratama', 'email' => 'a.prafama@gmail.com', 'phone' => '081901234567'],
    ['no' => 9, 'name' => 'Jenny Kartika', 'email' => 'j.kartika@gmail.com', 'phone' => '082012345678'],
];

require __DIR__ . '/../layouts/header.php';
?>
<main class="page-container">
  <h1 class="mb-4">Pelanggan</h1>
  <div class="card-ag table-responsive">
    <table class="table table-ag mb-0">
      <thead>
      <tr>
        <th>No.</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Telepon</th>
      </tr>
      </thead>
      <tbody>
      <?php foreach ($customers as $customer): ?>
      <tr>
        <td><?= $customer['no']; ?></td>
        <td><?= htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars($customer['email'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
