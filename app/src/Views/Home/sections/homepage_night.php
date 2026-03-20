<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="hf-night py-4">
    <div class="hf-night-grid">
        <article class="hf-night-card hf-night-card--jazz">
            <div class="hf-night-jazz-head">
                <span class="hf-night-tag"><?= htmlspecialchars($viewModel->jazz->kicker, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <div class="hf-night-jazz-copy">
                <div>
                    <h4><?= htmlspecialchars($viewModel->jazz->title, ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= htmlspecialchars($viewModel->jazz->body, ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <?php if ($viewModel->jazz->buttonHref !== ''): ?>
                <a class="btn btn-light hf-pillbtn" href="<?= htmlspecialchars($viewModel->jazz->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->jazz->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="hf-night-jazz-bottom">
                <?php if ($viewModel->jazz->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->jazz->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->jazz->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </div>
        </article>

        <article class="hf-night-card hf-night-card--late">
            <div class="hf-night-late-top">
                <?php if ($viewModel->dance->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->dance->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->dance->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </div>

            <div class="hf-night-late-copy">
                <div>
                    <span class="hf-night-tag"><?= htmlspecialchars($viewModel->dance->kicker, ENT_QUOTES, 'UTF-8') ?></span>
                    <h4><?= htmlspecialchars($viewModel->dance->title, ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= htmlspecialchars($viewModel->dance->body, ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <?php if ($viewModel->dance->buttonHref !== ''): ?>
                <a class="btn btn-light hf-pillbtn" href="<?= htmlspecialchars($viewModel->dance->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->dance->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>
