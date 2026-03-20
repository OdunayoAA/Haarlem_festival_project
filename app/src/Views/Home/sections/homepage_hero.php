<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="hf-hero hf-fullbleed">
    <?php if ($viewModel->hero->imagePath !== ''): ?>
    <img src="<?= htmlspecialchars($viewModel->hero->imagePath, ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($viewModel->hero->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="hf-hero-text">
        <div>
            <?php if ($viewModel->hero->kicker !== ''): ?>
            <p class="kicker"><?= htmlspecialchars($viewModel->hero->kicker, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <h1 class="big"><?= htmlspecialchars($viewModel->hero->title, ENT_QUOTES, 'UTF-8') ?></h1>

            <?php if ($viewModel->hero->subtitle !== ''): ?>
            <p class="sub"><?= htmlspecialchars($viewModel->hero->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
