<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$about = $viewModel->about;

$aboutTitle = trim($about->title);
$aboutFirst = $aboutTitle;
$aboutRest = '';

if ($aboutTitle !== '') {
    $parts = preg_split('/\s+/', $aboutTitle, 2);
    $aboutFirst = $parts[0] ?? $aboutTitle;
    $aboutRest = $parts[1] ?? '';
}
?>

<div class="col-12 col-lg-7 hf-about">
    <?php if ($about->kicker !== ''): ?>
    <div class="hf-section-label mb-2"><?= e_home($about->kicker) ?></div>
    <?php endif; ?>

    <?php if ($aboutTitle !== ''): ?>
    <h2 class="mb-2">
        <span class="accent"><?= e_home($aboutFirst) ?></span>
        <?php if ($aboutRest !== ''): ?>
        <?= ' ' . e_home($aboutRest) ?>
        <?php endif; ?>
    </h2>
    <?php endif; ?>

    <?php if ($about->bodyHtml !== ''): ?>
    <div class="text-secondary mb-3" style="max-width: 70ch;">
        <?= $about->bodyHtml ?>
    </div>
    <?php endif; ?>
</div>
</section>