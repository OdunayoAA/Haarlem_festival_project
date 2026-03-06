<?php

/** @var \App\ViewModels\HomepageViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

require __DIR__ . '/../shared/alerts.php';

$actions = $model->primaryActions ?? [];
$img     = $model->img ?? [];
$home    = $model->home;

$hero = $home->hero;
$stats = $home->stats;
$about = $home->about;
$explore = $home->explore;
$history = $home->history;
$stories = $home->stories;
$promoJazz = $home->promoJazz;
$promoLate = $home->promoLate;
$food = $home->food;
$locations = $home->locations;

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// DB-first, fallback to static placeholders

$heroImg     = $hero->imagePath;
$statsImgL   = $stats->imageLeftPath;
$statsImgR   = $stats->imageRightPath;

$tileAImg    = $explore->tileA->imagePath;
$tileBImg    = $explore->tileB->imagePath;
$tileCImg    = $explore->tileC->imagePath;
$tileDImg    = $explore->tileD->imagePath;

$historyImg  = $history->imagePath;
$storiesImg  = $stories->imagePath;

$promoJazzImg = $promoJazz->imagePath;
$promoLateImg = $promoLate->imagePath;

$foodLeftImg  = $food->imageLeftPath;
$foodRightImg = $food->imageRightPath;

$mapImg      = $locations->mapImagePath;

$aboutTitle = trim((string)$about->title);
$aboutFirst = $aboutTitle;
$aboutRest  = '';
if ($aboutTitle !== '') {
    $parts = preg_split('/\s+/', $aboutTitle, 2);
    $aboutFirst = $parts[0] ?? $aboutTitle;
    $aboutRest  = $parts[1] ?? '';
}
?>

<main class="pt-0 pb-4 flex-grow-1" id="mainContent" tabindex="-1">

    <!-- HERO -->
    <section class="hf-hero hf-fullbleed mb-4" aria-label="Hero">
        <img src="<?= e($heroImg) ?>" alt="Haarlem Festival hero" loading="eager" decoding="async">
        <div class="hf-hero-text">
            <div>
                <div class="kicker text-white"><?= e($hero->kicker) ?></div>
                <div class="big text-white"><?= e($hero->title) ?></div>
                <div class="sub text-white"><?= e($hero->subtitle) ?></div>
            </div>
        </div>
    </section>

    <div class="container hf-wrap">


        <!-- STATISTICS + ABOUT -->
        <section class="row g-4 align-items-start mb-4 hf-intro">
            <div class="col-12 col-lg-5">
                <div class="hf-stats2" aria-label="Festival statistics">
                    <div class="hf-card hf-card--stat hf-days">
                        <div class="num"><?= (int)$stats->days ?></div>
                        <div class="label">DAYS</div>
                    </div>

                    <div class="hf-card hf-card--img hf-img1">
                        <img src="<?= e($statsImgL) ?>" alt="Festival tile" loading="lazy" decoding="async">
                    </div>

                    <div class="hf-card hf-card--stat hf-events">
                        <div class="num"><?= (int)$stats->eventCount ?></div>
                        <div class="label">DIFFERENT EVENTS</div>
                    </div>

                    <div class="hf-card hf-card--img hf-img2">
                        <img src="<?= e($statsImgR) ?>" alt="Festival tile" loading="lazy" decoding="async">
                    </div>

                    <div class="hf-card hf-card--stat hf-venues">
                        <div class="num"><?= e($stats->venueCountLabel) ?></div>
                        <div class="label">VENUES</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7 hf-about">
                <div class="hf-section-label mb-2"><?= e($about->kicker) ?></div>

                <h2 class="mb-2">
                    <span class="accent"><?= e($aboutFirst) ?></span>
                    <?php if ($aboutRest !== ''): ?>
                        <?= ' ' . e($aboutRest) ?>
                    <?php endif; ?>
                </h2>

                <div class="text-secondary mb-3" style="max-width: 70ch;">
                    <?= $about->bodyHtml /* sanitized in service */ ?>
                </div>

            </div>
        </section>

        <!-- EXPLORE FEATURE -->
        <section class="hf-maroon mb-4">
            <div class="row g-3 align-items-start">
                <div class="col-12 col-lg-6">
                    <div class="hf-section-label text-white-50 mb-2"><?= e($explore->kicker) ?></div>

                    <h3 class="mb-2" style="font-weight:900;">
                        <?= nl2br(e($explore->title)) ?>
                    </h3>

                    <div class="text-white-50 mb-3" style="max-width: 62ch;">
                        <?= $explore->bodyHtml /* sanitized in service */ ?>
                    </div>

                    <a class="btn btn-warning hf-pillbtn" href="<?= e($explore->buttonHref) ?>">
                        <?= e($explore->buttonLabel) ?>
                    </a>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="hf-mini-grid">

                        <!-- Tile A -->
                        <?php if (($explore->tileA->mode ?? 'image') === 'text'): ?>
                            <div class="hf-mini plain"><?= e($explore->tileA->text ?? '') ?></div>
                        <?php else: ?>
                            <div class="hf-mini">
                                <img src="<?= e($tileAImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                                <div class="txt"><?= e($explore->tileA->text ?? '') ?></div>
                            </div>
                        <?php endif; ?>

                        <!-- Tile B -->
                        <?php if (($explore->tileB->mode ?? 'text') === 'image'): ?>
                            <div class="hf-mini">
                                <img src="<?= e($tileBImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                                <div class="txt"><?= e($explore->tileB->text ?? '') ?></div>
                            </div>
                        <?php else: ?>
                            <div class="hf-mini plain"><?= e($explore->tileB->text ?? '') ?></div>
                        <?php endif; ?>

                        <!-- Tile C -->
                        <?php if (($explore->tileC->mode ?? 'text') === 'image'): ?>
                            <div class="hf-mini">
                                <img src="<?= e($tileCImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                                <div class="txt"><?= e($explore->tileC->text ?? '') ?></div>
                            </div>
                        <?php else: ?>
                            <div class="hf-mini plain"><?= e($explore->tileC->text ?? '') ?></div>
                        <?php endif; ?>

                        <!-- Tile D -->
                        <?php if (($explore->tileD->mode ?? 'image') === 'text'): ?>
                            <div class="hf-mini plain"><?= e($explore->tileD->text ?? '') ?></div>
                        <?php else: ?>
                            <div class="hf-mini">
                                <img src="<?= e($tileDImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                                <div class="txt"><?= e($explore->tileD->text ?? '') ?></div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>

        <!-- HISTORY SECTION -->
        <section class="hf-split mb-4">
            <div class="row g-0">
                <div class="col-12 col-lg-5">
                    <img src="<?= e($historyImg) ?>" alt="Haarlem history" loading="lazy" decoding="async"
                        style="min-height:220px;">
                </div>

                <div class="col-12 col-lg-7">
                    <div class="pad">
                        <div class="hf-section-label mb-2"><?= e($history->kicker) ?></div>
                        <h3 class="mb-2"><?= e($history->title) ?></h3>

                        <div class="text-secondary mb-3" style="max-width: 70ch;">
                            <?= $history->body ?>
                        </div>

                        <a class="btn btn-warning hf-pillbtn" href="<?= e($history->buttonHref) ?>">
                            <?= e($history->buttonLabel) ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- STORIES SECTION -->
        <section class="row g-3 align-items-stretch mb-4">
            <div class="col-12 col-lg-6">
                <div class="hf-split h-100">
                    <div class="pad">
                        <div class="hf-section-label mb-2"><?= e($stories->kicker) ?></div>
                        <h3 class="mb-2"><?= nl2br(e($stories->title)) ?></h3>

                        <div class="text-secondary mb-3" style="max-width: 70ch;">
                            <?= $stories->body ?>
                        </div>

                        <a class="btn btn-warning hf-pillbtn" href="<?= e($stories->buttonHref) ?>">
                            <?= e($stories->buttonLabel) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="hf-split h-100">
                    <img src="<?= e($storiesImg) ?>" alt="Festival performance" loading="lazy" decoding="async"
                        style="min-height:260px;">
                </div>
            </div>
        </section>

        <!-- JAZZ SECTION + DANCE SECTION -->
        <section class="hf-night mb-4">
            <div class="hf-night-grid">
                <article class="hf-night-card hf-night-card--jazz">
                    <div class="hf-night-jazz-head">
                        <span class="hf-night-tag"><?= e($promoJazz->kicker) ?></span>
                        <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e($promoJazz->buttonHref) ?>">
                            <?= e($promoJazz->buttonLabel) ?>
                        </a>
                    </div>
                    <h4><?= e($promoJazz->title) ?></h4>

                    <div class="hf-night-jazz-copy">
                        <p class="mb-0"><?= e($promoJazz->body) ?></p>
                    </div>

                    <div class="hf-night-jazz-bottom">
                        <img src="<?= e($promoJazzImg) ?>" alt="Jazz promo" loading="lazy" decoding="async">
                    </div>
                </article>

                <!-- DANCE SECTION -->
                <article class="hf-night-card hf-night-card--late">
                    <div class="hf-night-late-top">
                        <img src="<?= e($promoLateImg) ?>" alt="Late night promo" loading="lazy" decoding="async">
                        <div class="hf-night-late-head">
                            <span class="hf-night-tag"><?= e($promoLate->kicker) ?></span>
                            <h4><?= e($promoLate->title) ?></h4>
                        </div>
                    </div>

                    <div class="hf-night-late-copy">
                        <p class="mb-0"><?= e($promoLate->body) ?></p>
                        <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e($promoLate->buttonHref) ?>">
                            <?= e($promoLate->buttonLabel) ?>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <!-- YUMMY / FOOD SECTION -->
        <section class="hf-food mb-4" aria-label="Food experience">
            <div class="hf-food-bg" aria-hidden="true">
                <span><?= e($food->bgWord) ?></span>
                <span><?= e($food->bgWord) ?></span>
                <span><?= e($food->bgWord) ?></span>
            </div>


            <div class="hf-food-float hf-food-float--a d-none d-md-block">
                <img src="<?= e($foodLeftImg) ?>" alt="" loading="lazy" decoding="async">
            </div>
            <div class="hf-food-float hf-food-float--b d-none d-md-block">
                <img src="<?= e($foodRightImg) ?>" alt="" loading="lazy" decoding="async">
            </div>
            <div class="hf-food-float hf-food-float--c d-none d-md-block">
                <img src="<?= e($tileDImg) ?>" alt="" loading="lazy" decoding="async">
            </div>
            <div class="hf-food-float hf-food-float--d d-none d-md-block">
                <img src="<?= e($tileAImg) ?>" alt="" loading="lazy" decoding="async">
            </div>

            <div class="cardy">
                <div class="hf-food-pill d-none d-md-flex">
                    <img src="<?= e($foodLeftImg) ?>" alt="Food plates" loading="lazy" decoding="async">
                </div>

                <div class="hf-food-main">
                    <h4><?= e($food->title) ?></h4>
                    <div class="hf-food-sub"><?= e($food->subtitle) ?></div>
                    <div class="mt-2 hf-food-body">
                        <?= $food->bodyHtml ?>
                    </div>

                    <a class="btn btn-warning btn-sm hf-pillbtn mt-2" href="<?= e($food->buttonHref) ?>">
                        <?= e($food->buttonLabel) ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- LOCATIONS SECTION -->
        <section class="hf-locations mb-2">
            <div class="row g-0">
                <div class="col-12 col-lg-5">
                    <div class="pad">
                        <h3 class="hf-locations-title mb-1"><?= e($locations->title) ?></h3>
                        <div class="hf-locations-sub mb-3"><?= e($locations->subtitle) ?></div>

                        <div class="hf-filter-head"><?= e($locations->filterTitle) ?></div>
                        <div class="hf-filter-help"><?= e($locations->filterHelp) ?></div>

                        <div class="hf-filter-grid mb-3">
                            <button type="button"
                                class="hf-filter-btn is-active"><?= e($locations->filterShowAllLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterFoodLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterMusicLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterJazzLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterStoryLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterHistoryLabel) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($locations->filterDanceLabel) ?></button>
                        </div>

                        <div class="hf-locations-copy">
                            <?= $locations->bodyHtml ?>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="p-2 p-lg-3">
                        <div class="hf-map-card">
                            <img src="<?= e($mapImg) ?>" alt="Map / locations" loading="lazy" decoding="async"
                                class="hf-map">
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>