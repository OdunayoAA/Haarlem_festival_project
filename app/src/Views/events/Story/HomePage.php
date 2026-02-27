<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$title = $vm->title;
$css   = $vm->css;


$heroEyebrow = $vm->text('hero', 'eyebrow');
$heroTitle = $vm->text('hero', 'title');
$heroSubline = $vm->text('hero', 'subline');
$heroSubtitle = $vm->text('hero', 'subtitle');
$heroBackgroundImage = $vm->text('hero', 'background_image_url');

$aboutChip = $vm->text('about', 'chip_label');
$aboutTitle = $vm->text('about', 'title');
$aboutTitleHtml = strip_tags($aboutTitle, '<span><strong><em><i><b><br>');
$aboutParagraphOne = $vm->text('about', 'paragraph_one');
$aboutParagraphTwo = $vm->text('about', 'paragraph_two');
$aboutMainImage = $vm->text('about', 'main_image_url');
$aboutMainImageCaption = $vm->text('about', 'main_image_caption');
$aboutCtaLabel = $vm->text('about', 'button_label');
$aboutCtaHref = $vm->text('about', 'button_href');
$aboutSecondaryCtaLabel = $vm->text('about', 'secondary_button_label');
$aboutSecondaryCtaHref = $vm->text('about', 'secondary_button_href');

$galleryImages = [
    $vm->text('about', 'gallery_image_1_url'),
    $vm->text('about', 'gallery_image_2_url'),
    $vm->text('about', 'gallery_image_3_url'),
    $vm->text('about', 'gallery_image_4_url'),
];

$expectTitle = $vm->text('about', 'expect_title');
$expectBody = $vm->text('about', 'expect_body');
$budgetTitle = $vm->text('about', 'budget_title');
$budgetBody = $vm->text('about', 'budget_body');

$highlightsTitle = $vm->text('highlights', 'title');
$filters = $vm->highlightsFilters();
$storyCards = $vm->storyCards();

$promoTitle = $vm->text('promo', 'title');
$promoBody = $vm->text('promo', 'body');
$promoButtonLabel = $vm->text('promo', 'button_label');
$promoButtonHref = $vm->text('promo', 'button_href');

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="story-page flex-grow-1">
    <section class="story-hero"
        style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.2) 100%), url('<?= htmlspecialchars($heroBackgroundImage, ENT_QUOTES, 'UTF-8') ?>');">
        <div class="story-hero__overlay">
            <div class="container">
                <div class="story-hero__content">
                    <p class="story-hero__eyebrow"><?= htmlspecialchars($heroEyebrow, ENT_QUOTES, 'UTF-8') ?></p>
                    <h1 class="story-hero__title"><?= htmlspecialchars((string)$heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="story-hero__subline"><?= htmlspecialchars($heroSubline, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="story-hero__description">
                        <?= htmlspecialchars((string)$heroSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="story-about container">
        <div class="story-about__left">
            <img src="<?= htmlspecialchars($aboutMainImage, ENT_QUOTES, 'UTF-8') ?>" alt="Stories in Haarlem">
            <div class="story-about__caption"><?= htmlspecialchars($aboutMainImageCaption, ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="story-about__right">
            <div class="story-about__intro">
                <span class="story-chip"><?= htmlspecialchars($aboutChip, ENT_QUOTES, 'UTF-8') ?></span>
                <h2><?= $aboutTitleHtml ?></h2>
                <p><?= htmlspecialchars($aboutParagraphOne, ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= htmlspecialchars($aboutParagraphTwo, ENT_QUOTES, 'UTF-8') ?></p>
                <a class="story-button"
                    href="<?= htmlspecialchars($aboutCtaHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($aboutCtaLabel, ENT_QUOTES, 'UTF-8') ?></a>
            </div>

            <div class="story-about__details">
                <div class="story-mini-grid">
                    <?php foreach ($galleryImages as $index => $galleryImage): ?>
                        <img src="<?= htmlspecialchars($galleryImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Story image <?= $index + 1 ?>">
                    <?php endforeach; ?>
                </div>

                <div class="story-about__info">
                    <h3><?= htmlspecialchars($expectTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($expectBody, ENT_QUOTES, 'UTF-8') ?></p>

                    <h3><?= htmlspecialchars($budgetTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($budgetBody, ENT_QUOTES, 'UTF-8') ?></p>

                    <a class="story-button story-button--small"
                        href="<?= htmlspecialchars($aboutSecondaryCtaHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($aboutSecondaryCtaLabel, ENT_QUOTES, 'UTF-8') ?></a>
                </div>
            </div>
        </div>
    </section>

    <section class="story-highlights container">
        <h2><?= htmlspecialchars($highlightsTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <div class="story-filters">
            <span><?= htmlspecialchars($vm->text('highlights', 'filters_label', 'Filters'), ENT_QUOTES, 'UTF-8') ?></span>
            <?php foreach ($filters as $filterIndex => $filter): ?>
                <button type="button"
                    class="<?= $filterIndex === 0 ? 'active' : '' ?>"><?= htmlspecialchars($filter, ENT_QUOTES, 'UTF-8') ?></button>
            <?php endforeach; ?>
        </div>

        <div class="story-cards">
            <?php foreach ($storyCards as $storyCard): ?>
                <article class="story-card">
                    <img src="<?= htmlspecialchars($storyCard['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($storyCard['title'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="story-card__body">
                        <p class="story-card__meta"><?= htmlspecialchars($storyCard['meta'], ENT_QUOTES, 'UTF-8') ?>
                            <span><?= htmlspecialchars($storyCard['price'], ENT_QUOTES, 'UTF-8') ?></span>
                        </p>
                        <h4><?= htmlspecialchars($storyCard['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p><?= htmlspecialchars($storyCard['time'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= htmlspecialchars($storyCard['location'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="<?= htmlspecialchars($storyCard['href'], ENT_QUOTES, 'UTF-8') ?>">View details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="story-bottom-cta">
            <div>
                <strong><?= htmlspecialchars($promoTitle, ENT_QUOTES, 'UTF-8') ?></strong>
                <p><?= htmlspecialchars($promoBody, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <a
                href="<?= htmlspecialchars($promoButtonHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($promoButtonLabel, ENT_QUOTES, 'UTF-8') ?></a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>