<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-detail-page flex-grow-1">
    <?php require __DIR__ . '/../pageSections/story/detail/hero.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/detail/info_panels.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/detail/highlights.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/detail/media_schedule.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/detail/gallery.php'; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>