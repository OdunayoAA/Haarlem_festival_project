<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="pt-0 pb-4 flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/sections/homepage_hero.php'; ?>

    <div class="container hf-wrap">
        <?php require __DIR__ . '/sections/homepage_stats_about.php'; ?>
        <?php require __DIR__ . '/sections/homepage_experience.php'; ?>
        <?php require __DIR__ . '/sections/homepage_story_blocks.php'; ?>
        <?php require __DIR__ . '/sections/homepage_night.php'; ?>
        <?php require __DIR__ . '/sections/homepage_yummy.php'; ?>
        <?php require __DIR__ . '/sections/homepage_locations.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
