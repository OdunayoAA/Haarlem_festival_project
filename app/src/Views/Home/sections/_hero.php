<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */

$hero = $viewModel->hero;

function e_home(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<section class="hf-hero hf-fullbleed mb-4">
    <?php if ($hero->imagePath !== ''): ?>
    <img src="<?= e_home($hero->imagePath) ?>" alt="<?= e_home($hero->imageAlt) ?>" loading="eager" decoding="async">
    <?php endif; ?>

    <div class="hf-hero-text">
        <div>
            <?php if ($hero->kicker !== ''): ?>
            <div class="kicker text-white"><?= e_home($hero->kicker) ?></div>
            <?php endif; ?>

            <?php if ($hero->title !== ''): ?>
            <div class="big text-white"><?= e_home($hero->title) ?></div>
            <?php endif; ?>

            <?php if ($hero->subtitle !== ''): ?>
            <div class="sub text-white"><?= e_home($hero->subtitle) ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>