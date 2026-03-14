<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$explore = $viewModel->explore;

$tiles = [
    $explore->tileA,
    $explore->tileB,
    $explore->tileC,
    $explore->tileD,
];
?>

<section class="hf-maroon mb-4">
    <div class="row g-3 align-items-start">
        <div class="col-12 col-lg-6">
            <?php if ($explore->kicker !== ''): ?>
            <div class="hf-section-label text-white-50 mb-2"><?= e_home($explore->kicker) ?></div>
            <?php endif; ?>

            <?php if ($explore->title !== ''): ?>
            <h3 class="mb-2" style="font-weight:900;">
                <?= nl2br(e_home($explore->title)) ?>
            </h3>
            <?php endif; ?>

            <?php if ($explore->bodyHtml !== ''): ?>
            <div class="text-white-50 mb-3" style="max-width: 62ch;">
                <?= $explore->bodyHtml ?>
            </div>
            <?php endif; ?>

            <?php if ($explore->buttonLabel !== '' && $explore->buttonHref !== ''): ?>
            <a class="btn btn-warning hf-pillbtn" href="<?= e_home($explore->buttonHref) ?>">
                <?= e_home($explore->buttonLabel) ?>
            </a>
            <?php endif; ?>
        </div>

        <div class="col-12 col-lg-6">
            <div class="hf-mini-grid">
                <?php foreach ($tiles as $tile): ?>
                <?php if ($tile->mode === 'text'): ?>
                <div class="hf-mini plain">
                    <?= e_home($tile->text) ?>
                </div>
                <?php else: ?>
                <div class="hf-mini">
                    <?php if ($tile->imagePath !== ''): ?>
                    <img src="<?= e_home($tile->imagePath) ?>" alt="<?= e_home($tile->imageAlt) ?>" loading="lazy"
                        decoding="async">
                    <?php endif; ?>

                    <?php if ($tile->text !== ''): ?>
                    <div class="txt"><?= e_home($tile->text) ?></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>