<?php

/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$payload = homeSectionPayload($section);
$primaryImage = homeSectionImagePath($section->imageUrl);
$secondaryImage = homeSectionImagePath(homeSectionText($payload, 'secondaryImage'));
$daysLabel = homeSectionText($payload, 'statsDaysLabel');
$eventsLabel = homeSectionText($payload, 'statsEventsLabel');
$venuesLabel = homeSectionText($payload, 'statsVenuesLabel');
$bodyHtml = homeSectionText($payload, 'body');
?>
<section class="row g-5 align-items-center py-5 hf-home-intro-section">
    <div class="col-lg-6">
        <div class="hf-stats2">
            <article class="hf-card hf-card--stat hf-days">
                <span class="num"><?= htmlspecialchars((string) $section->dayCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($daysLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img1">
                <?php if ($primaryImage !== ''): ?>
                    <img src="<?= htmlspecialchars($primaryImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-events">
                <span class="num"><?= htmlspecialchars((string) $section->eventTypeCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($eventsLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img2">
                <?php if ($secondaryImage !== ''): ?>
                    <img src="<?= htmlspecialchars($secondaryImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-venues">
               <span class="num"><?= $section->venueCount >= 20 ? '20+' : htmlspecialchars((string) $section->venueCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($venuesLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>
        </div>
    </div>

    <div class="col-lg-6">
        <article class="hf-about">
            <?php if (($section->labelText ?? '') !== ''): ?>
                <p class="hf-section-label"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($section->title ?? '') !== ''): ?>
                <h2><?php
                    $titleText = htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8');
                    $accentWord = htmlspecialchars((string) ($section->subtitle ?? ''), ENT_QUOTES, 'UTF-8');
                    if ($accentWord !== '') {
                        $titleText = str_replace($accentWord, '<span class="accent">' . $accentWord . '</span>', $titleText);
                    }
                    echo $titleText;
                    ?></h2>
            <?php endif; ?>

            <?php if ($bodyHtml !== ''): ?>
                <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($bodyHtml) ?></div>
            <?php endif; ?>
        </article>
    </div>
</section>