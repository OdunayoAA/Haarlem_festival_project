<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

?>

<section class="story-detail-top container">
    <?php if ($viewModel->backLabel !== '' && $viewModel->backHref !== ''): ?>
    <a class="story-detail-back" href="<?= htmlspecialchars($viewModel->backHref, ENT_QUOTES, 'UTF-8') ?>">
        &larr; <?= htmlspecialchars($viewModel->backLabel, ENT_QUOTES, 'UTF-8') ?>
    </a>
    <?php endif; ?>

    <div class="story-detail-hero">
        <figure class="story-detail-hero__media">
            <?php if ((string) $viewModel->event->hero_image !== ''): ?>
            <img src="<?= htmlspecialchars((string) $viewModel->event->hero_image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($viewModel->heroImageAlt, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <?php if ($viewModel->heroImageCaption !== ''): ?>
            <figcaption class="story-detail-hero__caption">
                <?= htmlspecialchars($viewModel->heroImageCaption, ENT_QUOTES, 'UTF-8') ?>
            </figcaption>
            <?php endif; ?>
        </figure>

        <div class="story-detail-hero__content">
            <?php if ($viewModel->event->title !== ''): ?>
            <h1><?= htmlspecialchars($viewModel->event->title, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php endif; ?>

            <div class="story-detail-copy story-detail-copy--hero">
                <span class="story-detail-copy__rail" aria-hidden="true"></span>
                <div class="story-detail-copy__body">
                    <?php if ($viewModel->heroParagraphOne !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->heroParagraphOne) ?></div>
                    <?php endif; ?>

                    <?php if ($viewModel->heroParagraphTwo !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->heroParagraphTwo) ?></div>
                    <?php endif; ?>

                    <?php if ($viewModel->heroParagraphThree !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->heroParagraphThree) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($viewModel->reserveLabel !== '' && $viewModel->reserveHref !== ''): ?>
            <a class="story-detail-button" href="<?= htmlspecialchars($viewModel->reserveHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($viewModel->reserveLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>


