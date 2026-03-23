<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-page flex-grow-1">
    <?php require __DIR__ . '/../pageSections/story/landing/hero_banner.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/landing/about_section.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/landing/story_info.php'; ?>
    <?php require __DIR__ . '/../pageSections/story/landing/story_cards.php'; ?>
</main>

<script src="/js/story.js"></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>