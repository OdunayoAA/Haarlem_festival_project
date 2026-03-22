<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

?>
<section class="row g-4 align-items-stretch py-5">
    <div class="col-lg-6">
        <article class="hf-about h-100 d-flex flex-column justify-content-center">
            <?php if ($viewModel->about->kicker !== ''): ?>
            <p class="hf-section-label"><?= htmlspecialchars($viewModel->about->kicker, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <h2><?= htmlspecialchars($viewModel->about->title, ENT_QUOTES, 'UTF-8') ?></h2>

            <?php if ($viewModel->about->bodyHtml !== ''): ?>
            <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($viewModel->about->bodyHtml) ?></div>
            <?php endif; ?>
        </article>
    </div>

    <div class="col-lg-6">
        <article class="hf-intro h-100 d-flex align-items-center justify-content-center">
            <?php if ($viewModel->hero->imagePath !== ''): ?>
            <img class="img-fluid rounded-3"
                src="<?= htmlspecialchars($viewModel->hero->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($viewModel->hero->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
        </article>
    </div>
</section>


