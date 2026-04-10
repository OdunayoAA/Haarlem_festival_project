<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$aboutTitleHtml = strip_tags((string) ($section->title ?? ''), '<span><strong><em><i><b><br>');
$hasImageCard = ($content?->imageCardLabel ?? '') !== '' || ($section->subtitle ?? '') !== '';
$hasButton = ($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== '';
?>

<section class="story-about container">
    <div class="story-about__layout">
        <div class="story-about__media">
            <?php if (($section->imageUrl ?? '') !== ''): ?>
            <div class="story-about__image-wrap">
                <img src="<?= htmlspecialchars((string) $section->imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars(trim((string) ($content?->imageAlt ?? $section->title ?? '')), ENT_QUOTES, 'UTF-8') ?>"
                    class="story-about__image">

                <?php if ($hasImageCard): ?>
                <div class="story-about__media-card">
                    <?php if (($content?->imageCardLabel ?? '') !== ''): ?>
                    <span class="story-about__media-label">
                        <?= htmlspecialchars($content->imageCardLabel, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php endif; ?>

                    <?php if (($section->subtitle ?? '') !== ''): ?>
                    <strong class="story-about__media-title">
                        <?= htmlspecialchars((string) $section->subtitle, ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="story-about__content">
            <?php if (($section->labelText ?? '') !== ''): ?>
            <span class="story-chip"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <?php if ($aboutTitleHtml !== ''): ?>
            <h2><?= $aboutTitleHtml ?></h2>
            <?php endif; ?>

            <?php if (($content?->body ?? '') !== ''): ?>
            <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->body) ?></div>
            <?php endif; ?>

            <?php if ($hasButton): ?>
            <div class="story-about__actions">
                <a class="story-button"
                    href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
