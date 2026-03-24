<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="py-4 pb-5">
    <article class="hf-locations">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="pad">
                    <?php if ($viewModel->locationsTitle !== ''): ?>
                    <h2 class="hf-locations-title"><?= htmlspecialchars($viewModel->locationsTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php endif; ?>

                    <?php if ($viewModel->locationsSubtitle !== ''): ?>
                    <p class="hf-locations-sub mt-3"><?= htmlspecialchars($viewModel->locationsSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($viewModel->locationsFilterHeading !== ''): ?>
                    <div class="hf-filter-head"><?= htmlspecialchars($viewModel->locationsFilterHeading, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <?php if ($viewModel->locationsFilterHelp !== ''): ?>
                    <div class="hf-filter-help"><?= htmlspecialchars($viewModel->locationsFilterHelp, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <div class="hf-filter-grid mb-3">
                        <?php foreach ($viewModel->locationFilters as $index => $filter): ?>
                        <button type="button" class="hf-filter-btn <?= $index === 0 ? 'is-active' : '' ?>">
                            <?= htmlspecialchars($filter, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="pad">
                    <div class="row g-3">
                        <?php foreach ($viewModel->locationNames as $locationName): ?>
                        <div class="col-md-6">
                            <div class="hf-map-card p-3 h-100">
                                <strong><?= htmlspecialchars($locationName, ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </article>
</section>
