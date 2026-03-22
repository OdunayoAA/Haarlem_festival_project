<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

?>
<section class="row g-5 align-items-center py-5">
    <div class="col-lg-6">
        <div class="hf-stats2">
            <article class="hf-card hf-card--stat hf-days">
                <span class="num"><?= htmlspecialchars((string) $viewModel->stats->days, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($viewModel->stats->daysLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img1">
                <?php if ($viewModel->stats->imageLeftPath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->stats->imageLeftPath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->stats->imageLeftAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-events">
                <span class="num"><?= htmlspecialchars((string) $viewModel->stats->eventCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($viewModel->stats->eventsLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img2">
                <?php if ($viewModel->stats->imageRightPath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->stats->imageRightPath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->stats->imageRightAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-venues">
                <span class="num"><?= htmlspecialchars($viewModel->stats->venueCountLabel, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($viewModel->stats->venuesLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>
        </div>
    </div>

    <div class="col-lg-6">
        <article class="hf-about">
            <?php if ($viewModel->about->kicker !== ''): ?>
            <p class="hf-section-label"><?= htmlspecialchars($viewModel->about->kicker, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <h2><?= htmlspecialchars($viewModel->about->title, ENT_QUOTES, 'UTF-8') ?></h2>

            <?php if ($viewModel->about->bodyHtml !== ''): ?>
            <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->about->bodyHtml) ?></div>
            <?php endif; ?>
        </article>
    </div>
</section>


