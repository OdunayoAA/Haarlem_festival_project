<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $viewModel */

$hasPromo =
    $viewModel->promoTitle !== ''
    || $viewModel->promoBody !== ''
    || ($viewModel->promoButtonLabel !== '' && $viewModel->promoButtonHref !== '');
?>

<section id="story-highlights" class="story-highlights container">
    <?php if ($viewModel->cardsIntroTitle !== ''): ?>
    <h2><?= htmlspecialchars($viewModel->cardsIntroTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php endif; ?>

    <?php if ($viewModel->cardsIntroBody !== ''): ?>
    <p><?= htmlspecialchars($viewModel->cardsIntroBody, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($viewModel->filtersLabel !== '' || $viewModel->filters !== []): ?>
    <div class="story-filters">
        <?php if ($viewModel->filtersLabel !== ''): ?>
        <span><?= htmlspecialchars($viewModel->filtersLabel, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>

        <?php foreach ($viewModel->filters as $index => $filter): ?>
        <button type="button" class="<?= $index === 0 ? 'active' : '' ?>">
            <?= htmlspecialchars($filter, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="story-cards">
        <?php foreach ($viewModel->cards as $card): ?>
        <article class="story-card">
            <?php if ($card->image !== ''): ?>
            <img src="<?= htmlspecialchars($card->image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($card->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="story-card__body">
                <?php if ($card->meta !== '' || $card->price !== ''): ?>
                <p class="story-card__meta">
                    <?= htmlspecialchars($card->meta, ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($card->price !== ''): ?>
                    <span><?= htmlspecialchars($card->price, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </p>
                <?php endif; ?>

                <?php if ($card->title !== ''): ?>
                <h4><?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?></h4>
                <?php endif; ?>

                <?php if ($card->time !== ''): ?>
                <p><?= htmlspecialchars($card->time, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($card->location !== ''): ?>
                <p><?= htmlspecialchars($card->location, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($card->actionLabel !== '' && $card->href !== ''): ?>
                <a href="<?= htmlspecialchars($card->href, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($card->actionLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php if ($hasPromo): ?>
    <div class="story-bottom-cta">
        <div>
            <?php if ($viewModel->promoTitle !== ''): ?>
            <strong><?= htmlspecialchars($viewModel->promoTitle, ENT_QUOTES, 'UTF-8') ?></strong>
            <?php endif; ?>

            <?php if ($viewModel->promoBody !== ''): ?>
            <p><?= htmlspecialchars($viewModel->promoBody, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <?php if ($viewModel->promoButtonLabel !== '' && $viewModel->promoButtonHref !== ''): ?>
        <a href="<?= htmlspecialchars($viewModel->promoButtonHref, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($viewModel->promoButtonLabel, ENT_QUOTES, 'UTF-8') ?>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>
