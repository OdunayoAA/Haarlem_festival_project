<?php

/** @var \App\ViewModels\AdminViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

$home = $vm->home;
$csrf = $vm->csrf;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
function s(?string $v): string
{
    return e((string)($v ?? ''));
}

?>

<main class="container py-4 flex-grow-1">
      <?php require __DIR__ . '/../shared/alerts.php'; ?>

      <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                  <h1 class="h3 mb-1">Homepage CMS</h1>
                  <div class="text-secondary small">Admin only</div>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="/">View homepage</a>
      </div>

      <form method="post" action="/admin/homepage" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <!-- HERO -->
            <h2 class="h5 mb-2">Hero</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-4">
                        <label class="form-label">Kicker</label>
                        <input class="form-control" name="hero_kicker" value="<?= s($home->hero_kicker) ?>">
                  </div>
                  <div class="col-md-4">
                        <label class="form-label">Title</label>
                        <input class="form-control" name="hero_title" value="<?= s($home->hero_title) ?>">
                  </div>
                  <div class="col-md-4">
                        <label class="form-label">Subtitle</label>
                        <input class="form-control" name="hero_subtitle" value="<?= s($home->hero_subtitle) ?>">
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Hero image (upload)</label>
                        <input class="form-control" type="file" name="hero_image_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->hero_image_path) ?></div>
                  </div>
                  <div class="col-md-6">
                        <div class="border rounded-3 p-2 bg-body-tertiary">
                              <div class="small text-secondary mb-2">Preview</div>
                              <?php if (!empty($home->hero_image_path)): ?>
                              <img src="<?= e($home->hero_image_path) ?>" alt="Hero preview"
                                    style="width:100%; height:160px; object-fit:cover; border-radius:12px;">
                              <?php else: ?>
                              <div class="text-secondary small">No image set yet.</div>
                              <?php endif; ?>
                        </div>
                  </div>
            </div>

            <!-- STATS + ABOUT -->
            <h2 class="h5 mb-2">Stats + About</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-4">
                        <label class="form-label">Days</label>
                        <input class="form-control" name="stats_days" type="number" min="1"
                              value="<?= (int)$home->stats_days ?>">
                  </div>
                  <div class="col-md-4">
                        <label class="form-label">Event count</label>
                        <input class="form-control" name="stats_event_count" type="number" min="1"
                              value="<?= (int)$home->stats_event_count ?>">
                  </div>
                  <div class="col-md-4">
                        <label class="form-label">Venues label</label>
                        <input class="form-control" name="stats_venue_count_label"
                              value="<?= s($home->stats_venue_count_label) ?>">
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Stats image (left) upload</label>
                        <input class="form-control" type="file" name="stats_image_left_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->stats_image_left_path) ?></div>
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Stats image (right) upload</label>
                        <input class="form-control" type="file" name="stats_image_right_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->stats_image_right_path) ?></div>
                  </div>

                  <div class="col-md-4">
                        <label class="form-label">About label</label>
                        <input class="form-control" name="about_kicker" value="<?= s($home->about_kicker) ?>">
                  </div>
                  <div class="col-md-8">
                        <label class="form-label">About title</label>
                        <input class="form-control" name="about_title" value="<?= s($home->about_title) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">About body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="about_body_html"
                              rows="7"><?= s($home->about_body_html) ?></textarea>
                  </div>
            </div>

            <!-- EXPLORE FEATURE (was maroon block) -->
            <h2 class="h5 mb-2">Explore Feature</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-4">
                        <label class="form-label">Label</label>
                        <input class="form-control" name="explore_kicker" value="<?= s($home->explore_kicker) ?>">
                  </div>
                  <div class="col-md-8">
                        <label class="form-label">Title (you can use line breaks)</label>
                        <input class="form-control" name="explore_title" value="<?= s($home->explore_title) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="explore_body_html"
                              rows="6"><?= s($home->explore_body_html) ?></textarea>
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Button label</label>
                        <input class="form-control" name="explore_btn_label" value="<?= s($home->explore_btn_label) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Button link (internal like /history)</label>
                        <input class="form-control" name="explore_btn_href" value="<?= s($home->explore_btn_href) ?>">
                  </div>

                  <div class="col-12">
                        <div class="border rounded-3 p-3 bg-body-tertiary">
                              <div class="fw-semibold mb-2">Explore Grid (4 tiles)</div>

                              <?php
                    $tiles = [
                        'a' => [
                            'mode' => $home->explore_tile_a_mode,
                            'text' => $home->explore_tile_a_text,
                            'img'  => $home->explore_tile_a_image_path,
                            'modeName' => 'explore_tile_a_mode',
                            'textName' => 'explore_tile_a_text',
                            'fileName' => 'explore_tile_a_image_path',
                        ],
                        'b' => [
                            'mode' => $home->explore_tile_b_mode,
                            'text' => $home->explore_tile_b_text,
                            'img'  => $home->explore_tile_b_image_path,
                            'modeName' => 'explore_tile_b_mode',
                            'textName' => 'explore_tile_b_text',
                            'fileName' => 'explore_tile_b_image_path',
                        ],
                        'c' => [
                            'mode' => $home->explore_tile_c_mode,
                            'text' => $home->explore_tile_c_text,
                            'img'  => $home->explore_tile_c_image_path,
                            'modeName' => 'explore_tile_c_mode',
                            'textName' => 'explore_tile_c_text',
                            'fileName' => 'explore_tile_c_image_path',
                        ],
                        'd' => [
                            'mode' => $home->explore_tile_d_mode,
                            'text' => $home->explore_tile_d_text,
                            'img'  => $home->explore_tile_d_image_path,
                            'modeName' => 'explore_tile_d_mode',
                            'textName' => 'explore_tile_d_text',
                            'fileName' => 'explore_tile_d_image_path',
                        ],
                    ];
                    ?>

                              <div class="row g-3">
                                    <?php foreach ($tiles as $key => $t): ?>
                                    <div class="col-12 col-lg-6">
                                          <div class="border rounded-3 p-3 bg-white">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                      <div class="fw-semibold">Tile <?= strtoupper($key) ?></div>
                                                      <select class="form-select form-select-sm"
                                                            name="<?= e($t['modeName']) ?>" style="max-width: 160px;">
                                                            <option value="image"
                                                                  <?= ($t['mode'] === 'image') ? 'selected' : '' ?>>
                                                                  Image
                                                            </option>
                                                            <option value="text"
                                                                  <?= ($t['mode'] === 'text')  ? 'selected' : '' ?>>Text
                                                            </option>
                                                      </select>
                                                </div>

                                                <label class="form-label">Text (caption or plain text)</label>
                                                <input class="form-control mb-2" name="<?= e($t['textName']) ?>"
                                                      value="<?= s($t['text']) ?>">

                                                <label class="form-label">Image upload (only used if mode=image)</label>
                                                <input class="form-control" type="file" name="<?= e($t['fileName']) ?>"
                                                      accept="image/*">
                                                <div class="form-text">Current: <?= s($t['img']) ?></div>
                                          </div>
                                    </div>
                                    <?php endforeach; ?>
                              </div>

                        </div>
                  </div>
            </div>

            <!-- HISTORY -->
            <h2 class="h5 mb-2">History Split</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-6">
                        <label class="form-label">Image upload</label>
                        <input class="form-control" type="file" name="history_image_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->history_image_path) ?></div>
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Label</label>
                        <input class="form-control" name="history_kicker" value="<?= s($home->history_kicker) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Title</label>
                        <input class="form-control" name="history_title" value="<?= s($home->history_title) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="history_body_html"
                              rows="6"><?= s($home->history_body_html) ?></textarea>
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Button label</label>
                        <input class="form-control" name="history_btn_label" value="<?= s($home->history_btn_label) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Button link (internal)</label>
                        <input class="form-control" name="history_btn_href" value="<?= s($home->history_btn_href) ?>">
                  </div>
            </div>

            <!-- STORIES -->
            <h2 class="h5 mb-2">Stories Split</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-6">
                        <label class="form-label">Image upload</label>
                        <input class="form-control" type="file" name="stories_image_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->stories_image_path) ?></div>
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Label</label>
                        <input class="form-control" name="stories_kicker" value="<?= s($home->stories_kicker) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Title (you can use line breaks)</label>
                        <input class="form-control" name="stories_title" value="<?= s($home->stories_title) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="stories_body_html"
                              rows="6"><?= s($home->stories_body_html) ?></textarea>
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Button label</label>
                        <input class="form-control" name="stories_btn_label" value="<?= s($home->stories_btn_label) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Button link (internal)</label>
                        <input class="form-control" name="stories_btn_href" value="<?= s($home->stories_btn_href) ?>">
                  </div>
            </div>

            <!-- PROMO CARDS -->
            <h2 class="h5 mb-2">Promo Cards</h2>

            <div class="border rounded-3 p-3 mb-3">
                  <div class="fw-semibold mb-2">Promo: Jazz</div>
                  <div class="row g-3">
                        <div class="col-md-6">
                              <label class="form-label">Image upload</label>
                              <input class="form-control" type="file" name="promo_jazz_image_path" accept="image/*">
                              <div class="form-text">Current: <?= s($home->promo_jazz_image_path) ?></div>
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Tag</label>
                              <input class="form-control" name="promo_jazz_tag" value="<?= s($home->promo_jazz_tag) ?>">
                        </div>
                        <div class="col-12">
                              <label class="form-label">Title</label>
                              <input class="form-control" name="promo_jazz_title"
                                    value="<?= s($home->promo_jazz_title) ?>">
                        </div>
                        <div class="col-12">
                              <label class="form-label">Body</label>
                              <input class="form-control" name="promo_jazz_body"
                                    value="<?= s($home->promo_jazz_body) ?>">
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Button label</label>
                              <input class="form-control" name="promo_jazz_btn_label"
                                    value="<?= s($home->promo_jazz_btn_label) ?>">
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Button link</label>
                              <input class="form-control" name="promo_jazz_btn_href"
                                    value="<?= s($home->promo_jazz_btn_href) ?>">
                        </div>
                  </div>
            </div>

            <div class="border rounded-3 p-3 mb-4">
                  <div class="fw-semibold mb-2">Promo: Late Night</div>
                  <div class="row g-3">
                        <div class="col-md-6">
                              <label class="form-label">Image upload</label>
                              <input class="form-control" type="file" name="promo_late_image_path" accept="image/*">
                              <div class="form-text">Current: <?= s($home->promo_late_image_path) ?></div>
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Tag</label>
                              <input class="form-control" name="promo_late_tag" value="<?= s($home->promo_late_tag) ?>">
                        </div>
                        <div class="col-12">
                              <label class="form-label">Title</label>
                              <input class="form-control" name="promo_late_title"
                                    value="<?= s($home->promo_late_title) ?>">
                        </div>
                        <div class="col-12">
                              <label class="form-label">Body</label>
                              <input class="form-control" name="promo_late_body"
                                    value="<?= s($home->promo_late_body) ?>">
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Button label</label>
                              <input class="form-control" name="promo_late_btn_label"
                                    value="<?= s($home->promo_late_btn_label) ?>">
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Button link</label>
                              <input class="form-control" name="promo_late_btn_href"
                                    value="<?= s($home->promo_late_btn_href) ?>">
                        </div>
                  </div>
            </div>

            <!-- FOOD -->
            <h2 class="h5 mb-2">Food Section</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-6">
                        <label class="form-label">Background big word</label>
                        <input class="form-control" name="food_bg_word" value="<?= s($home->food_bg_word) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input class="form-control" name="food_title" value="<?= s($home->food_title) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Subtitle</label>
                        <input class="form-control" name="food_subtitle" value="<?= s($home->food_subtitle) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="food_body_html"
                              rows="6"><?= s($home->food_body_html) ?></textarea>
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Button label</label>
                        <input class="form-control" name="food_btn_label" value="<?= s($home->food_btn_label) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Button link</label>
                        <input class="form-control" name="food_btn_href" value="<?= s($home->food_btn_href) ?>">
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Left image upload</label>
                        <input class="form-control" type="file" name="food_image_left_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->food_image_left_path) ?></div>
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Right image upload</label>
                        <input class="form-control" type="file" name="food_image_right_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->food_image_right_path) ?></div>
                  </div>
            </div>

            <!-- LOCATIONS -->
            <h2 class="h5 mb-2">Locations Section</h2>
            <div class="row g-3 mb-4">
                  <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input class="form-control" name="locations_title" value="<?= s($home->locations_title) ?>">
                  </div>
                  <div class="col-md-6">
                        <label class="form-label">Subtitle</label>
                        <input class="form-control" name="locations_subtitle"
                              value="<?= s($home->locations_subtitle) ?>">
                  </div>

                  <div class="col-12">
                        <label class="form-label">Body (WYSIWYG)</label>
                        <textarea class="form-control wysiwyg" name="locations_body_html"
                              rows="5"><?= s($home->locations_body_html) ?></textarea>
                  </div>

                  <div class="col-md-6">
                        <label class="form-label">Locations map image (upload)</label>
                        <input class="form-control" type="file" name="locations_map_image_path" accept="image/*">
                        <div class="form-text">Current: <?= s($home->locations_map_image_path) ?></div>
                  </div>

                  <div class="col-md-6">
                        <div class="border rounded-3 p-2 bg-body-tertiary">
                              <div class="small text-secondary mb-2">Preview</div>
                              <?php if (!empty($home->locations_map_image_path)): ?>
                              <img src="<?= e($home->locations_map_image_path) ?>" alt="Map preview"
                                    style="width:100%; height:160px; object-fit:cover; border-radius:12px;">
                              <?php else: ?>
                              <div class="text-secondary small">No map image set yet.</div>
                              <?php endif; ?>
                        </div>
                  </div>
            </div>

            <!-- ACTIONS -->
            <hr class="my-4">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                  <a class="btn btn-outline-secondary" href="/">Back to homepage</a>
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Save homepage changes?');">
                        Save changes
                  </button>
            </div>

      </form>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>