<?php
// head.php - Page header template
// Expects: $title, $css (optional), $viewFolder
$title = $title ?? 'Haarlem Festival';
$css = $css ?? '/css/style.css';
$publicPath = __DIR__ . '/../../public';

// Simple cache-busting helper: appends filemtime as query string if the file exists.
$versioned = function (string $path) use ($publicPath): string {
    $full = $publicPath . $path;
    if (is_file($full)) {
        return $path . '?v=' . filemtime($full);
    }
    return $path;
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

      <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
            rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
      <!-- All links for the style sheets -->
      <link rel="stylesheet" href="<?= htmlspecialchars($versioned('/css/style.css')) ?>">

      <?php if (!empty($css)): ?>
      <link rel="stylesheet" href="<?= htmlspecialchars($versioned($css)) ?>">
      <?php endif; ?>

      <title>Haarlem Festival!</title>
</head>

<body class="site">
      <div class="page">
