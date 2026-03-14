<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="pt-0 pb-4 flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/sections/_hero.php'; ?>

    <div class="container hf-wrap">
        <?php require __DIR__ . '/sections/_stats.php'; ?>
        <?php require __DIR__ . '/sections/_about.php'; ?>
        <?php require __DIR__ . '/sections/_explore.php'; ?>
        <?php require __DIR__ . '/sections/_history.php'; ?>
        <?php require __DIR__ . '/sections/_stories.php'; ?>
        <?php require __DIR__ . '/sections/_promo_jazz.php'; ?>
        <?php require __DIR__ . '/sections/_promo_late.php'; ?>
        <?php require __DIR__ . '/sections/_food.php'; ?>
        <?php require __DIR__ . '/sections/_locations.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>