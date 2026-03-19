<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */
?>

<section class="story-hero"
    style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.2) 100%), url('<?= htmlspecialchars($viewModel->heroImage, ENT_QUOTES, 'UTF-8') ?>');">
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
                <p class="story-hero__description">
                    <?= htmlspecialchars($viewModel->heroSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>