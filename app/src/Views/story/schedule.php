<?php

/** @var \App\ViewModels\Story\StorySchedulePageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main id="story-schedule-top" class="story-schedule-page flex-grow-1">
    <section class="story-schedule-shell container">
        <div class="story-schedule__hero">
            <a class="story-button story-button--secondary"
                href="<?= htmlspecialchars($viewModel->backHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($viewModel->backLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>

            <div class="story-schedule__headline">
                <h1><?= htmlspecialchars($viewModel->heading, ENT_QUOTES, 'UTF-8') ?></h1>

                <?php if ($viewModel->subtitle !== ''): ?>
                <p><?= htmlspecialchars($viewModel->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($viewModel->groups !== []): ?>
        <nav class="story-schedule__filters" aria-label="Story schedule day filters">
            <?php if ($viewModel->filtersLabel !== ''): ?>
            <span><?= htmlspecialchars($viewModel->filtersLabel, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <?php foreach ($viewModel->groups as $group): ?>
            <a href="#<?= htmlspecialchars($group->anchorId, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($group->dayLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>

        <?php if ($viewModel->noticeTitle !== '' || $viewModel->noticeBody !== '' || $viewModel->noticeFootnote !== ''): ?>
        <section class="story-schedule__notice" aria-label="Good to know">
            <?php if ($viewModel->noticeTitle !== ''): ?>
            <h2><?= htmlspecialchars($viewModel->noticeTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <?php endif; ?>

            <?php if ($viewModel->noticeBody !== ''): ?>
            <p><?= htmlspecialchars($viewModel->noticeBody, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($viewModel->noticeFootnote !== ''): ?>
            <p class="story-schedule__notice-footnote">
                <?= htmlspecialchars($viewModel->noticeFootnote, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <section class="story-schedule__table">
            <div class="story-schedule__table-head" aria-hidden="true">
                <span>Event</span>
                <span>Day</span>
                <span>Time</span>
                <span>Venue</span>
                <span>Age</span>
                <span>Lang</span>
                <span>Price</span>
                <span>Action</span>
            </div>

            <?php foreach ($viewModel->groups as $group): ?>
            <section id="<?= htmlspecialchars($group->anchorId, ENT_QUOTES, 'UTF-8') ?>" class="story-schedule-day">
                <header class="story-schedule-day__header">
                    <h2><?= htmlspecialchars($group->dayLabel, ENT_QUOTES, 'UTF-8') ?></h2>
                </header>

                <div class="story-schedule-day__rows">
                    <?php foreach ($group->rows as $row): ?>
                    <article class="story-schedule-row">
                        <div class="story-schedule-row__event">
                            <?php if ($row->imagePath !== ''): ?>
                            <img src="<?= htmlspecialchars($row->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($row->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                            <?php endif; ?>

                            <div class="story-schedule-row__event-copy">
                                <h3><?= htmlspecialchars($row->eventTitle, ENT_QUOTES, 'UTF-8') ?></h3>

                                <?php if ($row->eventSummary !== ''): ?>
                                <p><?= htmlspecialchars($row->eventSummary, ENT_QUOTES, 'UTF-8') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="story-schedule-row__day">
                            <span><?= htmlspecialchars($row->dayShortLabel, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <div class="story-schedule-row__time"><?= htmlspecialchars($row->timeLabel, ENT_QUOTES, 'UTF-8') ?></div>

                        <div class="story-schedule-row__venue">
                            <strong><?= htmlspecialchars($row->venueName, ENT_QUOTES, 'UTF-8') ?></strong>

                            <?php if ($row->venueAddress !== ''): ?>
                            <span><?= htmlspecialchars($row->venueAddress, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="story-schedule-row__badge-wrap">
                            <?php if ($row->ageLabel !== ''): ?>
                            <span class="story-schedule-badge story-schedule-badge--neutral">
                                <?= htmlspecialchars($row->ageLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="story-schedule-row__badge-wrap">
                            <?php if ($row->languageLabel !== ''): ?>
                            <span class="story-schedule-badge story-schedule-badge--blue">
                                <?= htmlspecialchars($row->languageLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="story-schedule-row__badge-wrap">
                            <?php if ($row->priceLabel !== ''): ?>
                            <span class="story-schedule-badge story-schedule-badge--warm">
                                <?= htmlspecialchars($row->priceLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="story-schedule-row__action">
                            <?php if ($row->detailHref !== ''): ?>
                            <a class="story-button story-button--compact"
                                href="<?= htmlspecialchars($row->detailHref, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($row->detailLabel, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endforeach; ?>
        </section>

        <div class="story-schedule__footer">
            <a class="story-schedule__top-link" href="<?= htmlspecialchars($viewModel->topHref, ENT_QUOTES, 'UTF-8') ?>">
                Top
            </a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

