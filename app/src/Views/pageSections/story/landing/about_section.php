<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */


$aboutTitleHtml = strip_tags($viewModel->aboutTitle, '<span><strong><em><i><b><br>');
$paragraphs = [];

foreach ([$viewModel->aboutParagraphOne, $viewModel->aboutParagraphTwo] as $paragraph) {
    if (trim($paragraph) !== '') {
        $paragraphs[] = $paragraph;
    }
}

if ($paragraphs === [] && trim($viewModel->aboutBody) !== '') {
    $paragraphs[] = $viewModel->aboutBody;
}

$hasImageCard = $viewModel->aboutImageCardLabel !== '' || $viewModel->aboutImageCardTitle !== '';
$hasButton = $viewModel->aboutButtonLabel !== '' && $viewModel->aboutButtonHref !== '';
?>

<section class="story-about container">
    <div class="story-about__layout">
        <div class="story-about__media">
            <?php if ($viewModel->aboutImage !== ''): ?>
            <div class="story-about__image-wrap">
                <img src="<?= htmlspecialchars($viewModel->aboutImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->aboutImageAlt, ENT_QUOTES, 'UTF-8') ?>"
                    class="story-about__image">

                <?php if ($hasImageCard): ?>
                <div class="story-about__media-card">
                    <?php if ($viewModel->aboutImageCardLabel !== ''): ?>
                    <span class="story-about__media-label">
                        <?= htmlspecialchars($viewModel->aboutImageCardLabel, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php endif; ?>

                    <?php if ($viewModel->aboutImageCardTitle !== ''): ?>
                    <strong class="story-about__media-title">
                        <?= htmlspecialchars($viewModel->aboutImageCardTitle, ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="story-about__content">
            <?php if ($viewModel->aboutChipLabel !== ''): ?>
            <span class="story-chip"><?= htmlspecialchars($viewModel->aboutChipLabel, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <?php if ($aboutTitleHtml !== ''): ?>
            <h2><?= $aboutTitleHtml ?></h2>
            <?php endif; ?>

            <?php foreach ($paragraphs as $paragraph): ?>
            <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($paragraph) ?></div>
            <?php endforeach; ?>

            <?php if ($hasButton): ?>
            <div class="story-about__actions">
                <a class="story-button" href="<?= htmlspecialchars($viewModel->aboutButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->aboutButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>


