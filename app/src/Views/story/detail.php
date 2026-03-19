<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-detail-page flex-grow-1">
    <?php require __DIR__ . '/sections/_detail_hero.php'; ?>
    <?php require __DIR__ . '/sections/_detail_info.php'; ?>
    <?php require __DIR__ . '/sections/_detail_highlights.php'; ?>
    <?php require __DIR__ . '/sections/_detail_gallery.php'; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>