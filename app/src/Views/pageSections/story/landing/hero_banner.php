<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

?>

<section class="story-hero">
    <?php if ($viewModel->heroImage !== ''): ?>
    <img class="story-hero__background" src="<?= htmlspecialchars($viewModel->heroImage, ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($viewModel->heroImageAlt, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="story-hero__overlay">
        <div class="container">
            <div class="story-hero__content">
                <?php if ($viewModel->heroEyebrow !== ''): ?>
                <p class="story-hero__eyebrow"><?= htmlspecialchars($viewModel->heroEyebrow, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($viewModel->heroTitle !== ''): ?>
                <h1 class="story-hero__title"><?= htmlspecialchars($viewModel->heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                <?php endif; ?>

                <?php if ($viewModel->heroSubline !== ''): ?>
                <p class="story-hero__subline"><?= htmlspecialchars($viewModel->heroSubline, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($viewModel->heroSubtitle !== ''): ?>
                <div class="story-hero__description"><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->heroSubtitle) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


