<?php

/**
 * @var \App\ViewModels\Admin\History\HistoryLandingPageAdminViewModel $viewModel
 * @var string $csrfToken
 */

$css = '/css/admin/cms-text-editor.css';
$input = $viewModel->state->input;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Edit History Landing Page</h1>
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

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">Hero Banner</h2>
            <div class="row g-3">
                <div class="col-12 col-lg-4"><label class="form-label">Top Line</label><input type="text" name="hero_text_top" value="<?= htmlspecialchars($input->hero->heroTextTop) ?>" class="form-control"></div>
                <div class="col-12 col-lg-4"><label class="form-label">Middle Line</label><input type="text" name="hero_text_middle" value="<?= htmlspecialchars($input->hero->heroTextMiddle) ?>" class="form-control"></div>
                <div class="col-12 col-lg-4"><label class="form-label">Bottom Line</label><input type="text" name="hero_text_bottom" value="<?= htmlspecialchars($input->hero->heroTextBottom) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="hero_button_text" value="<?= htmlspecialchars($input->hero->buttonText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="hero_button_url" value="<?= htmlspecialchars($input->hero->buttonUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Background Image</label><input type="text" name="hero_background_image_url" value="<?= htmlspecialchars($input->hero->backgroundImageUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Upload New Background Image</label><input type="file" name="hero_background_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Sphere Image</label><input type="text" name="hero_sphere_image_url" value="<?= htmlspecialchars($input->hero->sphereImageUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Upload New Sphere Image</label><input type="file" name="hero_sphere_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                <div class="col-12"><label class="form-label">Sphere Caption</label><input type="text" name="hero_sphere_caption" value="<?= htmlspecialchars($input->hero->sphereCaption) ?>" class="form-control"></div>
            </div>
        </div></section>

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">About Section</h2>
            <div class="row g-3">
                <div class="col-12 col-lg-4"><label class="form-label">Label</label><input type="text" name="about_label_text" value="<?= htmlspecialchars($input->about->labelText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-8"><label class="form-label">Heading</label><input type="text" name="about_heading" value="<?= htmlspecialchars($input->about->heading) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Body</label><textarea name="about_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->about->body) ?></textarea></div>
                <div class="col-12 col-lg-6"><label class="form-label">Card Image</label><input type="text" name="about_card_image_url" value="<?= htmlspecialchars($input->about->cardImageUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Upload New Card Image</label><input type="file" name="about_card_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Card Label</label><input type="text" name="about_card_bullet_text" value="<?= htmlspecialchars($input->about->cardBulletText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Card Heading</label><input type="text" name="about_card_heading" value="<?= htmlspecialchars($input->about->cardHeading) ?>" class="form-control"></div>
            </div>
        </div></section>

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">Explore Section</h2>
            <div class="row g-3">
                <div class="col-12 col-lg-4"><label class="form-label">Label</label><input type="text" name="explore_label_text" value="<?= htmlspecialchars($input->explore->labelText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-8"><label class="form-label">Heading</label><input type="text" name="explore_heading" value="<?= htmlspecialchars($input->explore->heading) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Body</label><textarea name="explore_body_text" rows="7" class="form-control" data-cms-text><?= htmlspecialchars($input->explore->bodyText) ?></textarea></div>
                <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="explore_button_text" value="<?= htmlspecialchars($input->explore->buttonText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="explore_button_url" value="<?= htmlspecialchars($input->explore->buttonUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Top Left Image</label><input type="text" name="explore_top_left_image_url" value="<?= htmlspecialchars($input->explore->topLeftImageUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Upload New Top Left Image</label><input type="file" name="explore_top_left_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                <div class="col-12"><label class="form-label">Top Left Text</label><input type="text" name="explore_top_left_text" value="<?= htmlspecialchars($input->explore->topLeftText) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Top Right Text</label><input type="text" name="explore_top_right_text" value="<?= htmlspecialchars($input->explore->topRightText) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Bottom Left Text</label><input type="text" name="explore_bottom_left_text" value="<?= htmlspecialchars($input->explore->bottomLeftText) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Bottom Right Image</label><input type="text" name="explore_bottom_right_image_url" value="<?= htmlspecialchars($input->explore->bottomRightImageUrl) ?>" class="form-control"></div>
                <div class="col-12 col-lg-6"><label class="form-label">Upload New Bottom Right Image</label><input type="file" name="explore_bottom_right_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                <div class="col-12"><label class="form-label">Bottom Right Text</label><input type="text" name="explore_bottom_right_text" value="<?= htmlspecialchars($input->explore->bottomRightText) ?>" class="form-control"></div>
            </div>
        </div></section>

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">Stroll Section</h2>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Heading</label><input type="text" name="stroll_heading" value="<?= htmlspecialchars($input->stroll->heading) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Subtitle</label><textarea name="stroll_subtitle" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($input->stroll->subtitle) ?></textarea></div>
            </div>
        </div></section>

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">Locations Section</h2>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">View Button Label</label><input type="text" name="locations_view_button_label" value="<?= htmlspecialchars($input->locations->viewButtonLabel) ?>" class="form-control"></div>
            </div>
        </div></section>

        <section class="card shadow-sm mb-4"><div class="card-body">
            <h2 class="h5 mb-3">Tickets Section</h2>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Heading</label><input type="text" name="tickets_heading" value="<?= htmlspecialchars($input->tickets->heading) ?>" class="form-control"></div>
                <div class="col-12"><label class="form-label">Intro Text</label><textarea name="tickets_intro" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->tickets->intro) ?></textarea></div>
                <?php foreach (['regular_ticket' => ['heading' => 'Regular Ticket Card', 'input' => $input->tickets->regularTicket], 'family_ticket' => ['heading' => 'Family Ticket Card', 'input' => $input->tickets->familyTicket]] as $prefix => $ticket): ?>
                <div class="border rounded p-3">
                    <h3 class="h6 mb-3"><?= htmlspecialchars($ticket['heading']) ?></h3>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6"><label class="form-label">Title</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_title" value="<?= htmlspecialchars($ticket['input']->title) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Subtitle</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_subtitle" value="<?= htmlspecialchars($ticket['input']->subtitle) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Price Label</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_price_label" value="<?= htmlspecialchars($ticket['input']->priceLabel) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Price</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_price" value="<?= htmlspecialchars($ticket['input']->price) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-4"><label class="form-label">Perk One</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_perk_one" value="<?= htmlspecialchars($ticket['input']->perkOne) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-4"><label class="form-label">Perk Two</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_perk_two" value="<?= htmlspecialchars($ticket['input']->perkTwo) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-4"><label class="form-label">Perk Three</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_perk_three" value="<?= htmlspecialchars($ticket['input']->perkThree) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Ticket Image</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_image_url" value="<?= htmlspecialchars($ticket['input']->imageUrl) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Upload New Ticket Image</label><input type="file" name="<?= htmlspecialchars($prefix) ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="col-12 col-lg-4"><label class="form-label">Day Options</label><textarea name="tickets_days_text" rows="4" class="form-control"><?= htmlspecialchars($input->tickets->daysText) ?></textarea></div>
                <div class="col-12 col-lg-4"><label class="form-label">Time Options</label><textarea name="tickets_times_text" rows="4" class="form-control"><?= htmlspecialchars($input->tickets->timesText) ?></textarea></div>
                <div class="col-12 col-lg-4"><label class="form-label">Language Options</label><textarea name="tickets_languages_text" rows="4" class="form-control"><?= htmlspecialchars($input->tickets->languagesText) ?></textarea></div>
                <div class="col-12 col-lg-4"><label class="form-label">Max Spots</label><input type="number" min="0" name="tickets_max_spots" value="<?= htmlspecialchars((string) $input->tickets->maxSpots) ?>" class="form-control"></div>
            </div>
        </div></section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save History Landing Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
