<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$promoLate = $viewModel->promoLate;
?>

<article class="hf-night-card hf-night-card--late">
    <div class="hf-night-late-top">
        <?php if ($promoLate->imagePath !== ''): ?>
        <img src="<?= e_home($promoLate->imagePath) ?>" alt="<?= e_home($promoLate->imageAlt) ?>" loading="lazy"
            decoding="async">
        <?php endif; ?>

        <div class="hf-night-late-head">
            <?php if ($promoLate->kicker !== ''): ?>
            <span class="hf-night-tag"><?= e_home($promoLate->kicker) ?></span>
            <?php endif; ?>

            <?php if ($promoLate->title !== ''): ?>
            <h4><?= e_home($promoLate->title) ?></h4>
            <?php endif; ?>
        </div>
    </div>

    <div class="hf-night-late-copy">
        <?php if ($promoLate->body !== ''): ?>
        <p class="mb-0"><?= e_home($promoLate->body) ?></p>
        <?php endif; ?>

        <?php if ($promoLate->buttonLabel !== '' && $promoLate->buttonHref !== ''): ?>
        <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e_home($promoLate->buttonHref) ?>">
            <?= e_home($promoLate->buttonLabel) ?>
        </a>
        <?php endif; ?>
    </div>
</article>