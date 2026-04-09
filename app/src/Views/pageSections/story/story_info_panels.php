<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$hasInfoPanels =
    ($content?->leftInfoTitle ?? '') !== ''
    || ($content?->leftInfoBody ?? '') !== ''
    || ($content?->leftInfoNote ?? '') !== ''
    || ($content?->rightInfoTitle ?? '') !== ''
    || ($content?->rightInfoBody ?? '') !== '';

if (!$hasInfoPanels) {
    return;
}
?>

<section class="story-detail-info container">
    <article class="story-detail-panel story-detail-panel--info">
        <?php if (($content?->leftInfoTitle ?? '') !== ''): ?>
        <h2><?= htmlspecialchars($content->leftInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if (($content?->leftInfoBody ?? '') !== ''): ?>
        <div class="story-detail-copy story-detail-copy--panel">
            <span class="story-detail-copy__rail" aria-hidden="true"></span>
            <div class="story-detail-copy__body">
                <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->leftInfoBody) ?></div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (($content?->leftInfoNote ?? '') !== ''): ?>
        <div class="story-detail-note"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->leftInfoNote) ?></div>
        <?php endif; ?>
    </article>

    <article class="story-detail-panel story-detail-panel--info">
        <?php if (($content?->rightInfoTitle ?? '') !== ''): ?>
        <h2><?= htmlspecialchars($content->rightInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if (($content?->rightInfoBody ?? '') !== ''): ?>
        <div class="story-detail-copy story-detail-copy--panel">
            <span class="story-detail-copy__rail" aria-hidden="true"></span>
            <div class="story-detail-copy__body">
                <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->rightInfoBody) ?></div>
            </div>
        </div>
        <?php endif; ?>
    </article>
</section>
