<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$stats = $viewModel->stats;
?>

<section class="row g-4 align-items-start mb-4 hf-intro">
    <div class="col-12 col-lg-5">
        <div class="hf-stats2">
            <div class="hf-card hf-card--stat hf-days">
                <div class="num"><?= (int) $stats->days ?></div>
                <?php if ($stats->daysLabel !== ''): ?>
                <div class="label"><?= e_home($stats->daysLabel) ?></div>
                <?php endif; ?>
            </div>

            <div class="hf-card hf-card--img hf-img1">
                <?php if ($stats->imageLeftPath !== ''): ?>
                <img src="<?= e_home($stats->imageLeftPath) ?>" alt="<?= e_home($stats->imageLeftAlt) ?>" loading="lazy"
                    decoding="async">
                <?php endif; ?>
            </div>

            <div class="hf-card hf-card--stat hf-events">
                <div class="num"><?= (int) $stats->eventCount ?></div>
                <?php if ($stats->eventsLabel !== ''): ?>
                <div class="label"><?= e_home($stats->eventsLabel) ?></div>
                <?php endif; ?>
            </div>

            <div class="hf-card hf-card--img hf-img2">
                <?php if ($stats->imageRightPath !== ''): ?>
                <img src="<?= e_home($stats->imageRightPath) ?>" alt="<?= e_home($stats->imageRightAlt) ?>"
                    loading="lazy" decoding="async">
                <?php endif; ?>
            </div>

            <div class="hf-card hf-card--stat hf-venues">
                <?php if ($stats->venueCountLabel !== ''): ?>
                <div class="num"><?= e_home($stats->venueCountLabel) ?></div>
                <?php endif; ?>

                <?php if ($stats->venuesLabel !== ''): ?>
                <div class="label"><?= e_home($stats->venuesLabel) ?></div>
                <?php endif; ?>

                <?php if ($stats->venueCountSubLabel !== ''): ?>
                <div class="label"><?= e_home($stats->venueCountSubLabel) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>