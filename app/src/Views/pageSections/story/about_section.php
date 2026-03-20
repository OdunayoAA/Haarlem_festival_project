<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

$aboutTitleHtml = strip_tags($viewModel->aboutTitle, '<span><strong><em><i><b><br>');
$galleryImages = [
    ['src' => $viewModel->aboutGalleryImage1, 'alt' => $viewModel->aboutGalleryImage1Alt],
    ['src' => $viewModel->aboutGalleryImage2, 'alt' => $viewModel->aboutGalleryImage2Alt],
    ['src' => $viewModel->aboutGalleryImage3, 'alt' => $viewModel->aboutGalleryImage3Alt],
    ['src' => $viewModel->aboutGalleryImage4, 'alt' => $viewModel->aboutGalleryImage4Alt],
];
?>

<section class="story-about container">
    <div class="story-about__left">
        <?php if ($viewModel->aboutImage !== ''): ?>
        <img src="<?= htmlspecialchars($viewModel->aboutImage, ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($viewModel->aboutImageAlt, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>

        <?php if ($viewModel->aboutMainImageCaption !== ''): ?>
        <div class="story-about__caption"><?= htmlspecialchars($viewModel->aboutMainImageCaption, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
    </div>

    <div class="story-about__right">
        <div class="story-about__intro">
            <?php if ($viewModel->aboutChipLabel !== ''): ?>
            <span class="story-chip"><?= htmlspecialchars($viewModel->aboutChipLabel, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <?php if ($aboutTitleHtml !== ''): ?>
            <h2><?= $aboutTitleHtml ?></h2>
            <?php endif; ?>

            <?php if ($viewModel->aboutParagraphOne !== ''): ?>
            <p><?= htmlspecialchars($viewModel->aboutParagraphOne, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($viewModel->aboutParagraphTwo !== ''): ?>
            <p><?= htmlspecialchars($viewModel->aboutParagraphTwo, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($viewModel->aboutParagraphOne === '' && $viewModel->aboutParagraphTwo === '' && $viewModel->aboutBody !== ''): ?>
            <p><?= htmlspecialchars($viewModel->aboutBody, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($viewModel->aboutButtonLabel !== '' && $viewModel->aboutButtonHref !== '') || ($viewModel->aboutSecondaryButtonLabel !== '' && $viewModel->aboutSecondaryButtonHref !== '')): ?>
            <div class="story-about__actions">
                <?php if ($viewModel->aboutButtonLabel !== '' && $viewModel->aboutButtonHref !== ''): ?>
                <a class="story-button" href="<?= htmlspecialchars($viewModel->aboutButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->aboutButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>

                <?php if ($viewModel->aboutSecondaryButtonLabel !== '' && $viewModel->aboutSecondaryButtonHref !== ''): ?>
                <a class="story-button story-button--secondary"
                    href="<?= htmlspecialchars($viewModel->aboutSecondaryButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->aboutSecondaryButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="story-about__details">
            <div class="story-mini-grid">
                <?php foreach ($galleryImages as $galleryImage): ?>
                <?php if ($galleryImage['src'] !== ''): ?>
                <img src="<?= htmlspecialchars($galleryImage['src'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryImage['alt'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="story-about__info">
                <?php if ($viewModel->aboutExpectTitle !== ''): ?>
                <h3><?= htmlspecialchars($viewModel->aboutExpectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>

                <?php if ($viewModel->aboutExpectBody !== ''): ?>
                <p><?= htmlspecialchars($viewModel->aboutExpectBody, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($viewModel->aboutBudgetTitle !== ''): ?>
                <h3><?= htmlspecialchars($viewModel->aboutBudgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>

                <?php if ($viewModel->aboutBudgetBody !== ''): ?>
                <p><?= htmlspecialchars($viewModel->aboutBudgetBody, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
