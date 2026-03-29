<?php
/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$payload = homeSectionPayload($section);
$eyebrow = homeSectionText($payload, 'eyebrow');
$wordmark = homeSectionText($payload, 'wordmark');
$ribbonText = homeSectionText($payload, 'ribbonText');
$imageAlt = homeSectionText($payload, 'imageAlt');
$imagePath = homeSectionImagePath($section->imageUrl);
$heroLead = $wordmark !== '' ? mb_substr($wordmark, 0, 3) : '';
$heroTail = $wordmark !== '' ? mb_substr($wordmark, mb_strlen($heroLead)) : '';
?>

<section class="hf-hero hf-fullbleed">
    <?php if ($imagePath !== ''): ?>
    <div class="hf-hero-stage">
        <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <?php endif; ?>

    <div class="hf-hero-text">
        <div class="hf-hero-copy">
            <?php if ($eyebrow !== ''): ?>
            <p class="hf-hero-kicker"><?= htmlspecialchars($eyebrow, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($wordmark !== ''): ?>
            <div class="hf-hero-wordmark" aria-label="<?= htmlspecialchars($wordmark, ENT_QUOTES, 'UTF-8') ?>">
                <span class="hf-hero-wordmark__shadow"><?= htmlspecialchars($wordmark, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="hf-hero-wordmark__main">
                    <span><?= htmlspecialchars($heroLead, ENT_QUOTES, 'UTF-8') ?></span>
                    <span><?= htmlspecialchars($heroTail, ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </div>
            <?php endif; ?>

            <?php if ($ribbonText !== ''): ?>
            <p class="hf-hero-ribbon"><?= htmlspecialchars($ribbonText, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>