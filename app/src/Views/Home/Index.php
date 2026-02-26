<?php

/** @var \App\ViewModels\HomepageViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

require __DIR__ . '/../shared/alerts.php';

$actions = $model->primaryActions ?? [];
$img     = $model->img ?? [];
$h       = $model->home; // Homepage content from DB

function e(string $v): string
{
      return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// DB-first, fallback to static placeholders
$heroImg     = $h->hero_image_path ?: ($img['hero'] ?? '/assets/media/festival_hero.jpg');
$statsImgL   = $h->stats_image_left_path ?: ($img['svc3'] ?? '/assets/media/festival_art.jpg');
$statsImgR   = $h->stats_image_right_path ?: ($img['detail'] ?? '/assets/media/festival_city.jpg');

$tileAImg    = $h->explore_tile_a_image_path ?: ($img['svc1'] ?? '/assets/media/festival_music.jpg');
$tileBImg    = $h->explore_tile_b_image_path ?: ($img['detail'] ?? '/assets/media/festival_city.jpg');
$tileCImg    = $h->explore_tile_c_image_path ?: ($img['kids'] ?? '/assets/media/festival_kids.jpg');
$tileDImg    = $h->explore_tile_d_image_path ?: ($img['svc2'] ?? '/assets/media/festival_food.jpg');

$historyImg  = $h->history_image_path ?: ($img['detail'] ?? '/assets/media/festival_city.jpg');
$storiesImg  = $h->stories_image_path ?: ($img['kids'] ?? '/assets/media/festival_kids.jpg');

$promoJazzImg = $h->promo_jazz_image_path ?: ($img['svc1'] ?? '/assets/media/festival_music.jpg');
$promoLateImg = $h->promo_late_image_path ?: ($img['testimony'] ?? '/assets/media/festival_crowd.jpg');

$foodLeftImg  = $h->food_image_left_path ?: ($img['svc2'] ?? '/assets/media/festival_food.jpg');
$foodRightImg = $h->food_image_right_path ?: ($img['svc4'] ?? '/assets/media/festival_family.jpg');

$mapImg      = $h->locations_map_image_path ?: ($img['detail'] ?? '/assets/media/festival_city.jpg');

$aboutTitle = trim((string)$h->about_title);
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
                <div class="kicker text-white"><?= e($h->hero_kicker) ?></div>
                <div class="big text-white"><?= e($h->hero_title) ?></div>
                <div class="sub text-white"><?= e($h->hero_subtitle) ?></div>
            </div>
        </div>
    </section>

    <div class="container hf-wrap">


        <!-- STATISTICS + ABOUT -->
        <section class="row g-4 align-items-start mb-4 hf-intro">
            <div class="col-12 col-lg-5">
                <div class="hf-stats2" aria-label="Festival statistics">
                    <div class="hf-card hf-card--stat hf-days">
                        <div class="num"><?= (int)$h->stats_days ?></div>
                        <div class="label">DAYS</div>
                    </div>

                    <div class="hf-card hf-card--img hf-img1">
                        <img src="<?= e($statsImgL) ?>" alt="Festival tile" loading="lazy" decoding="async">
                    </div>

                    <div class="hf-card hf-card--stat hf-events">
                        <div class="num"><?= (int)$h->stats_event_count ?></div>
                        <div class="label">DIFFERENT EVENTS</div>
                    </div>

                    <div class="hf-card hf-card--img hf-img2">
                        <img src="<?= e($statsImgR) ?>" alt="Festival tile" loading="lazy" decoding="async">
                    </div>

                    <div class="hf-card hf-card--stat hf-venues">
                        <div class="num"><?= e($h->stats_venue_count_label) ?></div>
                        <div class="label">VENUES</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7 hf-about">
                <div class="hf-section-label mb-2"><?= e($h->about_kicker) ?></div>

                <h2 class="mb-2">
                    <span class="accent"><?= e($aboutFirst) ?></span>
                    <?php if ($aboutRest !== ''): ?>
                    <?= ' ' . e($aboutRest) ?>
                    <?php endif; ?>
                </h2>

                <div class="text-secondary mb-3" style="max-width: 70ch;">
                    <?= $h->about_body_html /* sanitized in service */ ?>
                </div>

            </div>
        </section>

        <!-- EXPLORE FEATURE -->
        <section class="hf-maroon mb-4">
            <div class="row g-3 align-items-start">
                <div class="col-12 col-lg-6">
                    <div class="hf-section-label text-white-50 mb-2"><?= e($h->explore_kicker) ?></div>

                    <h3 class="mb-2" style="font-weight:900;">
                        <?= nl2br(e($h->explore_title)) ?>
                    </h3>

                    <div class="text-white-50 mb-3" style="max-width: 62ch;">
                        <?= $h->explore_body_html /* sanitized in service */ ?>
                    </div>

                    <a class="btn btn-warning hf-pillbtn" href="<?= e($h->explore_btn_href) ?>">
                        <?= e($h->explore_btn_label) ?>
                    </a>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="hf-mini-grid">

                        <!-- Tile A -->
                        <?php if (($h->explore_tile_a_mode ?? 'image') === 'text'): ?>
                        <div class="hf-mini plain"><?= e($h->explore_tile_a_text ?? '') ?></div>
                        <?php else: ?>
                        <div class="hf-mini">
                            <img src="<?= e($tileAImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                            <div class="txt"><?= e($h->explore_tile_a_text ?? '') ?></div>
                        </div>
                        <?php endif; ?>

                        <!-- Tile B -->
                        <?php if (($h->explore_tile_b_mode ?? 'text') === 'image'): ?>
                        <div class="hf-mini">
                            <img src="<?= e($tileBImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                            <div class="txt"><?= e($h->explore_tile_b_text ?? '') ?></div>
                        </div>
                        <?php else: ?>
                        <div class="hf-mini plain"><?= e($h->explore_tile_b_text ?? '') ?></div>
                        <?php endif; ?>

                        <!-- Tile C -->
                        <?php if (($h->explore_tile_c_mode ?? 'text') === 'image'): ?>
                        <div class="hf-mini">
                            <img src="<?= e($tileCImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                            <div class="txt"><?= e($h->explore_tile_c_text ?? '') ?></div>
                        </div>
                        <?php else: ?>
                        <div class="hf-mini plain"><?= e($h->explore_tile_c_text ?? '') ?></div>
                        <?php endif; ?>

                        <!-- Tile D -->
                        <?php if (($h->explore_tile_d_mode ?? 'image') === 'text'): ?>
                        <div class="hf-mini plain"><?= e($h->explore_tile_d_text ?? '') ?></div>
                        <?php else: ?>
                        <div class="hf-mini">
                            <img src="<?= e($tileDImg) ?>" alt="Explore tile" loading="lazy" decoding="async">
                            <div class="txt"><?= e($h->explore_tile_d_text ?? '') ?></div>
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
                        <div class="hf-section-label mb-2"><?= e($h->history_kicker) ?></div>
                        <h3 class="mb-2"><?= e($h->history_title) ?></h3>

                        <div class="text-secondary mb-3" style="max-width: 70ch;">
                            <?= $h->history_body_html ?>
                        </div>

                        <a class="btn btn-warning hf-pillbtn" href="<?= e($h->history_btn_href) ?>">
                            <?= e($h->history_btn_label) ?>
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
                        <div class="hf-section-label mb-2"><?= e($h->stories_kicker) ?></div>
                        <h3 class="mb-2"><?= nl2br(e($h->stories_title)) ?></h3>

                        <div class="text-secondary mb-3" style="max-width: 70ch;">
                            <?= $h->stories_body_html ?>
                        </div>

                        <a class="btn btn-warning hf-pillbtn" href="<?= e($h->stories_btn_href) ?>">
                            <?= e($h->stories_btn_label) ?>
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
                        <span class="hf-night-tag"><?= e($h->promo_jazz_tag) ?></span>
                        <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e($h->promo_jazz_btn_href) ?>">
                            <?= e($h->promo_jazz_btn_label) ?>
                        </a>
                    </div>
                    <h4><?= e($h->promo_jazz_title) ?></h4>

                    <div class="hf-night-jazz-copy">
                        <p class="mb-0"><?= e($h->promo_jazz_body) ?></p>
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
                            <span class="hf-night-tag"><?= e($h->promo_late_tag) ?></span>
                            <h4><?= e($h->promo_late_title) ?></h4>
                        </div>
                    </div>

                    <div class="hf-night-late-copy">
                        <p class="mb-0"><?= e($h->promo_late_body) ?></p>
                        <a class="btn btn-warning btn-sm hf-pillbtn" href="<?= e($h->promo_late_btn_href) ?>">
                            <?= e($h->promo_late_btn_label) ?>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <!-- YUMMY / FOOD SECTION -->
        <section class="hf-food mb-4" aria-label="Food experience">
            <div class="hf-food-bg" aria-hidden="true">
                <span><?= e($h->food_bg_word) ?></span>
                <span><?= e($h->food_bg_word) ?></span>
                <span><?= e($h->food_bg_word) ?></span>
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
                    <h4><?= e($h->food_title) ?></h4>
                    <div class="hf-food-sub"><?= e($h->food_subtitle) ?></div>
                    <div class="mt-2 hf-food-body">
                        <?= $h->food_body_html ?>
                    </div>

                    <a class="btn btn-warning btn-sm hf-pillbtn mt-2" href="<?= e($h->food_btn_href) ?>">
                        <?= e($h->food_btn_label) ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- LOCATIONS SECTION -->
        <section class="hf-locations mb-2">
            <div class="row g-0">
                <div class="col-12 col-lg-5">
                    <div class="pad">
                        <h3 class="hf-locations-title mb-1"><?= e($h->locations_title) ?></h3>
                        <div class="hf-locations-sub mb-3"><?= e($h->locations_subtitle) ?></div>

                        <div class="hf-filter-head"><?= e($h->locations_filter_title) ?></div>
                        <div class="hf-filter-help"><?= e($h->locations_filter_help) ?></div>

                        <div class="hf-filter-grid mb-3">
                            <button type="button"
                                class="hf-filter-btn is-active"><?= e($h->locations_filter_show_all_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_food_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_music_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_jazz_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_story_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_history_label) ?></button>
                            <button type="button"
                                class="hf-filter-btn"><?= e($h->locations_filter_dance_label) ?></button>
                        </div>

                        <div class="hf-locations-copy">
                            <?= $h->locations_body_html ?>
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