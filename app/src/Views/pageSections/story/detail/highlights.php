<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */


$hasHighlights = $viewModel->highlightsTitle !== '' || $viewModel->highlightCards !== [];

if (!$hasHighlights) {
    return;
}
?>

<section class="story-detail-highlights container">
    <?php if ($viewModel->highlightsTitle !== ''): ?>
    <h2><?= htmlspecialchars($viewModel->highlightsTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php endif; ?>

    <?php if ($viewModel->highlightCards !== []): ?>
    <div class="story-detail-highlights__grid">
        <?php foreach ($viewModel->highlightCards as $card): ?>
        <article class="story-detail-highlight-card">
            <?php if ($card->image !== ''): ?>
            <figure class="story-detail-highlight-card__media">
                <img src="<?= htmlspecialchars($card->image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?>">
            </figure>
            <?php endif; ?>

            <div class="story-detail-highlight-card__body">
                <?php if ($card->title !== ''): ?>
                <h3><?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>

                <?php if ($card->body !== ''): ?>
                <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render($card->body) ?></div>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>


