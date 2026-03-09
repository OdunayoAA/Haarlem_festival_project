<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="story-page flex-grow-1">
    <section class="story-hero"
        style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.2) 100%), url('<?= htmlspecialchars((string)($vm->heroImage ?? ''), ENT_QUOTES, 'UTF-8') ?>');">
        <div class="story-hero__overlay">
            <div class="container">
                <div class="story-hero__content">
                    <?php if ($vm->heroEyebrow !== ''): ?>
                        <p class="story-hero__eyebrow"><?= htmlspecialchars($vm->heroEyebrow, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <h1 class="story-hero__title"><?= htmlspecialchars($vm->heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="story-hero__description"><?= htmlspecialchars($vm->heroSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if ($vm->heroSubline !== ''): ?>
                        <p class="story-hero__subline"><?= htmlspecialchars($vm->heroSubline, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="story-about container">
        <div class="story-about__left">
            <img src="<?= htmlspecialchars((string)($vm->aboutImage ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="Stories in Haarlem">
        </div>

        <div class="story-about__right">
            <div class="story-about__intro">
                <?php if ($vm->aboutChipLabel !== ''): ?>
                    <p class="story-about__chip"><?= htmlspecialchars($vm->aboutChipLabel, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <h2><?= htmlspecialchars($vm->aboutTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <?php if ($vm->aboutParagraphOne !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutParagraphOne, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($vm->aboutParagraphTwo !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutParagraphTwo, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($vm->aboutParagraphOne === '' && $vm->aboutParagraphTwo === '' && $vm->aboutBody !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutBody, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($vm->aboutButtonLabel !== '' || $vm->aboutSecondaryButtonLabel !== ''): ?>
                    <div class="story-about__actions d-flex gap-2 flex-wrap">
                        <?php if ($vm->aboutButtonLabel !== '' && $vm->aboutButtonHref !== ''): ?>
                            <a class="btn btn-sm btn-dark" href="<?= htmlspecialchars($vm->aboutButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($vm->aboutButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($vm->aboutSecondaryButtonLabel !== '' && $vm->aboutSecondaryButtonHref !== ''): ?>
                            <a class="btn btn-sm btn-outline-dark" href="<?= htmlspecialchars($vm->aboutSecondaryButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($vm->aboutSecondaryButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($vm->aboutExpectTitle !== '' || $vm->aboutBudgetTitle !== ''): ?>
                <div class="story-about__extra mt-3">
                    <?php if ($vm->aboutExpectTitle !== ''): ?>
                        <h3><?= htmlspecialchars($vm->aboutExpectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($vm->aboutExpectBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <?php if ($vm->aboutBudgetTitle !== ''): ?>
                        <h3><?= htmlspecialchars($vm->aboutBudgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($vm->aboutBudgetBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="story-about__details">
                <div class="story-mini-grid">
                    <?php foreach ($vm->howItWorksSteps as $index => $step): ?>
                        <img src="<?= htmlspecialchars((string)($step->imageUrl ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            alt="Step <?= $index + 1 ?>">
                    <?php endforeach; ?>
                </div>

                <div class="story-about__info">
                    <?php foreach ($vm->howItWorksSteps as $step): ?>
                        <h3><?= htmlspecialchars($step->title, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($step->content, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <?php if ($vm->aboutMainImageCaption !== ''): ?>
        <section class="container mb-4">
            <p class="text-muted"><?= htmlspecialchars($vm->aboutMainImageCaption, ENT_QUOTES, 'UTF-8') ?></p>
        </section>
    <?php endif; ?>

    <?php
    $galleryImages = array_values(array_filter([
        $vm->aboutGalleryImage1,
        $vm->aboutGalleryImage2,
        $vm->aboutGalleryImage3,
        $vm->aboutGalleryImage4,
    ], static fn(?string $image): bool => trim((string)$image) !== ''));
    ?>
    <?php if ($galleryImages !== []): ?>
        <section class="container mb-4">
            <div class="row g-3">
                <?php foreach ($galleryImages as $galleryImage): ?>
                    <div class="col-6 col-md-3">
                        <img class="img-fluid rounded" src="<?= htmlspecialchars((string)$galleryImage, ENT_QUOTES, 'UTF-8') ?>" alt="Story gallery image">
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="story-highlights container">
        <h2><?= htmlspecialchars($vm->cardsIntroTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($vm->cardsIntroBody, ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($vm->highlightsFiltersLabel !== ''): ?>
            <p class="fw-semibold mb-2"><?= htmlspecialchars($vm->highlightsFiltersLabel, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php
        $filters = array_values(array_filter(array_map('trim', explode(',', $vm->highlightsFiltersCsv)), static fn(string $value): bool => $value !== ''));
        ?>
        <?php if ($filters !== []): ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($filters as $filter): ?>
                    <span class="badge text-bg-light border"><?= htmlspecialchars($filter, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="story-cards">
            <?php foreach ($vm->events as $event): ?>
                <article class="story-card">
                    <img src="<?= htmlspecialchars((string)($event->hero_image ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="story-card__body">
                        <h4><?= htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8') ?></h4>
                        <p><?= htmlspecialchars((string)($event->description ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="<?= htmlspecialchars('/stories/' . $event->slug, ENT_QUOTES, 'UTF-8') ?>">View details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($vm->promoTitle !== '' || $vm->promoBody !== '' || ($vm->promoButtonLabel !== '' && $vm->promoButtonHref !== '')): ?>
            <div class="story-promo mt-4 p-3 border rounded">
                <?php if ($vm->promoTitle !== ''): ?>
                    <h3 class="h5 mb-2"><?= htmlspecialchars($vm->promoTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>
                <?php if ($vm->promoBody !== ''): ?>
                    <p class="mb-3"><?= htmlspecialchars($vm->promoBody, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($vm->promoButtonLabel !== '' && $vm->promoButtonHref !== ''): ?>
                    <a class="btn btn-sm btn-dark" href="<?= htmlspecialchars($vm->promoButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($vm->promoButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>