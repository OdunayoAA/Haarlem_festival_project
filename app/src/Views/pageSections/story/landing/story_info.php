<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

$galleryImages = [
    ['src' => $viewModel->infoGalleryImage1, 'alt' => $viewModel->infoGalleryImage1Alt],
    ['src' => $viewModel->infoGalleryImage2, 'alt' => $viewModel->infoGalleryImage2Alt],
    ['src' => $viewModel->infoGalleryImage3, 'alt' => $viewModel->infoGalleryImage3Alt],
    ['src' => $viewModel->infoGalleryImage4, 'alt' => $viewModel->infoGalleryImage4Alt],
];

$hasInfoSection =
    $viewModel->infoExpectTitle !== ''
    || $viewModel->infoExpectBody !== ''
    || $viewModel->infoBudgetTitle !== ''
    || $viewModel->infoBudgetBody !== ''
    || ($viewModel->infoButtonLabel !== '' && $viewModel->infoButtonHref !== '');

foreach ($galleryImages as $galleryImage) {
    if ($galleryImage['src'] !== '') {
        $hasInfoSection = true;
        break;
    }
}

if (!$hasInfoSection) {
    return;
}
?>

<section class="story-info container">
    <div class="story-info__grid">
        <?php foreach ($galleryImages as $galleryImage): ?>
        <?php if ($galleryImage['src'] !== ''): ?>
        <div class="story-info__grid-item">
            <img src="<?= htmlspecialchars($galleryImage['src'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($galleryImage['alt'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="story-info__content">
        <?php if ($viewModel->infoExpectTitle !== '' || $viewModel->infoExpectBody !== ''): ?>
        <div class="story-info__block">
            <?php if ($viewModel->infoExpectTitle !== ''): ?>
            <h3><?= htmlspecialchars($viewModel->infoExpectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <?php if ($viewModel->infoExpectBody !== ''): ?>
            <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->infoExpectBody) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->infoBudgetTitle !== '' || $viewModel->infoBudgetBody !== ''): ?>
        <div class="story-info__block">
            <?php if ($viewModel->infoBudgetTitle !== ''): ?>
            <h3><?= htmlspecialchars($viewModel->infoBudgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <?php if ($viewModel->infoBudgetBody !== ''): ?>
            <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->infoBudgetBody) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->infoButtonLabel !== '' && $viewModel->infoButtonHref !== ''): ?>
        <div class="story-info__actions">
            <a class="story-button" href="<?= htmlspecialchars($viewModel->infoButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($viewModel->infoButtonLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
