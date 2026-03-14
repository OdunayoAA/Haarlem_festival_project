<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */
?>

<section class="story-detail-info container">
    <article class="story-detail-panel">
        <?php if ($viewModel->leftInfoTitle !== ''): ?>
        <h2><?= htmlspecialchars($viewModel->leftInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if ($viewModel->leftInfoBody !== ''): ?>
        <div class="story-detail-copy story-detail-copy--accent">
            <p><?= nl2br(htmlspecialchars($viewModel->leftInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->leftInfoNote !== ''): ?>
        <p class="story-detail-note"><?= htmlspecialchars($viewModel->leftInfoNote, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </article>

    <article class="story-detail-panel">
        <?php if ($viewModel->rightInfoTitle !== ''): ?>
        <h2><?= htmlspecialchars($viewModel->rightInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>

        <?php if ($viewModel->rightInfoBody !== ''): ?>
        <div class="story-detail-copy story-detail-copy--accent">
            <p><?= nl2br(htmlspecialchars($viewModel->rightInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
        <?php endif; ?>
    </article>
</section>