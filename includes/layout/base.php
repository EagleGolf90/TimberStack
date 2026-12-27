<?php

declare(strict_types=1);

$site = $site ?? [];
$title = $site['title'] ?? 'TimberStack Technologies';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($site['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="css/styles.css" />
  </head>
  <body>
    <?php require __DIR__ . '/../partials/symbols.php'; ?>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="top">
      <?php
      foreach ($sections as $section) {
          require __DIR__ . '/../sections/' . $section . '.php';
      }
      ?>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="js/main.js"></script>
    <script type="module" src="js/hot.js"></script>
  </body>
</html>
