<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-detail-page flex-grow-1">
    <section class="story-detail-top container">
        <a class="story-detail-back" href="<?= htmlspecialchars($vm->backHref, ENT_QUOTES, 'UTF-8') ?>">&larr;
            <?= htmlspecialchars($vm->backLabel, ENT_QUOTES, 'UTF-8') ?></a>

        <div class="story-detail-hero">
            <figure class="story-detail-hero__media">
                <img src="<?= htmlspecialchars((string)($vm->event->hero_image ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($vm->event->title, ENT_QUOTES, 'UTF-8') ?>">
                <figcaption class="visually-hidden"><?= htmlspecialchars($vm->heroImageCaption, ENT_QUOTES, 'UTF-8') ?>
                </figcaption>
            </figure>

            <div class="story-detail-hero__content">
                <h1><?= htmlspecialchars($vm->event->title, ENT_QUOTES, 'UTF-8') ?></h1>

                <div class="story-detail-copy story-detail-copy--accent">
                    <p><?= nl2br(htmlspecialchars($vm->heroParagraphOne, ENT_QUOTES, 'UTF-8')) ?></p>
                    <p><?= nl2br(htmlspecialchars($vm->heroParagraphTwo, ENT_QUOTES, 'UTF-8')) ?></p>
                    <p><?= nl2br(htmlspecialchars($vm->heroParagraphThree, ENT_QUOTES, 'UTF-8')) ?></p>
                </div>

                <a class="story-detail-button" href="<?= htmlspecialchars($vm->reserveHref, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($vm->reserveLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>
        </div>
    </section>

    <section class="story-detail-info container">
        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($vm->leftInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($vm->leftInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
            <p class="story-detail-note"><?= htmlspecialchars($vm->leftInfoNote, ENT_QUOTES, 'UTF-8') ?></p>
        </article>

        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($vm->rightInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($vm->rightInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </article>
    </section>

    <section class="story-detail-highlights container">
        <h2><?= htmlspecialchars($vm->highlightsTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <div class="story-detail-highlights__grid">
            <?php foreach ($vm->highlightCards as $highlightCard): ?>
            <article class="story-detail-highlight-card">
                <img src="<?= htmlspecialchars($highlightCard['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($highlightCard['title'], ENT_QUOTES, 'UTF-8') ?>">
                <h3><?= htmlspecialchars($highlightCard['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($highlightCard['body'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="story-detail-media-grid">
            <article class="story-detail-media-card">
                <h3><?= htmlspecialchars($vm->mediaLeftTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="story-detail-preview-box">
                    <div class="story-detail-preview-main">
                        <p class="story-detail-preview-title">
                            <?= htmlspecialchars($vm->previewTitle, ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="story-detail-preview-meta">
                            <?= htmlspecialchars($vm->previewMeta, ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="story-detail-preview-controls">
                            <button type="button" aria-label="Play preview" class="story-detail-play-button">▶</button>
                            <span>00:00</span>
                            <span class="story-detail-preview-track" aria-hidden="true"></span>
                            <span>00:30</span>
                        </div>
                    </div>

                    <img src="<?= htmlspecialchars($vm->mediaLeftImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($vm->mediaLeftTitle, ENT_QUOTES, 'UTF-8') ?>"
                        class="story-detail-preview-thumb">

                    <p class="story-detail-preview-tip-title">
                        <?= htmlspecialchars($vm->previewTipPrimary, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="story-detail-preview-tip-body">
                        <?= htmlspecialchars($vm->previewTipSecondary, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>

            <article class="story-detail-media-card">
                <h3><?= htmlspecialchars($vm->mediaRightTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="story-detail-schedule-box">
                    <p class="story-detail-schedule-intro">
                        <?= htmlspecialchars($vm->scheduleIntro, ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="story-detail-schedule-table-wrap">
                        <table class="story-detail-schedule-table">
                            <thead>
                                <tr>
                                    <th>DAY</th>
                                    <th>TIME</th>
                                    <th>SHOW</th>
                                    <th>LANG</th>
                                    <th>PRICE</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= htmlspecialchars($vm->scheduleDay, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($vm->scheduleTime, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($vm->scheduleShow, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span
                                            class="story-detail-lang-pill"><?= htmlspecialchars($vm->scheduleLang, ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($vm->schedulePrice, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><a class="story-detail-reserve-mini"
                                            href="<?= htmlspecialchars($vm->reserveHref, ENT_QUOTES, 'UTF-8') ?>">Reserve</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="story-detail-schedule-note">
                        <?= nl2br(htmlspecialchars($vm->scheduleNote, ENT_QUOTES, 'UTF-8')) ?></p>
                </div>
            </article>
        </div>
    </section>

    <section class="story-detail-gallery container">
        <h2><?= htmlspecialchars($vm->galleryTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <?php
        $galleryOne = $vm->galleryImages[0] ?? ['image' => '', 'caption' => ''];
        $galleryTwo = $vm->galleryImages[1] ?? ['image' => '', 'caption' => ''];
        $galleryThree = $vm->galleryImages[2] ?? ['image' => '', 'caption' => ''];
        ?>

        <div class="story-detail-gallery__grid">
            <div class="story-detail-gallery__left">
                <?php if ($galleryOne['image'] !== ''): ?>
                <figure>
                    <img src="<?= htmlspecialchars($galleryOne['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($galleryOne['caption'] !== '' ? $galleryOne['caption'] : 'Gallery image 1', ENT_QUOTES, 'UTF-8') ?>">
                </figure>
                <?php endif; ?>

                <?php if ($galleryTwo['image'] !== ''): ?>
                <figure>
                    <img src="<?= htmlspecialchars($galleryTwo['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($galleryTwo['caption'] !== '' ? $galleryTwo['caption'] : 'Gallery image 2', ENT_QUOTES, 'UTF-8') ?>">
                </figure>
                <?php endif; ?>
            </div>

            <?php if ($galleryThree['image'] !== ''): ?>
            <figure class="story-detail-gallery__right">
                <img src="<?= htmlspecialchars($galleryThree['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryThree['caption'] !== '' ? $galleryThree['caption'] : 'Gallery image 3', ENT_QUOTES, 'UTF-8') ?>">
            </figure>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>