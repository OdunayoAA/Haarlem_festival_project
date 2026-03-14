<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$locations = $viewModel->locations;
?>

<section class="hf-locations mb-2">
    <div class="row g-0">
        <div class="col-12 col-lg-5">
            <div class="pad">
                <?php if ($locations->title !== ''): ?>
                <h3 class="hf-locations-title mb-1"><?= e_home($locations->title) ?></h3>
                <?php endif; ?>

                <?php if ($locations->subtitle !== ''): ?>
                <div class="hf-locations-sub mb-3"><?= e_home($locations->subtitle) ?></div>
                <?php endif; ?>

                <?php if ($locations->filterTitle !== ''): ?>
                <div class="hf-filter-head"><?= e_home($locations->filterTitle) ?></div>
                <?php endif; ?>

                <?php if ($locations->filterHelp !== ''): ?>
                <div class="hf-filter-help"><?= e_home($locations->filterHelp) ?></div>
                <?php endif; ?>

                <?php if ($locations->filterLabels !== []): ?>
                <div class="hf-filter-grid mb-3">
                    <?php foreach ($locations->filterLabels as $index => $label): ?>
                    <button type="button" class="hf-filter-btn <?= $index === 0 ? 'is-active' : '' ?>">
                        <?= e_home($label) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if ($locations->bodyHtml !== ''): ?>
                <div class="hf-locations-copy">
                    <?= $locations->bodyHtml ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="p-2 p-lg-3">
                <div class="hf-map-card">
                    <?php if ($locations->mapImagePath !== ''): ?>
                    <img src="<?= e_home($locations->mapImagePath) ?>" alt="<?= e_home($locations->mapImageAlt) ?>"
                        loading="lazy" decoding="async" class="hf-map">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>