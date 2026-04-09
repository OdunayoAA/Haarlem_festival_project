<?php

/** @var \App\ViewModels\Admin\Homepage\HomepageLandingPageAdminViewModel $viewModel */
/** @var string $csrfToken */

$css = '/css/admin/cms-text-editor.css';
$input = $viewModel->state->input;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Edit Homepage</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->pageTitle) ?> /<?= htmlspecialchars($viewModel->slug) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Hero Banner</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-4"><label class="form-label">Eyebrow</label><input type="text" name="hero_eyebrow" value="<?= htmlspecialchars($input->hero->eyebrow) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Wordmark</label><input type="text" name="hero_wordmark" value="<?= htmlspecialchars($input->hero->wordmark) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Ribbon Text</label><input type="text" name="hero_ribbon_text" value="<?= htmlspecialchars($input->hero->ribbonText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Hero Image</label><input type="text" name="hero_image_url" value="<?= htmlspecialchars($input->hero->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Hero Image</label><input type="file" name="hero_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12"><label class="form-label">Image Alt</label><input type="text" name="hero_image_alt" value="<?= htmlspecialchars($input->hero->imageAlt) ?>" class="form-control"></div>
                    <?php if ($input->hero->imageUrl !== ''): ?>
                    <div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->hero->imageUrl)) ?>" alt="Homepage hero preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Festival About Section</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Heading</label><input type="text" name="about_title" value="<?= htmlspecialchars($input->about->title) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Highlight Word</label><input type="text" name="about_accent_word" value="<?= htmlspecialchars($input->about->accentWord) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Section Label</label><input type="text" name="about_label_text" value="<?= htmlspecialchars($input->about->labelText) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="about_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->about->body) ?></textarea></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Days Label</label><input type="text" name="about_days_label" value="<?= htmlspecialchars($input->about->daysLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Event Types Label</label><input type="text" name="about_event_types_label" value="<?= htmlspecialchars($input->about->eventTypesLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Venues Label</label><input type="text" name="about_venues_label" value="<?= htmlspecialchars($input->about->venuesLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Primary Image</label><input type="text" name="about_primary_image_url" value="<?= htmlspecialchars($input->about->primaryImageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Primary Image</label><input type="file" name="about_primary_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Secondary Image</label><input type="text" name="about_secondary_image_url" value="<?= htmlspecialchars($input->about->secondaryImageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Secondary Image</label><input type="file" name="about_secondary_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($input->about->primaryImageUrl !== ''): ?>
                    <div class="col-12 col-lg-6"><img src="<?= htmlspecialchars($viewModel->preview($input->about->primaryImageUrl)) ?>" alt="Homepage about preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                    <?php if ($input->about->secondaryImageUrl !== ''): ?>
                    <div class="col-12 col-lg-6"><img src="<?= htmlspecialchars($viewModel->preview($input->about->secondaryImageUrl)) ?>" alt="Homepage secondary preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Explore Section</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-4"><label class="form-label">Section Label</label><input type="text" name="explore_label_text" value="<?= htmlspecialchars($input->explore->labelText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-8"><label class="form-label">Heading</label><input type="text" name="explore_title" value="<?= htmlspecialchars($input->explore->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="explore_body" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->explore->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="explore_button_text" value="<?= htmlspecialchars($input->explore->buttonText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Target</label><input type="text" name="explore_button_url" value="<?= htmlspecialchars($input->explore->buttonUrl) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <?php foreach (['a' => $input->tileA, 'b' => $input->tileB, 'c' => $input->tileC, 'd' => $input->tileD] as $key => $tile): ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Explore Tile <?= strtoupper($key) ?></h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Tile Text</label><textarea name="tile_<?= $key ?>_content" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($tile->content) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Tile Image</label><input type="text" name="tile_<?= $key ?>_image_url" value="<?= htmlspecialchars($tile->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Tile Image</label><input type="file" name="tile_<?= $key ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($tile->imageUrl !== ''): ?>
                    <div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($tile->imageUrl)) ?>" alt="Homepage tile preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <?php foreach (['jazz_card' => ['heading' => 'Jazz Nightlife Card', 'input' => $input->jazzCard], 'dance_card' => ['heading' => 'Dance Nightlife Card', 'input' => $input->danceCard]] as $prefix => $card): ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3"><?= htmlspecialchars($card['heading']) ?></h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-4"><label class="form-label">Label</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_label_text" value="<?= htmlspecialchars($card['input']->labelText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-8"><label class="form-label">Heading</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_title" value="<?= htmlspecialchars($card['input']->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="<?= htmlspecialchars($prefix) ?>_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($card['input']->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_button_text" value="<?= htmlspecialchars($card['input']->buttonText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_button_url" value="<?= htmlspecialchars($card['input']->buttonUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Card Image</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_image_url" value="<?= htmlspecialchars($card['input']->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Card Image</label><input type="file" name="<?= htmlspecialchars($prefix) ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($card['input']->imageUrl !== ''): ?>
                    <div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($card['input']->imageUrl)) ?>" alt="Homepage nightlife card preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <?php foreach (['history_card' => ['heading' => 'History Feature Card', 'input' => $input->historyCard], 'stories_card' => ['heading' => 'Stories Feature Card', 'input' => $input->storiesCard], 'yummy_card' => ['heading' => 'Yummy Feature Card', 'input' => $input->yummyCard]] as $prefix => $card): ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3"><?= htmlspecialchars($card['heading']) ?></h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Heading</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_title" value="<?= htmlspecialchars($card['input']->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="<?= htmlspecialchars($prefix) ?>_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($card['input']->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Card Image</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_image_url" value="<?= htmlspecialchars($card['input']->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Card Image</label><input type="file" name="<?= htmlspecialchars($prefix) ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($card['input']->imageUrl !== ''): ?>
                    <div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($card['input']->imageUrl)) ?>" alt="Homepage feature card preview" class="img-fluid rounded border admin-cms-preview-image"></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Locations Section</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Heading</label><input type="text" name="locations_title" value="<?= htmlspecialchars($input->locations->title) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Homepage</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
