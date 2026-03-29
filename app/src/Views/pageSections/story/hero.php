<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$event = $section->event;
?>

<section class="story-detail-top container">
    <?php if (($content?->backLabel ?? '') !== '' && ($content?->backHref ?? '') !== ''): ?>
    <a class="story-detail-back" href="<?= htmlspecialchars($content->backHref, ENT_QUOTES, 'UTF-8') ?>">
        &larr; <?= htmlspecialchars($content->backLabel, ENT_QUOTES, 'UTF-8') ?>
    </a>
    <?php endif; ?>

    <div class="story-detail-hero">
        <figure class="story-detail-hero__media">
            <?php if (($section->imageUrl ?? '') !== ''): ?>
            <img src="<?= htmlspecialchars((string) $section->imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars(trim((string) ($content?->imageAlt ?? $event?->title ?? '')), ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <?php if (($content?->imageCaption ?? '') !== ''): ?>
            <figcaption class="story-detail-hero__caption">
                <?= htmlspecialchars($content->imageCaption, ENT_QUOTES, 'UTF-8') ?>
            </figcaption>
            <?php endif; ?>
        </figure>

        <div class="story-detail-hero__content">
            <?php if (($event?->title ?? '') !== ''): ?>
            <h1><?= htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php endif; ?>

            <div class="story-detail-copy story-detail-copy--hero">
                <span class="story-detail-copy__rail" aria-hidden="true"></span>
                <div class="story-detail-copy__body">
                    <?php if (($content?->paragraphOne ?? '') !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($content->paragraphOne) ?></div>
                    <?php endif; ?>

                    <?php if (($content?->paragraphTwo ?? '') !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($content->paragraphTwo) ?></div>
                    <?php endif; ?>

                    <?php if (($content?->paragraphThree ?? '') !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($content->paragraphThree) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (($content?->reserveLabel ?? '') !== ''): ?>
            <a class="story-detail-button" href="<?= htmlspecialchars((string) ($content->reserveHref !== '' ? $content->reserveHref : '/cart?event=' . urlencode((string) ($event?->id ?? 0))), ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($content->reserveLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>
