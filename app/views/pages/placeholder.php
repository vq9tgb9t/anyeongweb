<?php

declare(strict_types=1);

/** @var string $pageTitle */
/** @var string $currentPath */
/** @var string $heading */
/** @var string $description */
/** @var bool $showNavbar */

require __DIR__ . '/../layouts/header.php';
?>
<main class="page-container">
  <h1 class="mb-3"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8'); ?></h1>
  <p class="text-muted-ag mb-0"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></p>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
