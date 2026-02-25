<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

$heroEyebrow = $vm->text('hero', 'eyebrow', 'TELLING');
$heroTitle = $vm->text('hero', 'title', 'STORIES');
$heroSubline = $vm->text('hero', 'subline', 'IN HAARLEM');
$heroSubtitle = $vm->text('hero', 'subtitle', 'As the Festival reveals, Haarlem becomes a book of living tales. Stories unfold in theaters, cafes, and unexpected corners.');
$heroBackgroundImage = $vm->text('hero', 'background_image_url', 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1800&q=80');

$aboutChip = $vm->text('about', 'chip_label', 'About');
$aboutTitle = $vm->text('about', 'title', 'Haarlem, <span>TOLD</span> live.');
$aboutTitleHtml = strip_tags($aboutTitle, '<span><strong><em><i><b><br>');
$aboutParagraphOne = $vm->text('about', 'paragraph_one', "Stories in Haarlem lets you explore the city by listening. During the festival weekend, spoken tales, children's stories, live podcasts, and local impact sessions unfold across intimate rooms and cultural stages all around Haarlem.");
$aboutParagraphTwo = $vm->text('about', 'paragraph_two', 'Events run in Dutch and English with options for different ages. Some sessions are pay-as-you-like: reserve a seat, then contribute what you can to keep storytelling accessible for everyone.');
$aboutMainImage = $vm->text('about', 'main_image_url', 'https://images.unsplash.com/photo-1516307365426-bea591f05011?auto=format&fit=crop&w=900&q=80');
$aboutMainImageCaption = $vm->text('about', 'main_image_caption', 'The city as a stage');
$aboutCtaLabel = $vm->text('about', 'button_label', 'View story highlights');
$aboutCtaHref = $vm->text('about', 'button_href', '/events/stories/detail');
$aboutSecondaryCtaLabel = $vm->text('about', 'secondary_button_label', 'View all story schedules');
$aboutSecondaryCtaHref = $vm->text('about', 'secondary_button_href', '/events/stories/detail');

$galleryImages = [
    $vm->text('about', 'gallery_image_1_url', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=80'),
    $vm->text('about', 'gallery_image_2_url', 'https://images.unsplash.com/photo-1515169067865-5387ec356754?auto=format&fit=crop&w=700&q=80'),
    $vm->text('about', 'gallery_image_3_url', 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=700&q=80'),
    $vm->text('about', 'gallery_image_4_url', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=700&q=80'),
];

$expectTitle = $vm->text('about', 'expect_title', 'WHAT TO EXPECT');
$expectBody = $vm->text('about', 'expect_body', 'At Stories in Haarlem, every performance opens a door into a new world. Across story venues, theaters, cafes, and cultural spaces, storytellers share tales shaped by history, humor, imagination, and personal experience.');
$budgetTitle = $vm->text('about', 'budget_title', 'BUDGET FRIENDLY');
$budgetBody = $vm->text('about', 'budget_body', "Low on budget? Don't worry, some sessions don't have a fee. You reserve a spot and donate what you can based on how much you enjoyed the experience.");

$highlightsTitle = $vm->text('highlights', 'title', 'Story Highlights');
$filters = $vm->highlightsFilters();
$storyCards = $vm->storyCards();

$promoTitle = $vm->text('promo', 'title', 'HUNGRY before the event?');
$promoBody = $vm->text('promo', 'body', 'Find nearby restaurants and make a full evening of it with Yummy!');
$promoButtonLabel = $vm->text('promo', 'button_label', 'Find restaurants nearby');
$promoButtonHref = $vm->text('promo', 'button_href', '/yummy');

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