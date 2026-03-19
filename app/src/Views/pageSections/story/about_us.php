<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

$firstSession = $viewModel->sessions[0] ?? null;
$scheduleSummary = array_values(array_filter([
    $viewModel->event->title,
    $firstSession?->location ?? '',
    $firstSession?->language ?? '',
    $firstSession?->price ?? '',
], static fn(string $value): bool => trim($value) !== ''));

$hasPreviewCard =
    $viewModel->mediaLeftTitle !== ''
    || $viewModel->previewTitle !== ''
    || $viewModel->previewMeta !== ''
    || $viewModel->mediaLeftImage !== ''
    || $viewModel->previewTipPrimary !== ''
    || $viewModel->previewTipSecondary !== '';

$hasScheduleCard =
    $viewModel->mediaRightTitle !== ''
    || $viewModel->scheduleIntro !== ''
    || $viewModel->sessions !== []
    || $viewModel->mediaRightImage !== ''
    || $viewModel->scheduleNote !== '';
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
                <p><?= htmlspecialchars($card->body, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="story-detail-media-grid">
        <?php if ($hasPreviewCard): ?>
        <article class="story-detail-media-card">
            <?php if ($viewModel->mediaLeftTitle !== ''): ?>
            <h3><?= htmlspecialchars($viewModel->mediaLeftTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <div class="story-detail-preview-box">
                <div class="story-detail-preview-main">
                    <?php if ($viewModel->previewTitle !== ''): ?>
                    <p class="story-detail-preview-title"><?= htmlspecialchars($viewModel->previewTitle, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($viewModel->previewMeta !== ''): ?>
                    <p class="story-detail-preview-meta"><?= htmlspecialchars($viewModel->previewMeta, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($viewModel->previewPlayLabel !== ''): ?>
                    <div class="story-detail-preview-controls">
                        <button type="button"
                            aria-label="<?= htmlspecialchars($viewModel->previewPlayLabel, ENT_QUOTES, 'UTF-8') ?>"
                            class="story-detail-play-button">
                            &#9654;
                        </button>
                        <span>00:00</span>
                        <span class="story-detail-preview-track" aria-hidden="true"></span>
                        <span>00:30</span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($viewModel->mediaLeftImage !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->mediaLeftImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->mediaLeftImageAlt, ENT_QUOTES, 'UTF-8') ?>"
                    class="story-detail-preview-thumb">
                <?php endif; ?>

                <?php if ($viewModel->previewTipPrimary !== ''): ?>
                <p class="story-detail-preview-tip-title"><?= htmlspecialchars($viewModel->previewTipPrimary, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($viewModel->previewTipSecondary !== ''): ?>
                <p class="story-detail-preview-tip-body"><?= htmlspecialchars($viewModel->previewTipSecondary, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </article>
        <?php endif; ?>

        <?php if ($hasScheduleCard): ?>
        <article class="story-detail-media-card">
            <?php if ($viewModel->mediaRightTitle !== ''): ?>
            <h3><?= htmlspecialchars($viewModel->mediaRightTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <div class="story-detail-schedule-box">
                <?php if ($viewModel->scheduleIntro !== ''): ?>
                <p class="story-detail-schedule-intro"><?= htmlspecialchars($viewModel->scheduleIntro, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($scheduleSummary !== []): ?>
                <p class="story-detail-schedule-summary"><?= htmlspecialchars(implode(' | ', $scheduleSummary), ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($viewModel->sessions !== []): ?>
                <div class="story-detail-schedule-table-wrap">
                    <table class="story-detail-schedule-table">
                        <thead>
                            <tr>
                                <th><?= htmlspecialchars($viewModel->scheduleDayLabel, ENT_QUOTES, 'UTF-8') ?></th>
                                <th><?= htmlspecialchars($viewModel->scheduleTimeLabel, ENT_QUOTES, 'UTF-8') ?></th>
                                <th><?= htmlspecialchars($viewModel->scheduleShowLabel, ENT_QUOTES, 'UTF-8') ?></th>
                                <th><?= htmlspecialchars($viewModel->scheduleLanguageLabel, ENT_QUOTES, 'UTF-8') ?></th>
                                <th><?= htmlspecialchars($viewModel->schedulePriceLabel, ENT_QUOTES, 'UTF-8') ?></th>
                                <th><?= htmlspecialchars($viewModel->scheduleActionLabel, ENT_QUOTES, 'UTF-8') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($viewModel->sessions as $session): ?>
                            <tr>
                                <td><?= htmlspecialchars($session->day, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($session->time, ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="story-detail-show-cell">
                                    <?= htmlspecialchars((string) $viewModel->event->title, ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <span class="story-detail-lang-pill"><?= htmlspecialchars($session->language, ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td><?= htmlspecialchars($session->price, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($viewModel->scheduleActionLabel !== '' && $viewModel->reserveHref !== ''): ?>
                                    <a class="story-detail-reserve-mini"
                                        href="<?= htmlspecialchars($viewModel->reserveHref, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($viewModel->scheduleActionLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php elseif ($viewModel->mediaRightImage !== ''): ?>
                <img src="<?= htmlspecialchars($viewModel->mediaRightImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($viewModel->mediaRightImageAlt, ENT_QUOTES, 'UTF-8') ?>"
                    class="story-detail-preview-thumb">
                <?php endif; ?>

                <?php if ($viewModel->scheduleNote !== ''): ?>
                <p class="story-detail-schedule-note"><?= nl2br(htmlspecialchars($viewModel->scheduleNote, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php endif; ?>
            </div>
        </article>
        <?php endif; ?>
    </div>
</section>
