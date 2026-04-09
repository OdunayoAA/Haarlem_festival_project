<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$cards = $section->storyCards;
$filters = $section->storyFilters;
$hasBottomCta =
    ($content?->bottomCtaEyebrow ?? '') !== ''
    || ($content?->bottomCtaTitle ?? '') !== ''
    || ($content?->bottomCtaBody ?? '') !== ''
    || (($content?->bottomCtaButtonLabel ?? '') !== '' && ($content?->bottomCtaButtonHref ?? '') !== '');

$filtersAriaLabel = trim((string) ($content?->filtersLabel ?? ''));
?>

<section id="story-highlights" class="story-highlights container">
    <?php if (($section->title ?? '') !== ''): ?>
    <h2><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php endif; ?>

    <?php if (($content?->introBody ?? '') !== ''): ?>
    <div class="story-highlights__intro">
        <?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->introBody) ?>
    </div>
    <?php endif; ?>

    <?php if ($filters !== []): ?>
    <div class="story-filters"<?= $filtersAriaLabel !== '' ? ' aria-label="' . htmlspecialchars($filtersAriaLabel, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
        <?php if (($content?->filtersLabel ?? '') !== ''): ?>
        <span><?= htmlspecialchars($content->filtersLabel, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>

        <?php foreach ($filters as $index => $filter): ?>
        <button type="button"
            data-story-filter="<?= htmlspecialchars($filter->key, ENT_QUOTES, 'UTF-8') ?>"
            class="<?= $index === 0 ? 'active' : '' ?>">
            <?= htmlspecialchars($filter->label, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="story-cards" data-story-cards>
        <?php foreach ($cards as $card): ?>
        <article class="story-card"
            data-story-day="<?= htmlspecialchars(strtolower(implode(',', $card->dayFilters)), ENT_QUOTES, 'UTF-8') ?>"
            data-story-language="<?= htmlspecialchars(strtolower(implode(',', $card->languageFilters)), ENT_QUOTES, 'UTF-8') ?>"
            data-story-age="<?= htmlspecialchars(strtolower($card->ageFilter), ENT_QUOTES, 'UTF-8') ?>">
            <?php if ($card->image !== ''): ?>
            <img src="<?= htmlspecialchars($card->image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($card->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="story-card__body">
                <?php if ($card->meta !== '' || $card->price !== ''): ?>
                <p class="story-card__meta">
                    <?= htmlspecialchars($card->meta, ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($card->price !== ''): ?>
                    <span><?= htmlspecialchars($card->price, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </p>
                <?php endif; ?>

                <?php if ($card->title !== ''): ?>
                <h4><?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?></h4>
                <?php endif; ?>

                <div class="story-card__details">
                    <?php if ($card->time !== ''): ?>
                    <p class="story-card__detail">
                        <?php if (($content?->timeLabel ?? '') !== ''): ?>
                        <span class="story-card__detail-label"><?= htmlspecialchars($content->timeLabel, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($card->time, ENT_QUOTES, 'UTF-8') ?></span>
                    </p>
                    <?php endif; ?>

                    <?php if ($card->location !== ''): ?>
                    <p class="story-card__detail">
                        <?php if (($content?->locationLabel ?? '') !== ''): ?>
                        <span class="story-card__detail-label"><?= htmlspecialchars($content->locationLabel, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($card->location, ENT_QUOTES, 'UTF-8') ?></span>
                    </p>
                    <?php endif; ?>
                </div>

                <?php if ($card->actionLabel !== '' && $card->href !== ''): ?>
                <a href="<?= htmlspecialchars($card->href, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($card->actionLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php if ($hasBottomCta): ?>
    <article class="story-bottom-cta">
        <div class="story-bottom-cta__copy">
            <?php if (($content?->bottomCtaEyebrow ?? '') !== ''): ?>
            <p class="story-bottom-cta__eyebrow"><?= htmlspecialchars($content->bottomCtaEyebrow, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($content?->bottomCtaTitle ?? '') !== ''): ?>
            <strong><?= htmlspecialchars($content->bottomCtaTitle, ENT_QUOTES, 'UTF-8') ?></strong>
            <?php endif; ?>

            <?php if (($content?->bottomCtaBody ?? '') !== ''): ?>
            <div class="story-bottom-cta__body">
                <?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->bottomCtaBody) ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if (($content?->bottomCtaButtonLabel ?? '') !== '' && ($content?->bottomCtaButtonHref ?? '') !== ''): ?>
        <a href="<?= htmlspecialchars($content->bottomCtaButtonHref, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($content->bottomCtaButtonLabel, ENT_QUOTES, 'UTF-8') ?>
        </a>
        <?php endif; ?>
    </article>
    <?php endif; ?>
</section>

<script src="/js/story.js"></script>
