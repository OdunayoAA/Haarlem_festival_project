<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$featureTitle = trim($viewModel->about->featureTitle) !== ''
    ? $viewModel->about->featureTitle
    : $viewModel->about->title;
$featureBodyHtml = trim($viewModel->about->featureBodyHtml) !== ''
    ? $viewModel->about->featureBodyHtml
    : $viewModel->about->bodyHtml;
$featureHasButton = $viewModel->about->featureButtonLabel !== '' && $viewModel->about->featureButtonHref !== '';
?>
<section class="py-4">
    <div class="hf-maroon">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <p class="hf-section-label text-white-50">Explore</p>
                <h2 class="text-white mb-3"><?= htmlspecialchars($featureTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <div class="text-white-50 mb-0">
                    <?= \App\Services\Cms\Text\CmsTextSanitizer::render($featureBodyHtml) ?>
                </div>

                <?php if ($featureHasButton): ?>
                <a class="btn btn-light hf-pillbtn mt-3" href="<?= htmlspecialchars($viewModel->about->featureButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($viewModel->about->featureButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <div class="hf-mini-grid">
                    <?php foreach ($viewModel->experienceCards as $card): ?>
                    <a class="hf-mini" href="<?= htmlspecialchars($card->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($card->imagePath !== ''): ?>
                        <img src="<?= htmlspecialchars($card->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($card->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>
                        <span class="txt"><?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
