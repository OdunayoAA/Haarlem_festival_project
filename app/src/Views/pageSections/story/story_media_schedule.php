<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$content = $section->contentModel;
$event = $section->event;
$sessions = $section->storySessions;
$firstSession = $sessions[0] ?? null;
$scheduleSummary = array_values(array_filter([
    $event?->title ?? '',
    $firstSession?->location ?? '',
    $firstSession?->language ?? '',
    $firstSession?->price ?? '',
], static fn(string $value): bool => trim($value) !== ''));

$hasPreviewCard =
    ($content?->mediaLeftTitle ?? '') !== ''
    || ($content?->previewTitle ?? '') !== ''
    || ($content?->previewMeta ?? '') !== ''
    || ($content?->previewVideo ?? '') !== ''
    || ($content?->mediaLeftImage ?? '') !== ''
    || ($content?->previewTipPrimary ?? '') !== ''
    || ($content?->previewTipSecondary ?? '') !== '';

$hasScheduleCard =
    ($content?->mediaRightTitle ?? '') !== ''
    || ($content?->scheduleIntro ?? '') !== ''
    || $sessions !== []
    || ($content?->scheduleNote ?? '') !== '';

if (!$hasPreviewCard && !$hasScheduleCard) {
    return;
}
?>

<section class="story-detail-media-grid container">
    <?php if ($hasPreviewCard): ?>
    <article class="story-detail-media-card">
        <?php if (($content?->mediaLeftTitle ?? '') !== ''): ?>
        <h3><?= htmlspecialchars($content->mediaLeftTitle, ENT_QUOTES, 'UTF-8') ?></h3>
        <?php endif; ?>

        <div class="story-detail-preview-box">
            <div class="story-detail-preview-main">
                <?php if (($content?->previewTitle ?? '') !== ''): ?>
                <p class="story-detail-preview-title"><?= htmlspecialchars($content->previewTitle, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if (($content?->previewMeta ?? '') !== ''): ?>
                <p class="story-detail-preview-meta"><?= htmlspecialchars($content->previewMeta, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <?php if (($content?->previewVideo ?? '') !== ''): ?>
            <video class="story-detail-preview-video" controls preload="metadata"
                <?= ($content?->mediaLeftImage ?? '') !== '' ? 'poster="' . htmlspecialchars($content->mediaLeftImage, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
                <source src="<?= htmlspecialchars($content->previewVideo, ENT_QUOTES, 'UTF-8') ?>">
            </video>
            <?php elseif (($content?->mediaLeftImage ?? '') !== ''): ?>
            <img src="<?= htmlspecialchars($content->mediaLeftImage, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($content->mediaLeftImageAlt, ENT_QUOTES, 'UTF-8') ?>"
                class="story-detail-preview-thumb">
            <?php endif; ?>

            <?php if (($content?->previewTipPrimary ?? '') !== ''): ?>
            <p class="story-detail-preview-tip-title"><?= htmlspecialchars($content->previewTipPrimary, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($content?->previewTipSecondary ?? '') !== ''): ?>
            <div class="story-detail-preview-tip-body"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->previewTipSecondary) ?></div>
            <?php endif; ?>
        </div>
    </article>
    <?php endif; ?>

    <?php if ($hasScheduleCard): ?>
    <article class="story-detail-media-card">
        <?php if (($content?->mediaRightTitle ?? '') !== ''): ?>
        <h3><?= htmlspecialchars($content->mediaRightTitle, ENT_QUOTES, 'UTF-8') ?></h3>
        <?php endif; ?>

        <div class="story-detail-schedule-box">
            <?php if (($content?->scheduleIntro ?? '') !== ''): ?>
            <div class="story-detail-schedule-intro"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->scheduleIntro) ?></div>
            <?php endif; ?>

            <?php if ($scheduleSummary !== []): ?>
            <p class="story-detail-schedule-summary"><?= htmlspecialchars(implode(' | ', $scheduleSummary), ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($sessions !== []): ?>
            <div class="story-detail-schedule-table-wrap">
                <table class="story-detail-schedule-table">
                    <thead>
                        <tr>
                            <th><?= htmlspecialchars((string) ($content?->scheduleDayLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                            <th><?= htmlspecialchars((string) ($content?->scheduleTimeLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                            <th><?= htmlspecialchars((string) ($content?->scheduleShowLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                            <th><?= htmlspecialchars((string) ($content?->scheduleLanguageLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                            <th><?= htmlspecialchars((string) ($content?->schedulePriceLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                            <th><?= htmlspecialchars((string) ($content?->scheduleActionLabel ?? ''), ENT_QUOTES, 'UTF-8') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $session): ?>
                        <tr>
                            <td><?= htmlspecialchars($session->day, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($session->time, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="story-detail-show-cell">
                                <?= htmlspecialchars((string) ($event?->title ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td>
                                <span class="story-detail-lang-pill"><?= htmlspecialchars($session->language, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td><?= htmlspecialchars($session->price, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if (($content?->scheduleActionLabel ?? '') !== '' && $session->reserveHref !== ''): ?>
                                <a class="story-detail-reserve-mini"
                                    href="<?= htmlspecialchars($session->reserveHref, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($content->scheduleActionLabel, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <?php if (($content?->scheduleNote ?? '') !== ''): ?>
            <div class="story-detail-schedule-note"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content->scheduleNote) ?></div>
            <?php endif; ?>
        </div>
    </article>
    <?php endif; ?>
</section>
