<?php

/** @var \App\ViewModels\HomepageViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css   = $viewModel->css;

$homepageContent = $viewModel->home;
$csrfToken = $viewModel->csrf;
$formActionUrl = $viewModel->formAction ?? '/admin/homepage';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

// Escapes any raw text before rendering in HTML attributes/text nodes to prevent XSS.
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Convenience wrapper for nullable values used throughout form fields.
// Converts null to empty string and then applies HTML escaping.
function escapeNullableText(?string $value): string
{
    return escapeHtml((string)($value ?? ''));
}

?>

<main class="container py-4 flex-grow-1">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-1">Homepage CMS</h1>
            <div class="text-secondary small">Admin only</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/admin/story/homepage">Edit story homepage</a>
            <a class="btn btn-outline-secondary btn-sm" href="/admin/story/detailpage">Edit story detailpage</a>
            <a class="btn btn-outline-secondary btn-sm" href="/">View homepage</a>
        </div>
    </div>

    <!-- cms-home-edit enables section color grouping for easier CMS scanning. -->
    <form method="post" action="<?= escapeHtml($formActionUrl) ?>" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">

        <!-- HERO -->
        <h2 class="h5 mb-2 cms-section-title cms-title-hero">Hero</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-hero">
            <div class="col-md-4">
                <label class="form-label">Kicker</label>
                <input class="form-control" name="hero_kicker"
                    value="<?= escapeNullableText($homepageContent->hero_kicker) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Title</label>
                <input class="form-control" name="hero_title"
                    value="<?= escapeNullableText($homepageContent->hero_title) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Subtitle</label>
                <input class="form-control" name="hero_subtitle"
                    value="<?= escapeNullableText($homepageContent->hero_subtitle) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero image (upload)</label>
                <input class="form-control" type="file" name="hero_image_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->hero_image_path) ?></div>
            </div>
            <div class="col-md-6">
                <div class="border rounded-3 p-2 bg-body-tertiary">
                    <div class="small text-secondary mb-2">Preview</div>
                    <?php if (!empty($homepageContent->hero_image_path)): ?>
                    <img src="<?= escapeHtml($homepageContent->hero_image_path) ?>" alt="Hero preview"
                        style="width:100%; height:160px; object-fit:cover; border-radius:12px;">
                    <?php else: ?>
                    <div class="text-secondary small">No image set yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Hero</button>
            </div>
        </div>

        <!-- STATS + ABOUT -->
        <h2 class="h5 mb-2 cms-section-title cms-title-intro">Statistics + About</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-intro">
            <div class="col-md-4">
                <label class="form-label">Days</label>
                <input class="form-control" name="stats_days" type="number" min="1"
                    value="<?= (int)$homepageContent->stats_days ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Event count</label>
                <input class="form-control" name="stats_event_count" type="number" min="1"
                    value="<?= (int)$homepageContent->stats_event_count ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Venues label</label>
                <input class="form-control" name="stats_venue_count_label"
                    value="<?= escapeNullableText($homepageContent->stats_venue_count_label) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Stats image (left) upload</label>
                <input class="form-control" type="file" name="stats_image_left_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->stats_image_left_path) ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Stats image (right) upload</label>
                <input class="form-control" type="file" name="stats_image_right_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->stats_image_right_path) ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">About label</label>
                <input class="form-control" name="about_kicker"
                    value="<?= escapeNullableText($homepageContent->about_kicker) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">About title</label>
                <input class="form-control" name="about_title"
                    value="<?= escapeNullableText($homepageContent->about_title) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">About body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="about_body_html"
                    rows="7"><?= escapeNullableText($homepageContent->about_body_html) ?></textarea>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Statistics</button>
            </div>
        </div>

        <!-- EXPLORE FEATURE -->
        <h2 class="h5 mb-2 cms-section-title cms-title-explore">Explore Feature</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-explore">
            <div class="col-md-4">
                <label class="form-label">Label</label>
                <input class="form-control" name="explore_kicker"
                    value="<?= escapeNullableText($homepageContent->explore_kicker) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Title (you can use line breaks)</label>
                <input class="form-control" name="explore_title"
                    value="<?= escapeNullableText($homepageContent->explore_title) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="explore_body_html"
                    rows="6"><?= escapeNullableText($homepageContent->explore_body_html) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button label</label>
                <input class="form-control" name="explore_btn_label"
                    value="<?= escapeNullableText($homepageContent->explore_btn_label) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Button link (internal like /history)</label>
                <input class="form-control" name="explore_btn_href"
                    value="<?= escapeNullableText($homepageContent->explore_btn_href) ?>">
            </div>

            <div class="col-12">
                <div class="border rounded-3 p-3 bg-body-tertiary cms-grid-box">
                    <div class="fw-semibold mb-2">Explore Grid (4 tiles)</div>

                    <?php
                              $tiles = [
                                    'a' => [
                                          'mode' => $homepageContent->explore_tile_a_mode,
                                          'text' => $homepageContent->explore_tile_a_text,
                                          'img'  => $homepageContent->explore_tile_a_image_path,
                                          'modeName' => 'explore_tile_a_mode',
                                          'textName' => 'explore_tile_a_text',
                                          'fileName' => 'explore_tile_a_image_path',
                                    ],
                                    'b' => [
                                          'mode' => $homepageContent->explore_tile_b_mode,
                                          'text' => $homepageContent->explore_tile_b_text,
                                          'img'  => $homepageContent->explore_tile_b_image_path,
                                          'modeName' => 'explore_tile_b_mode',
                                          'textName' => 'explore_tile_b_text',
                                          'fileName' => 'explore_tile_b_image_path',
                                    ],
                                    'c' => [
                                          'mode' => $homepageContent->explore_tile_c_mode,
                                          'text' => $homepageContent->explore_tile_c_text,
                                          'img'  => $homepageContent->explore_tile_c_image_path,
                                          'modeName' => 'explore_tile_c_mode',
                                          'textName' => 'explore_tile_c_text',
                                          'fileName' => 'explore_tile_c_image_path',
                                    ],
                                    'd' => [
                                          'mode' => $homepageContent->explore_tile_d_mode,
                                          'text' => $homepageContent->explore_tile_d_text,
                                          'img'  => $homepageContent->explore_tile_d_image_path,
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
                                    <select class="form-select form-select-sm" name="<?= escapeHtml($t['modeName']) ?>"
                                        style="max-width: 160px;">
                                        <option value="image" <?= ($t['mode'] === 'image') ? 'selected' : '' ?>>
                                            Image
                                        </option>
                                        <option value="text" <?= ($t['mode'] === 'text')  ? 'selected' : '' ?>>Text
                                        </option>
                                    </select>
                                </div>

                                <label class="form-label">Text (caption or plain text)</label>
                                <input class="form-control mb-2" name="<?= escapeHtml($t['textName']) ?>"
                                    value="<?= escapeNullableText($t['text']) ?>">

                                <label class="form-label">Image upload (only used if mode=image)</label>
                                <input class="form-control" type="file" name="<?= escapeHtml($t['fileName']) ?>"
                                    accept="image/*">
                                <div class="form-text">Current: <?= escapeNullableText($t['img']) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Explore</button>
            </div>
        </div>

        <!-- HISTORY -->
        <h2 class="h5 mb-2 cms-section-title cms-title-history">History Section</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-history">
            <div class="col-md-6">
                <label class="form-label">Image upload</label>
                <input class="form-control" type="file" name="history_image_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->history_image_path) ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Label</label>
                <input class="form-control" name="history_kicker"
                    value="<?= escapeNullableText($homepageContent->history_kicker) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Title</label>
                <input class="form-control" name="history_title"
                    value="<?= escapeNullableText($homepageContent->history_title) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="history_body_html"
                    rows="6"><?= escapeNullableText($homepageContent->history_body_html) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button label</label>
                <input class="form-control" name="history_btn_label"
                    value="<?= escapeNullableText($homepageContent->history_btn_label) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Button link (internal)</label>
                <input class="form-control" name="history_btn_href"
                    value="<?= escapeNullableText($homepageContent->history_btn_href) ?>">
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save History</button>
            </div>
        </div>

        <!-- STORIES -->
        <h2 class="h5 mb-2 cms-section-title cms-title-stories">Stories Section</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-stories">
            <div class="col-md-6">
                <label class="form-label">Image upload</label>
                <input class="form-control" type="file" name="stories_image_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->stories_image_path) ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Label</label>
                <input class="form-control" name="stories_kicker"
                    value="<?= escapeNullableText($homepageContent->stories_kicker) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Title (you can use line breaks)</label>
                <input class="form-control" name="stories_title"
                    value="<?= escapeNullableText($homepageContent->stories_title) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="stories_body_html"
                    rows="6"><?= escapeNullableText($homepageContent->stories_body_html) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button label</label>
                <input class="form-control" name="stories_btn_label"
                    value="<?= escapeNullableText($homepageContent->stories_btn_label) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Button link (internal)</label>
                <input class="form-control" name="stories_btn_href"
                    value="<?= escapeNullableText($homepageContent->stories_btn_href) ?>">
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Stories</button>
            </div>
        </div>

        <!-- PROMO: JAZZ -->
        <h2 class="h5 mb-2 cms-section-title cms-title-jazz">Jazz Section</h2>
        <div class="border rounded-3 p-3 mb-3 cms-section cms-sec-jazz">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Image upload</label>
                    <input class="form-control" type="file" name="promo_jazz_image_path" accept="image/*">
                    <div class="form-text">Current: <?= escapeNullableText($homepageContent->promo_jazz_image_path) ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tag</label>
                    <input class="form-control" name="promo_jazz_tag"
                        value="<?= escapeNullableText($homepageContent->promo_jazz_tag) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="promo_jazz_title"
                        value="<?= escapeNullableText($homepageContent->promo_jazz_title) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Body</label>
                    <input class="form-control" name="promo_jazz_body"
                        value="<?= escapeNullableText($homepageContent->promo_jazz_body) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button label</label>
                    <input class="form-control" name="promo_jazz_btn_label"
                        value="<?= escapeNullableText($homepageContent->promo_jazz_btn_label) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button link</label>
                    <input class="form-control" name="promo_jazz_btn_href"
                        value="<?= escapeNullableText($homepageContent->promo_jazz_btn_href) ?>">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Save Jazz</button>
            </div>
        </div>

        <!-- PROMO: DANCE (stored in existing promo_late_* fields to avoid DB/schema changes) -->
        <h2 class="h5 mb-2 cms-section-title cms-title-dance">Dance Section</h2>
        <div class="border rounded-3 p-3 mb-4 cms-section cms-sec-dance">
            <div class="small text-secondary mb-2">Uses existing promo_late_* CMS fields.</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Image upload</label>
                    <input class="form-control" type="file" name="promo_late_image_path" accept="image/*">
                    <div class="form-text">Current: <?= escapeNullableText($homepageContent->promo_late_image_path) ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tag</label>
                    <input class="form-control" name="promo_late_tag"
                        value="<?= escapeNullableText($homepageContent->promo_late_tag) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="promo_late_title"
                        value="<?= escapeNullableText($homepageContent->promo_late_title) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Body</label>
                    <input class="form-control" name="promo_late_body"
                        value="<?= escapeNullableText($homepageContent->promo_late_body) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button label</label>
                    <input class="form-control" name="promo_late_btn_label"
                        value="<?= escapeNullableText($homepageContent->promo_late_btn_label) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button link</label>
                    <input class="form-control" name="promo_late_btn_href"
                        value="<?= escapeNullableText($homepageContent->promo_late_btn_href) ?>">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Save Dance</button>
            </div>
        </div>

        <!-- FOOD -->
        <h2 class="h5 mb-2 cms-section-title cms-title-food">Yummy / Food Section</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-food">
            <div class="col-md-6">
                <label class="form-label">Background big word</label>
                <input class="form-control" name="food_bg_word"
                    value="<?= escapeNullableText($homepageContent->food_bg_word) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input class="form-control" name="food_title"
                    value="<?= escapeNullableText($homepageContent->food_title) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Subtitle</label>
                <input class="form-control" name="food_subtitle"
                    value="<?= escapeNullableText($homepageContent->food_subtitle) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="food_body_html"
                    rows="6"><?= escapeNullableText($homepageContent->food_body_html) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Button label</label>
                <input class="form-control" name="food_btn_label"
                    value="<?= escapeNullableText($homepageContent->food_btn_label) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Button link</label>
                <input class="form-control" name="food_btn_href"
                    value="<?= escapeNullableText($homepageContent->food_btn_href) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Left image upload</label>
                <input class="form-control" type="file" name="food_image_left_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->food_image_left_path) ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Right image upload</label>
                <input class="form-control" type="file" name="food_image_right_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->food_image_right_path) ?></div>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Yummy</button>
            </div>
        </div>

        <!-- LOCATIONS -->
        <h2 class="h5 mb-2 cms-section-title cms-title-locations">Locations Section</h2>
        <div class="row g-3 mb-4 cms-section cms-sec-locations">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input class="form-control" name="locations_title"
                    value="<?= escapeNullableText($homepageContent->locations_title) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Subtitle</label>
                <input class="form-control" name="locations_subtitle"
                    value="<?= escapeNullableText($homepageContent->locations_subtitle) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Filter heading</label>
                <input class="form-control" name="locations_filter_title"
                    value="<?= escapeNullableText($homepageContent->locations_filter_title) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Filter helper text</label>
                <input class="form-control" name="locations_filter_help"
                    value="<?= escapeNullableText($homepageContent->locations_filter_help) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Show all button label</label>
                <input class="form-control" name="locations_filter_show_all_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_show_all_label) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Food button label</label>
                <input class="form-control" name="locations_filter_food_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_food_label) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Music button label</label>
                <input class="form-control" name="locations_filter_music_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_music_label) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Jazz button label</label>
                <input class="form-control" name="locations_filter_jazz_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_jazz_label) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Story button label</label>
                <input class="form-control" name="locations_filter_story_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_story_label) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">History button label</label>
                <input class="form-control" name="locations_filter_history_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_history_label) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Dance button label</label>
                <input class="form-control" name="locations_filter_dance_label"
                    value="<?= escapeNullableText($homepageContent->locations_filter_dance_label) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Body (WYSIWYG)</label>
                <textarea class="form-control wysiwyg" name="locations_body_html"
                    rows="5"><?= escapeNullableText($homepageContent->locations_body_html) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Locations map image (upload)</label>
                <input class="form-control" type="file" name="locations_map_image_path" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($homepageContent->locations_map_image_path) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="border rounded-3 p-2 bg-body-tertiary">
                    <div class="small text-secondary mb-2">Preview</div>
                    <?php if (!empty($homepageContent->locations_map_image_path)): ?>
                    <img src="<?= escapeHtml($homepageContent->locations_map_image_path) ?>" alt="Map preview"
                        style="width:100%; height:160px; object-fit:cover; border-radius:12px;">
                    <?php else: ?>
                    <div class="text-secondary small">No map image set yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm">Save Locations</button>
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