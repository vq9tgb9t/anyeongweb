<?php

declare(strict_types=1);

$errorMessage = $errorMessage ?? null;
require __DIR__ . '/../layouts/header.php';
?>
<main class="login-page d-flex align-items-center">
  <div class="login-box mx-auto">
    <p class="text-gold text-center mb-4">ANYEONG GIFT</p>
    <h1 class="text-center mb-5">LOGIN ADMIN</h1>

    <?php if ($errorMessage): ?>
      <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="/login">
      <div class="mb-4">
        <label class="form-label" for="username">Nama Pengguna</label>
        <input class="form-control form-control-ag" id="username" name="username" placeholder="nama_pengguna" required>
      </div>

      <div class="mb-5">
        <label class="form-label" for="password">Kata Sandi</label>
        <input type="password" class="form-control form-control-ag" id="password" name="password" placeholder="******" required>
      </div>

      <button class="btn btn-gold w-100 py-2 mb-3" type="submit">LOGIN</button>
      <p class="text-center mb-0"><a href="#" class="text-gold small text-decoration-none">Lupa kata sandi?</a></p>
    </form>
  </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
