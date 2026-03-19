<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-page flex-grow-1">
    <?php require __DIR__ . '/sections/_hero.php'; ?>
    <?php require __DIR__ . '/sections/_about.php'; ?>
    <?php require __DIR__ . '/sections/_cards.php'; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>