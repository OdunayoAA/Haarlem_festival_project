<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$heroTitle = preg_replace('/\s+/', '', (string) $viewModel->hero->title) ?? '';
$heroLead = mb_substr($heroTitle, 0, min(3, mb_strlen($heroTitle)));
$heroTail = mb_substr($heroTitle, mb_strlen($heroLead));
$heroRibbon = trim((string) $viewModel->hero->subtitle);
?>
<section class="hf-hero hf-fullbleed">
    <?php if ($viewModel->hero->imagePath !== ''): ?>
    <div class="hf-hero-stage">
        <img src="<?= htmlspecialchars($viewModel->hero->imagePath, ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($viewModel->hero->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <?php endif; ?>

    <div class="hf-hero-text">
        <div class="hf-hero-copy">
            <?php if ($viewModel->hero->kicker !== ''): ?>
            <p class="kicker"><?= htmlspecialchars($viewModel->hero->kicker, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($heroTitle !== ''): ?>
            <div class="hf-hero-wordmark" aria-label="<?= htmlspecialchars($viewModel->hero->title, ENT_QUOTES, 'UTF-8') ?>">
                <span class="hf-hero-wordmark__shadow"><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="hf-hero-wordmark__main">
                    <span><?= htmlspecialchars($heroLead, ENT_QUOTES, 'UTF-8') ?></span>
                    <span><?= htmlspecialchars($heroTail, ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($heroRibbon !== ''): ?>
        <div class="hf-hero-ribbon"><?= htmlspecialchars($heroRibbon, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
    </div>
</section>
