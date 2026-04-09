<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
?>

<section class="story-hero">
    <?php if (($section->imageUrl ?? '') !== ''): ?>
    <img class="story-hero__background" src="<?= htmlspecialchars((string) $section->imageUrl, ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars(trim((string) ($content?->imageAlt ?? $section->title ?? '')), ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="story-hero__overlay">
        <div class="container">
            <div class="story-hero__content">
                <?php if (($content?->eyebrow ?? '') !== ''): ?>
                <p class="story-hero__eyebrow"><?= htmlspecialchars($content->eyebrow, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if (($section->title ?? '') !== ''): ?>
                <h1 class="story-hero__title"><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h1>
                <?php endif; ?>

                <?php if (($content?->subline ?? '') !== ''): ?>
                <p class="story-hero__subline"><?= htmlspecialchars($content->subline, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if (($content?->subtitle ?? '') !== ''): ?>
                <div class="story-hero__description"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->subtitle) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
