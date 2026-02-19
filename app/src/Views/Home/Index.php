<?php

/** @var \App\ViewModels\HomeViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

require __DIR__ . '/../partials/alerts.php';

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
?>

<main class="container py-4 flex-grow-1 hf-wrap" id="mainContent" tabindex="-1">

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


      <!-- STATS + ABOUT -->
      <section class="row g-4 align-items-start mb-4">
            <div class="col-12 col-lg-5">
                  <div class="hf-stats">
                        <div class="hf-tile">
                              <div>
                                    <div class="num"><?= (int)$h->stats_days ?></div>
                                    <div class="label">DAYS</div>
                              </div>
                        </div>

                        <div class="hf-tile img">
                              <img src="<?= e($statsImgL) ?>" alt="Festival tile" loading="lazy" decoding="async">
                        </div>

                        <div class="hf-tile">
                              <div>
                                    <div class="num"><?= (int)$h->stats_event_count ?></div>
                                    <div class="label">DIFFERENT EVENTS</div>
                              </div>
                        </div>

                        <div class="hf-tile img">
                              <img src="<?= e($statsImgR) ?>" alt="Festival tile" loading="lazy" decoding="async">
                        </div>
                  </div>

                  <div class="hf-tile mt-3">
                        <div>
                              <div class="num"><?= e($h->stats_venue_count_label) ?></div>
                              <div class="label">VENUES</div>
                        </div>
                  </div>
            </div>

            <div class="col-12 col-lg-7 hf-about">
                  <div class="hf-section-label mb-2"><?= e($h->about_kicker) ?></div>

                  <h2 class="mb-2"><?= e($h->about_title) ?></h2>

                  <div class="text-secondary mb-3" style="max-width: 70ch;">
                        <?= $h->about_body_html /* sanitized in service */ ?>
                  </div>

                  <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($actions as $a): ?>
                        <a class="<?= e($a['class']) ?>" href="<?= e($a['href']) ?>">
                              <?= e($a['label']) ?>
                        </a>
                        <?php endforeach; ?>
                  </div>
            </div>
      </section>

      <!-- EXPLORE FEATURE (maroon block) -->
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

      <!-- HISTORY SPLIT -->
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

      <!-- STORIES SPLIT -->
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

      <!-- PROMO CARDS -->
      <section class="row g-3 mb-4">
            <div class="col-12 col-lg-6">
                  <article class="hf-promo">
                        <img src="<?= e($promoJazzImg) ?>" alt="Jazz promo" loading="lazy" decoding="async">
                        <div class="content">
                              <div>
                                    <span class="tag"><?= e($h->promo_jazz_tag) ?></span>
                                    <h4 class="mt-2"><?= e($h->promo_jazz_title) ?></h4>
                                    <p class="mb-0"
                                          style="max-width:55ch; color: rgba(255,255,255,.85); font-size:.92rem;">
                                          <?= e($h->promo_jazz_body) ?>
                                    </p>
                              </div>
                              <div class="d-flex justify-content-end">
                                    <a class="btn btn-warning btn-sm hf-pillbtn"
                                          href="<?= e($h->promo_jazz_btn_href) ?>">
                                          <?= e($h->promo_jazz_btn_label) ?>
                                    </a>
                              </div>
                        </div>
                  </article>
            </div>

            <div class="col-12 col-lg-6">
                  <article class="hf-promo">
                        <img src="<?= e($promoLateImg) ?>" alt="Late night promo" loading="lazy" decoding="async">
                        <div class="content">
                              <div>
                                    <span class="tag"><?= e($h->promo_late_tag) ?></span>
                                    <h4 class="mt-2"><?= e($h->promo_late_title) ?></h4>
                                    <p class="mb-0"
                                          style="max-width:55ch; color: rgba(255,255,255,.85); font-size:.92rem;">
                                          <?= e($h->promo_late_body) ?>
                                    </p>
                              </div>
                              <div class="d-flex justify-content-end">
                                    <a class="btn btn-warning btn-sm hf-pillbtn"
                                          href="<?= e($h->promo_late_btn_href) ?>">
                                          <?= e($h->promo_late_btn_label) ?>
                                    </a>
                              </div>
                        </div>
                  </article>
            </div>
      </section>

      <!-- FOOD -->
      <section class="hf-food mb-4" aria-label="Food experience">
            <div class="bgword"><?= e($h->food_bg_word) ?></div>

            <div class="cardy">
                  <div class="sideimg d-none d-md-block">
                        <img src="<?= e($foodLeftImg) ?>" alt="Food" loading="lazy" decoding="async">
                  </div>

                  <div class="flex-grow-1">
                        <h4><?= e($h->food_title) ?></h4>
                        <div class="text-dark fw-semibold" style="opacity:.8;"><?= e($h->food_subtitle) ?></div>
                        <div class="mt-2">
                              <?= $h->food_body_html ?>
                        </div>

                        <a class="btn btn-warning btn-sm hf-pillbtn mt-2" href="<?= e($h->food_btn_href) ?>">
                              <?= e($h->food_btn_label) ?>
                        </a>
                  </div>

                  <div class="sideimg d-none d-md-block">
                        <img src="<?= e($foodRightImg) ?>" alt="Food" loading="lazy" decoding="async">
                  </div>
            </div>
      </section>

      <!-- LOCATIONS -->
      <section class="hf-locations mb-2">
            <div class="row g-0">
                  <div class="col-12 col-lg-5">
                        <div class="pad">
                              <h3 class="h5 mb-1" style="font-weight:900;"><?= e($h->locations_title) ?></h3>
                              <div class="text-secondary small mb-3"><?= e($h->locations_subtitle) ?></div>

                              <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="hf-chip">🍽 Food</span>
                                    <span class="hf-chip">🎶 Music</span>
                                    <span class="hf-chip">🎨 Art</span>
                                    <span class="hf-chip">👨‍👩‍👧 Family</span>
                              </div>

                              <div class="text-secondary small">
                                    <?= $h->locations_body_html ?>
                              </div>
                        </div>
                  </div>

                  <div class="col-12 col-lg-7">
                        <div class="p-2 p-lg-3">
                              <div class="rounded-4 overflow-hidden border">
                                    <img src="<?= e($mapImg) ?>" alt="Map / locations" loading="lazy" decoding="async"
                                          style="width:100%; height: 220px; object-fit: cover;">
                              </div>
                        </div>
                  </div>
            </div>
      </section>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>