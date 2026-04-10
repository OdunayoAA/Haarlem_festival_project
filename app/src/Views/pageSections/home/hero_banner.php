<?php

/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeHeroViewModel;

$vm         = HomeHeroViewModel::fromSection($section);
$eyebrow    = $vm->eyebrow;
$wordmark   = $vm->wordmark;
$heroLead   = $vm->heroLead;
$heroTail   = $vm->heroTail;
$ribbonText = $vm->ribbonText;
$imageAlt   = $vm->imageAlt;
$imagePath  = $vm->imagePath;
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
