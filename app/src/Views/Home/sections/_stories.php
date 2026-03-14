<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$stories = $viewModel->stories;
?>

<section class="row g-3 align-items-stretch mb-4">
    <div class="col-12 col-lg-6">
        <div class="hf-split h-100">
            <div class="pad">
                <?php if ($stories->kicker !== ''): ?>
                <div class="hf-section-label mb-2"><?= e_home($stories->kicker) ?></div>
                <?php endif; ?>

                <?php if ($stories->title !== ''): ?>
                <h3 class="mb-2"><?= nl2br(e_home($stories->title)) ?></h3>
                <?php endif; ?>

                <?php if ($stories->body !== ''): ?>
                <div class="text-secondary mb-3" style="max-width: 70ch;">
                    <?= $stories->body ?>
                </div>
                <?php endif; ?>

                <?php if ($stories->buttonLabel !== '' && $stories->buttonHref !== ''): ?>
                <a class="btn btn-warning hf-pillbtn" href="<?= e_home($stories->buttonHref) ?>">
                    <?= e_home($stories->buttonLabel) ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="hf-split h-100">
            <?php if ($stories->imagePath !== ''): ?>
            <img src="<?= e_home($stories->imagePath) ?>" alt="<?= e_home($stories->imageAlt) ?>" loading="lazy"
                decoding="async" style="min-height:260px;">
            <?php endif; ?>
        </div>
    </div>
</section>