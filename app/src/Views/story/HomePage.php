<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

$aboutTitleHtml = strip_tags($vm->aboutTitle, '<span><strong><em><i><b><br>');

$galleryImages = array_values(array_filter([
    $vm->aboutGalleryImage1,
    $vm->aboutGalleryImage2,
    $vm->aboutGalleryImage3,
    $vm->aboutGalleryImage4,
], static fn(?string $image): bool => trim((string)$image) !== ''));

$filters = array_values(
    array_filter(
        array_map('trim', explode(',', $vm->highlightsFiltersCsv)),
        static fn(string $value): bool => $value !== ''
    )
);

if ($filters === [] || strtolower((string)($filters[0] ?? '')) !== 'all') {
    array_unshift($filters, 'All');
}

$filtersLabel = $vm->highlightsFiltersLabel !== '' ? $vm->highlightsFiltersLabel : 'Filters';
$storyCards = $vm->storyCards;
$hasPromo =
    $vm->promoTitle !== ''
    || $vm->promoBody !== ''
    || ($vm->promoButtonLabel !== '' && $vm->promoButtonHref !== '');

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
                    <h1 class="story-hero__title"><?= htmlspecialchars((string)$vm->heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                    <?php if ($vm->heroSubline !== ''): ?>
                        <p class="story-hero__subline"><?= htmlspecialchars($vm->heroSubline, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <p class="story-hero__description">
                        <?= htmlspecialchars((string)$vm->heroSubtitle, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="story-about container">
        <div class="story-about__left">
            <img src="<?= htmlspecialchars((string)($vm->aboutImage ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="Stories in Haarlem">
            <?php if ($vm->aboutMainImageCaption !== ''): ?>
                <div class="story-about__caption"><?= htmlspecialchars($vm->aboutMainImageCaption, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="story-about__right">
            <div class="story-about__intro">
                <?php if ($vm->aboutChipLabel !== ''): ?>
                    <span class="story-chip"><?= htmlspecialchars($vm->aboutChipLabel, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                <h2><?= $aboutTitleHtml ?></h2>
                <?php if ($vm->aboutParagraphOne !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutParagraphOne, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($vm->aboutParagraphTwo !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutParagraphTwo, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($vm->aboutParagraphOne === '' && $vm->aboutParagraphTwo === '' && $vm->aboutBody !== ''): ?>
                    <p><?= htmlspecialchars($vm->aboutBody, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($vm->aboutButtonLabel !== '' && $vm->aboutButtonHref !== ''): ?>
                    <a class="story-button"
                        href="<?= htmlspecialchars($vm->aboutButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($vm->aboutButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="story-about__details">
                <div class="story-mini-grid">
                    <?php foreach ($galleryImages as $index => $galleryImage): ?>
                        <img src="<?= htmlspecialchars((string)$galleryImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Story image <?= $index + 1 ?>">
                    <?php endforeach; ?>
                </div>

                <div class="story-about__info">
                    <?php if ($vm->aboutExpectTitle !== ''): ?>
                        <h3><?= htmlspecialchars($vm->aboutExpectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($vm->aboutExpectBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($vm->aboutBudgetTitle !== ''): ?>
                        <h3><?= htmlspecialchars($vm->aboutBudgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($vm->aboutBudgetBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($vm->aboutSecondaryButtonLabel !== '' && $vm->aboutSecondaryButtonHref !== ''): ?>
                        <a class="story-button story-button--small"
                            href="<?= htmlspecialchars($vm->aboutSecondaryButtonHref, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($vm->aboutSecondaryButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="story-highlights container">
        <h2><?= htmlspecialchars($vm->cardsIntroTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php if ($vm->cardsIntroBody !== ''): ?>
            <p><?= htmlspecialchars($vm->cardsIntroBody, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="story-filters">
            <span><?= htmlspecialchars($filtersLabel, ENT_QUOTES, 'UTF-8') ?></span>
            <?php foreach ($filters as $index => $filter): ?>
                <button type="button" class="<?= $index === 0 ? 'active' : '' ?>">
                    <?= htmlspecialchars($filter, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="story-cards">
            <?php foreach ($storyCards as $storyCard): ?>
                <article class="story-card">
                    <img src="<?= htmlspecialchars($storyCard->image, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($storyCard->title, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="story-card__body">
                        <p class="story-card__meta"><?= htmlspecialchars($storyCard->meta, ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($storyCard->price !== ''): ?>
                                <span><?= htmlspecialchars($storyCard->price, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </p>
                        <h4><?= htmlspecialchars($storyCard->title, ENT_QUOTES, 'UTF-8') ?></h4>
                        <p><?= htmlspecialchars($storyCard->time, ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= htmlspecialchars($storyCard->location, ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="<?= htmlspecialchars($storyCard->href, ENT_QUOTES, 'UTF-8') ?>">View details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($hasPromo): ?>
            <div class="story-bottom-cta">
                <div>
                    <?php if ($vm->promoTitle !== ''): ?>
                        <strong><?= htmlspecialchars($vm->promoTitle, ENT_QUOTES, 'UTF-8') ?></strong>
                    <?php endif; ?>
                    <?php if ($vm->promoBody !== ''): ?>
                        <p><?= htmlspecialchars($vm->promoBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
                <?php if ($vm->promoButtonLabel !== '' && $vm->promoButtonHref !== ''): ?>
                    <a href="<?= htmlspecialchars($vm->promoButtonHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($vm->promoButtonLabel, ENT_QUOTES, 'UTF-8') ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>