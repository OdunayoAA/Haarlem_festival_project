<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$galleryImages = [
    ['src' => (string) ($content?->galleryImage1 ?? ''), 'alt' => (string) ($content?->galleryImage1Alt ?? '')],
    ['src' => (string) ($content?->galleryImage2 ?? ''), 'alt' => (string) ($content?->galleryImage2Alt ?? '')],
    ['src' => (string) ($content?->galleryImage3 ?? ''), 'alt' => (string) ($content?->galleryImage3Alt ?? '')],
    ['src' => (string) ($content?->galleryImage4 ?? ''), 'alt' => (string) ($content?->galleryImage4Alt ?? '')],
];

$hasInfoSection =
    ($content?->expectTitle ?? '') !== ''
    || ($content?->expectBody ?? '') !== ''
    || ($content?->budgetTitle ?? '') !== ''
    || ($content?->budgetBody ?? '') !== ''
    || (($content?->buttonLabel ?? '') !== '' && ($content?->buttonHref ?? '') !== '');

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
        <?php if (($content?->expectTitle ?? '') !== '' || ($content?->expectBody ?? '') !== ''): ?>
        <div class="story-info__block">
            <?php if (($content?->expectTitle ?? '') !== ''): ?>
            <h3><?= htmlspecialchars($content->expectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <?php if (($content?->expectBody ?? '') !== ''): ?>
            <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->expectBody) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (($content?->budgetTitle ?? '') !== '' || ($content?->budgetBody ?? '') !== ''): ?>
        <div class="story-info__block">
            <?php if (($content?->budgetTitle ?? '') !== ''): ?>
            <h3><?= htmlspecialchars($content->budgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <?php if (($content?->budgetBody ?? '') !== ''): ?>
            <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->budgetBody) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (($content?->buttonLabel ?? '') !== '' && ($content?->buttonHref ?? '') !== ''): ?>
        <div class="story-info__actions">
            <a class="story-button" href="<?= htmlspecialchars($content->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($content->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
