<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="story-detail-page flex-grow-1">
    <section class="story-detail-top container">
        <a class="story-detail-back" href="<?= htmlspecialchars($vm->backHref, ENT_QUOTES, 'UTF-8') ?>">&larr;
            <?= htmlspecialchars($vm->backLabel, ENT_QUOTES, 'UTF-8') ?></a>

        <div class="story-detail-hero">
            <figure class="story-detail-hero__media">
                <img src="<?= htmlspecialchars((string)($vm->event->hero_image ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($vm->event->title, ENT_QUOTES, 'UTF-8') ?>">
                <figcaption class="visually-hidden"><?= htmlspecialchars($vm->event->title, ENT_QUOTES, 'UTF-8') ?>
                </figcaption>
            </figure>

            <div class="story-detail-hero__content">
                <h1><?= htmlspecialchars($vm->event->title, ENT_QUOTES, 'UTF-8') ?></h1>

                <div class="story-detail-copy story-detail-copy--accent">
                    <p><?= nl2br(htmlspecialchars((string)($vm->event->description ?? ''), ENT_QUOTES, 'UTF-8')) ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="story-detail-info container">
        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($vm->introTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($vm->introBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </article>

        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($vm->pricingTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($vm->pricingBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </article>
    </section>

    <section class="story-detail-highlights container">
        <h2><?= htmlspecialchars($vm->sessionsTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($vm->sessionsBody, ENT_QUOTES, 'UTF-8') ?></p>

        <div class="story-detail-highlights__grid">
            <?php foreach ($vm->sessions as $session): ?>
                <article class="story-detail-highlight-card">
                    <h3><?= htmlspecialchars($session->day . ' ' . $session->time, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($session->location, ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars($session->language, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($session->price, ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars($session->remarks, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="story-detail-gallery container">
        <h2><?= htmlspecialchars($vm->galleryTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <div class="story-detail-gallery__grid">
            <div class="story-detail-gallery__left">
                <?php if (isset($vm->images[0]) && $vm->images[0]->file_name !== ''): ?>
                    <figure>
                        <img src="<?= htmlspecialchars($vm->images[0]->file_name, ENT_QUOTES, 'UTF-8') ?>" alt="Gallery image 1">
                    </figure>
                <?php endif; ?>

                <?php if (isset($vm->images[1]) && $vm->images[1]->file_name !== ''): ?>
                    <figure>
                        <img src="<?= htmlspecialchars($vm->images[1]->file_name, ENT_QUOTES, 'UTF-8') ?>" alt="Gallery image 2">
                    </figure>
                <?php endif; ?>
            </div>

            <?php if (isset($vm->images[2]) && $vm->images[2]->file_name !== ''): ?>
                <figure class="story-detail-gallery__right">
                    <img src="<?= htmlspecialchars($vm->images[2]->file_name, ENT_QUOTES, 'UTF-8') ?>" alt="Gallery image 3">
                </figure>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>