<?php
// head.php - Page header template
// Expects: $title, $css (optional), $viewFolder
$title = $title ?? 'Haarlem Festival';
$css = $css ?? '/css/style.css';

$stylesheets = is_array($css) ? $css : (!empty($css) ? [$css] : []);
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
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/style.css">

    <?php foreach ($stylesheets as $href): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($href) ?>">
    <?php endforeach; ?>

    <title><?= htmlspecialchars($title) ?></title>
</head>

<body class="site">
    <div class="page">
