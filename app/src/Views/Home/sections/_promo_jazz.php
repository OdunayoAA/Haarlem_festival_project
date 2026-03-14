<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$promoJazz = $viewModel->promoJazz;
?>

<section class="hf-night mb-4">
    <div class="hf-night-grid">
        <article class="hf-night-card hf-night-card--jazz">
            <div class="hf-night-jazz-head">
                <?php if ($promoJazz->kicker !== ''): ?>
                <span class="hf-night-tag"><?= e_home($promoJazz->kicker) ?></span>
                <?php endif; ?>

                <?php if ($promoJazz->buttonLabel !== '' && $promoJazz->buttonHref !== ''): ?>
                <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e_home($promoJazz->buttonHref) ?>">
                    <?= e_home($promoJazz->buttonLabel) ?>
                </a>
                <?php endif; ?>
            </div>

            <?php if ($promoJazz->title !== ''): ?>
            <h4><?= e_home($promoJazz->title) ?></h4>
            <?php endif; ?>

            <?php if ($promoJazz->body !== ''): ?>
            <div class="hf-night-jazz-copy">
                <p class="mb-0"><?= e_home($promoJazz->body) ?></p>
            </div>
            <?php endif; ?>

            <div class="hf-night-jazz-bottom">
                <?php if ($promoJazz->imagePath !== ''): ?>
                <img src="<?= e_home($promoJazz->imagePath) ?>" alt="<?= e_home($promoJazz->imageAlt) ?>" loading="lazy"
                    decoding="async">
                <?php endif; ?>
            </div>
        </article>

        <?php require __DIR__ . '/_promo_late.php'; ?>
    </div>
</section>