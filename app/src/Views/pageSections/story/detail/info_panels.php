<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

$hasInfoPanels =
    $viewModel->leftInfoTitle !== ''
    || $viewModel->leftInfoBody !== ''
    || $viewModel->leftInfoNote !== ''
    || $viewModel->rightInfoTitle !== ''
    || $viewModel->rightInfoBody !== '';

if (!$hasInfoPanels) {
    return;
}
?>

<section class="story-detail-info container">
    <article class="story-detail-panel story-detail-panel--info">
        <?php if ($viewModel->leftInfoTitle !== ''): ?>
        <h2><?= htmlspecialchars($viewModel->leftInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if ($viewModel->leftInfoBody !== ''): ?>
        <div class="story-detail-copy story-detail-copy--panel">
            <span class="story-detail-copy__rail" aria-hidden="true"></span>
            <div class="story-detail-copy__body">
                <p><?= nl2br(htmlspecialchars($viewModel->leftInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->leftInfoNote !== ''): ?>
        <p class="story-detail-note"><?= htmlspecialchars($viewModel->leftInfoNote, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </article>

    <article class="story-detail-panel story-detail-panel--info">
        <?php if ($viewModel->rightInfoTitle !== ''): ?>
        <h2><?= htmlspecialchars($viewModel->rightInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if ($viewModel->rightInfoBody !== ''): ?>
        <div class="story-detail-copy story-detail-copy--panel">
            <span class="story-detail-copy__rail" aria-hidden="true"></span>
            <div class="story-detail-copy__body">
                <p><?= nl2br(htmlspecialchars($viewModel->rightInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </article>
</section>