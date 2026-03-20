<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="py-4">
    <div class="row g-4">
        <div class="col-lg-6">
            <article class="hf-split h-100">
                <?php if ($viewModel->history->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->history->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->history->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="pad">
                    <?php if ($viewModel->history->kicker !== ''): ?>
                    <p class="hf-section-label"><?= htmlspecialchars($viewModel->history->kicker, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($viewModel->history->title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($viewModel->history->body, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if ($viewModel->history->buttonHref !== ''): ?>
                    <a class="btn btn-dark hf-pillbtn" href="<?= htmlspecialchars($viewModel->history->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($viewModel->history->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <?php endif; ?>
                </div>
            </article>
        </div>

        <div class="col-lg-6">
            <article class="hf-split h-100">
                <?php if ($viewModel->stories->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->stories->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->stories->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="pad">
                    <?php if ($viewModel->stories->kicker !== ''): ?>
                    <p class="hf-section-label"><?= htmlspecialchars($viewModel->stories->kicker, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($viewModel->stories->title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($viewModel->stories->body, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if ($viewModel->stories->buttonHref !== ''): ?>
                    <a class="btn btn-dark hf-pillbtn" href="<?= htmlspecialchars($viewModel->stories->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($viewModel->stories->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </div>
</section>
