<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

$backLabel = $vm->text('detail_top', 'back_label', 'Back');
$backHref = $vm->text('detail_top', 'back_href', '/events/stories');

$heroTitle = $vm->text('detail_top', 'title', 'Winnie the Pooh – Hundred Acre Tales');
$heroParagraphOne = $vm->text('detail_top', 'paragraph_one', "Winnie the Pooh brings a beloved classic to Haarlem: A.A. Milne's gentle bear from the Hundred Acre Wood. With Christopher Robin by, the woods feel safe and full of wonder.");
$heroParagraphTwo = $vm->text('detail_top', 'paragraph_two', 'In this family performance, Pooh, Piglet, Eeyore and Tigger guide the audience through small adventures full of warmth, simple humor and honey-sweet surprises.');
$heroParagraphThree = $vm->text('detail_top', 'paragraph_three', 'Children follow the playful voices, songs and cozy moments, while adults notice the quiet themes of friendship, patience and finding courage in everyday worries.');
$heroImage = $vm->text('detail_top', 'image_url', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1500&q=80');
$heroImageCaption = $vm->text('detail_top', 'image_caption', 'Pooh performing');
$reserveLabel = $vm->text('detail_top', 'reserve_label', 'Reserve your seat');
$reserveHref = $vm->text('detail_top', 'reserve_href', '/events/stories');

$leftInfoTitle = $vm->text('detail_info_left', 'title', 'Tickets & More Informations');
$leftInfoBody = $vm->text('detail_info_left', 'body', "Language: Dutch\nTicket price: €6 per person.\nPeople with the HaarlemPas get 25% discount on Stories in Haarlem events.\nBest for age 4+ children can easily follow the show and enjoy the curated atmosphere.\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord\nArrive 10–15 minutes early to settle in and choose a good seat.");
$leftInfoNote = $vm->text('detail_info_left', 'note', 'Reservation is recommended choose a time slot in the schedule below.');

$rightInfoTitle = $vm->text('detail_info_right', 'title', 'Career Highlights');
$rightInfoBody = $vm->text('detail_info_right', 'body', "Debuted in Milne's Winnie-the-Pooh (1926) and quickly became a beloved classic of children's literature.\nReached a truly global audience: translated into 50+ languages.\nA storybook legend brought to life for stage audiences.\nFrequently used in school and early-learning settings to support language, listening and imagination.");

$highlightsTitle = $vm->text('detail_general', 'highlights_title', 'Story Highlights');
$detailHighlights = $vm->detailHighlightCards();

$mediaLeftImage = $vm->text('detail_media', 'left_image_url', '/assets/media/festival_music.jpg');
$mediaLeftCaption = $vm->text('detail_media', 'left_image_caption', 'Listen to a preview from previous show');
$mediaRightImage = $vm->text('detail_media', 'right_image_url', '/assets/media/festival_city.jpg');
$mediaRightCaption = $vm->text('detail_media', 'right_image_caption', 'Schedule during the festival');

$previewTitle = $vm->text('detail_media', 'preview_title', 'Winnie De Pooh ground breaking Performance');
$previewMeta = $vm->text('detail_media', 'preview_meta', '30 seconds • Family-friendly • Great for first-time listeners');
$previewTipPrimary = $vm->text('detail_media', 'preview_tip_primary', 'Ready to book?');
$previewTipSecondary = $vm->text('detail_media', 'preview_tip_secondary', 'Open the schedule and reserve seats for your preferred language.');

$scheduleIntro = $vm->text('detail_media', 'schedule_intro', 'Winnie de Pooh (4+) • Verhalenhuis Haarlem • Dutch (NL) • €6');
$scheduleDay = $vm->text('detail_media', 'schedule_day', 'THU');
$scheduleTime = $vm->text('detail_media', 'schedule_time', '16:00–17:00');
$scheduleShow = $vm->text('detail_media', 'schedule_show', 'Winnie de Pooh (4+) — Verhalenhuis');
$scheduleLang = $vm->text('detail_media', 'schedule_lang', 'NL');
$schedulePrice = $vm->text('detail_media', 'schedule_price', '€6 p.p');
$scheduleNote = $vm->text('detail_media', 'schedule_note', "This performance is designed for families: toddlers, school-age children and adults can enjoy it together.\nStories are lively but not scary; if your child is around 5 years or older they'll follow everything easily.");

$hasMediaLeftImage = trim($mediaLeftImage) !== '';
$hasMediaRightImage = trim($mediaRightImage) !== '';

$galleryTitle = $vm->text('detail_general', 'gallery_title', 'Gallery');
$detailGalleryImages = $vm->detailGalleryImages();

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="story-detail-page flex-grow-1">
    <section class="story-detail-top container">
        <a class="story-detail-back" href="<?= htmlspecialchars($backHref, ENT_QUOTES, 'UTF-8') ?>">&larr;
            <?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?></a>

        <div class="story-detail-hero">
            <figure class="story-detail-hero__media">
                <img src="<?= htmlspecialchars($heroImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?>">
                <figcaption class="visually-hidden"><?= htmlspecialchars($heroImageCaption, ENT_QUOTES, 'UTF-8') ?>
                </figcaption>
            </figure>

            <div class="story-detail-hero__content">
                <h1><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>

                <div class="story-detail-copy story-detail-copy--accent">
                    <p><?= nl2br(htmlspecialchars($heroParagraphOne, ENT_QUOTES, 'UTF-8')) ?></p>
                    <p><?= nl2br(htmlspecialchars($heroParagraphTwo, ENT_QUOTES, 'UTF-8')) ?></p>
                    <p><?= nl2br(htmlspecialchars($heroParagraphThree, ENT_QUOTES, 'UTF-8')) ?></p>
                </div>

                <a class="story-detail-button"
                    href="<?= htmlspecialchars($reserveHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($reserveLabel, ENT_QUOTES, 'UTF-8') ?></a>
            </div>
        </div>
    </section>

    <section class="story-detail-info container">
        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($leftInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($leftInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
            <p class="story-detail-note"><?= htmlspecialchars($leftInfoNote, ENT_QUOTES, 'UTF-8') ?></p>
        </article>

        <article class="story-detail-panel">
            <h2><?= htmlspecialchars($rightInfoTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="story-detail-copy story-detail-copy--accent">
                <p><?= nl2br(htmlspecialchars($rightInfoBody, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
        </article>
    </section>

    <section class="story-detail-highlights container">
        <h2><?= htmlspecialchars($highlightsTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <div class="story-detail-highlights__grid">
            <?php foreach ($detailHighlights as $detailHighlight): ?>
            <article class="story-detail-highlight-card">
                <img src="<?= htmlspecialchars($detailHighlight['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($detailHighlight['title'], ENT_QUOTES, 'UTF-8') ?>">
                <h3><?= htmlspecialchars($detailHighlight['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($detailHighlight['body'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="story-detail-media-grid">
            <article class="story-detail-media-card">
                <h3><?= htmlspecialchars($mediaLeftCaption, ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="story-detail-preview-box">
                    <div class="story-detail-preview-main">
                        <p class="story-detail-preview-title">
                            <?= htmlspecialchars($previewTitle, ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="story-detail-preview-meta"><?= htmlspecialchars($previewMeta, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <div class="story-detail-preview-controls">
                            <button type="button" aria-label="Play preview" class="story-detail-play-button">▶</button>
                            <span>00:00</span>
                            <span class="story-detail-preview-track" aria-hidden="true"></span>
                            <span>00:30</span>
                        </div>
                    </div>

                    <?php if ($hasMediaLeftImage): ?>
                    <img src="<?= htmlspecialchars($mediaLeftImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($mediaLeftCaption, ENT_QUOTES, 'UTF-8') ?>"
                        class="story-detail-preview-thumb">
                    <?php else: ?>
                    <div class="story-detail-media-placeholder">
                        <?= htmlspecialchars($mediaLeftCaption, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <p class="story-detail-preview-tip-title">
                        <?= htmlspecialchars($previewTipPrimary, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="story-detail-preview-tip-body">
                        <?= htmlspecialchars($previewTipSecondary, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>

            <article class="story-detail-media-card">
                <h3><?= htmlspecialchars($mediaRightCaption, ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="story-detail-schedule-box">
                    <p class="story-detail-schedule-intro"><?= htmlspecialchars($scheduleIntro, ENT_QUOTES, 'UTF-8') ?>
                    </p>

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
                                    <td><?= htmlspecialchars($scheduleDay, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($scheduleTime, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($scheduleShow, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span
                                            class="story-detail-lang-pill"><?= htmlspecialchars($scheduleLang, ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($schedulePrice, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><a class="story-detail-reserve-mini"
                                            href="<?= htmlspecialchars($reserveHref, ENT_QUOTES, 'UTF-8') ?>">Reserve</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="story-detail-schedule-note">
                        <?= nl2br(htmlspecialchars($scheduleNote, ENT_QUOTES, 'UTF-8')) ?></p>
                </div>
            </article>
        </div>
    </section>

    <section class="story-detail-gallery container">
        <h2><?= htmlspecialchars($galleryTitle, ENT_QUOTES, 'UTF-8') ?></h2>

        <?php
        $galleryOne = $detailGalleryImages[0] ?? ['image' => '', 'caption' => ''];
        $galleryTwo = $detailGalleryImages[1] ?? ['image' => '', 'caption' => ''];
        $galleryThree = $detailGalleryImages[2] ?? ['image' => '', 'caption' => ''];
        ?>

        <div class="story-detail-gallery__grid">
            <div class="story-detail-gallery__left">
                <?php if ($galleryOne['image'] !== ''): ?>
                <figure>
                    <img src="<?= htmlspecialchars($galleryOne['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($galleryOne['caption'] !== '' ? $galleryOne['caption'] : 'Gallery image 1', ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($galleryOne['caption'] !== ''): ?>
                    <figcaption class="visually-hidden">
                        <?= htmlspecialchars($galleryOne['caption'], ENT_QUOTES, 'UTF-8') ?></figcaption>
                    <?php endif; ?>
                </figure>
                <?php endif; ?>

                <?php if ($galleryTwo['image'] !== ''): ?>
                <figure>
                    <img src="<?= htmlspecialchars($galleryTwo['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($galleryTwo['caption'] !== '' ? $galleryTwo['caption'] : 'Gallery image 2', ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($galleryTwo['caption'] !== ''): ?>
                    <figcaption class="visually-hidden">
                        <?= htmlspecialchars($galleryTwo['caption'], ENT_QUOTES, 'UTF-8') ?></figcaption>
                    <?php endif; ?>
                </figure>
                <?php endif; ?>
            </div>

            <?php if ($galleryThree['image'] !== ''): ?>
            <figure class="story-detail-gallery__right">
                <img src="<?= htmlspecialchars($galleryThree['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryThree['caption'] !== '' ? $galleryThree['caption'] : 'Gallery image 3', ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($galleryThree['caption'] !== ''): ?>
                <figcaption class="visually-hidden">
                    <?= htmlspecialchars($galleryThree['caption'], ENT_QUOTES, 'UTF-8') ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>