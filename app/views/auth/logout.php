<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<main class="logout-page d-flex align-items-center justify-content-center text-center">
  <div>
    <h1 class="mb-3">Logout</h1>
    <p class="mb-5">Anda telah berhasil logout.</p>
    <a href="/login" class="btn btn-gold px-4">Login</a>
  </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
