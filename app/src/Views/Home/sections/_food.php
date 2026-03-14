<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$food = $viewModel->food;
?>

<section class="hf-food mb-4">
    <div class="hf-food-bg" aria-hidden="true">
        <?php if ($food->backgroundWord !== ''): ?>
        <span><?= e_home($food->backgroundWord) ?></span>
        <span><?= e_home($food->backgroundWord) ?></span>
        <span><?= e_home($food->backgroundWord) ?></span>
        <?php endif; ?>
    </div>

    <div class="hf-food-float hf-food-float--a d-none d-md-block">
        <?php if ($food->imageLeftPath !== ''): ?>
        <img src="<?= e_home($food->imageLeftPath) ?>" alt="<?= e_home($food->imageLeftAlt) ?>" loading="lazy"
            decoding="async">
        <?php endif; ?>
    </div>

    <div class="hf-food-float hf-food-float--b d-none d-md-block">
        <?php if ($food->imageRightPath !== ''): ?>
        <img src="<?= e_home($food->imageRightPath) ?>" alt="<?= e_home($food->imageRightAlt) ?>" loading="lazy"
            decoding="async">
        <?php endif; ?>
    </div>

    <div class="hf-food-float hf-food-float--c d-none d-md-block">
        <?php if ($food->floatingImageOnePath !== ''): ?>
        <img src="<?= e_home($food->floatingImageOnePath) ?>" alt="<?= e_home($food->floatingImageOneAlt) ?>"
            loading="lazy" decoding="async">
        <?php endif; ?>
    </div>

    <div class="hf-food-float hf-food-float--d d-none d-md-block">
        <?php if ($food->floatingImageTwoPath !== ''): ?>
        <img src="<?= e_home($food->floatingImageTwoPath) ?>" alt="<?= e_home($food->floatingImageTwoAlt) ?>"
            loading="lazy" decoding="async">
        <?php endif; ?>
    </div>

    <div class="cardy">
        <div class="hf-food-pill d-none d-md-flex">
            <?php if ($food->imageLeftPath !== ''): ?>
            <img src="<?= e_home($food->imageLeftPath) ?>" alt="<?= e_home($food->imageLeftAlt) ?>" loading="lazy"
                decoding="async">
            <?php endif; ?>
        </div>

        <div class="hf-food-main">
            <?php if ($food->title !== ''): ?>
            <h4><?= e_home($food->title) ?></h4>
            <?php endif; ?>

            <?php if ($food->subtitle !== ''): ?>
            <div class="hf-food-sub"><?= e_home($food->subtitle) ?></div>
            <?php endif; ?>

            <?php if ($food->bodyHtml !== ''): ?>
            <div class="mt-2 hf-food-body">
                <?= $food->bodyHtml ?>
            </div>
            <?php endif; ?>

            <?php if ($food->buttonLabel !== '' && $food->buttonHref !== ''): ?>
            <a class="btn btn-warning btn-sm hf-pillbtn mt-2" href="<?= e_home($food->buttonHref) ?>">
                <?= e_home($food->buttonLabel) ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>