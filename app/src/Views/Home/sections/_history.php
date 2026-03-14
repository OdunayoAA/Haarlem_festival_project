<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$history = $viewModel->history;
?>

<section class="hf-split mb-4">
    <div class="row g-0">
        <div class="col-12 col-lg-5">
            <?php if ($history->imagePath !== ''): ?>
            <img src="<?= e_home($history->imagePath) ?>" alt="<?= e_home($history->imageAlt) ?>" loading="lazy"
                decoding="async" style="min-height:220px;">
            <?php endif; ?>
        </div>

        <div class="col-12 col-lg-7">
            <div class="pad">
                <?php if ($history->kicker !== ''): ?>
                <div class="hf-section-label mb-2"><?= e_home($history->kicker) ?></div>
                <?php endif; ?>

                <?php if ($history->title !== ''): ?>
                <h3 class="mb-2"><?= e_home($history->title) ?></h3>
                <?php endif; ?>

                <?php if ($history->body !== ''): ?>
                <div class="text-secondary mb-3" style="max-width: 70ch;">
                    <?= $history->body ?>
                </div>
                <?php endif; ?>

                <?php if ($history->buttonLabel !== '' && $history->buttonHref !== ''): ?>
                <a class="btn btn-warning hf-pillbtn" href="<?= e_home($history->buttonHref) ?>">
                    <?= e_home($history->buttonLabel) ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>