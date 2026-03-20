<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="hf-food py-5">
    <div class="hf-food-bg" aria-hidden="true">
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
    </div>

    <div class="cardy">
        <?php if ($viewModel->yummy->imagePath !== ''): ?>
        <div class="hf-food-pill">
            <img src="<?= htmlspecialchars($viewModel->yummy->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($viewModel->yummy->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <?php endif; ?>

        <div class="hf-food-main">
            <?php if ($viewModel->yummy->kicker !== ''): ?>
            <p class="hf-section-label mb-2"><?= htmlspecialchars($viewModel->yummy->kicker, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <h4><?= htmlspecialchars($viewModel->yummy->title, ENT_QUOTES, 'UTF-8') ?></h4>
            <p class="hf-food-sub"><?= htmlspecialchars($viewModel->yummy->body, ENT_QUOTES, 'UTF-8') ?></p>
            <?php if ($viewModel->yummy->buttonHref !== ''): ?>
            <a class="btn btn-dark hf-pillbtn mt-3" href="<?= htmlspecialchars($viewModel->yummy->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($viewModel->yummy->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>
