<?php

/** @var \App\ViewModels\Admin\Story\StoryLandingPageAdminViewModel $viewModel */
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
            <h1 class="mb-1">Edit Story Landing Page</h1>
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
                    <div class="col-12"><label class="form-label">Title</label><input type="text" name="hero_title" value="<?= htmlspecialchars($input->hero->title) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Eyebrow</label><input type="text" name="hero_eyebrow" value="<?= htmlspecialchars($input->hero->eyebrow) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Subline</label><input type="text" name="hero_subline" value="<?= htmlspecialchars($input->hero->subline) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Subtitle</label><textarea name="hero_subtitle" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->subtitle) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Background Image URL</label><input type="text" name="hero_image_url" value="<?= htmlspecialchars($input->hero->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Background Image</label><input type="file" name="hero_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12"><label class="form-label">Image Alt</label><input type="text" name="hero_image_alt" value="<?= htmlspecialchars($input->hero->imageAlt) ?>" class="form-control"></div>
                    <?php if ($input->hero->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->hero->imageUrl)) ?>" alt="Story hero preview" class="img-fluid rounded border"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">About Section</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Title</label><input type="text" name="about_title" value="<?= htmlspecialchars($input->about->title) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Card Title</label><input type="text" name="about_subtitle" value="<?= htmlspecialchars($input->about->subtitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Label Text</label><input type="text" name="about_label_text" value="<?= htmlspecialchars($input->about->labelText) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="about_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->about->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="about_button_text" value="<?= htmlspecialchars($input->about->buttonText) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="about_button_url" value="<?= htmlspecialchars($input->about->buttonUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image URL</label><input type="text" name="about_image_url" value="<?= htmlspecialchars($input->about->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Image</label><input type="file" name="about_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Card Label</label><input type="text" name="about_image_card_label" value="<?= htmlspecialchars($input->about->imageCardLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Alt</label><input type="text" name="about_image_alt" value="<?= htmlspecialchars($input->about->imageAlt) ?>" class="form-control"></div>
                    <?php if ($input->about->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->about->imageUrl)) ?>" alt="Story about preview" class="img-fluid rounded border"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Story Info</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label">What To Expect Title</label><input type="text" name="info_expect_title" value="<?= htmlspecialchars($input->info->expectTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Budget Friendly Title</label><input type="text" name="info_budget_title" value="<?= htmlspecialchars($input->info->budgetTitle) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">What To Expect Body</label><textarea name="info_expect_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->info->expectBody) ?></textarea></div>
                    <div class="col-12"><label class="form-label">Budget Friendly Body</label><textarea name="info_budget_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->info->budgetBody) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Label</label><input type="text" name="info_button_label" value="<?= htmlspecialchars($input->info->buttonLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="info_button_href" value="<?= htmlspecialchars($input->info->buttonHref) ?>" class="form-control"></div>
                    <?php foreach (['1' => $input->info->galleryImageOne, '2' => $input->info->galleryImageTwo, '3' => $input->info->galleryImageThree, '4' => $input->info->galleryImageFour] as $index => $image): ?>
                    <div class="border rounded p-3 mb-3">
                        <h3 class="h6">Gallery Image <?= htmlspecialchars($index) ?></h3>
                        <div class="row g-3">
                            <div class="col-12 col-lg-6"><label class="form-label">Image URL</label><input type="text" name="info_gallery_<?= htmlspecialchars($index) ?>_url" value="<?= htmlspecialchars($image->imageUrl) ?>" class="form-control"></div>
                            <div class="col-12 col-lg-6"><label class="form-label">Alt Text</label><input type="text" name="info_gallery_<?= htmlspecialchars($index) ?>_alt" value="<?= htmlspecialchars($image->altText) ?>" class="form-control"></div>
                            <div class="col-12 col-lg-6"><label class="form-label">Upload New Image</label><input type="file" name="info_gallery_<?= htmlspecialchars($index) ?>_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                            <?php if ($image->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($image->imageUrl)) ?>" alt="Story gallery preview" class="img-fluid rounded border"></div><?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Story Cards</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="cards_title" value="<?= htmlspecialchars($input->cards->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Intro Body</label><textarea name="cards_intro_body" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->cards->introBody) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Filters Label</label><input type="text" name="cards_filters_label" value="<?= htmlspecialchars($input->cards->filtersLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">All Filter Label</label><input type="text" name="cards_all_filter_label" value="<?= htmlspecialchars($input->cards->allFilterLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Time Label</label><input type="text" name="cards_time_label" value="<?= htmlspecialchars($input->cards->timeLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Location Label</label><input type="text" name="cards_location_label" value="<?= htmlspecialchars($input->cards->locationLabel) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Card Action Label</label><input type="text" name="cards_action_label" value="<?= htmlspecialchars($input->cards->cardActionLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Bottom CTA Eyebrow</label><input type="text" name="cards_bottom_eyebrow" value="<?= htmlspecialchars($input->cards->bottomCtaEyebrow) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Bottom CTA Title</label><input type="text" name="cards_bottom_title" value="<?= htmlspecialchars($input->cards->bottomCtaTitle) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Bottom CTA Body</label><textarea name="cards_bottom_body" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->cards->bottomCtaBody) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Bottom CTA Button Label</label><input type="text" name="cards_bottom_button_label" value="<?= htmlspecialchars($input->cards->bottomCtaButtonLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Bottom CTA Button URL</label><input type="text" name="cards_bottom_button_href" value="<?= htmlspecialchars($input->cards->bottomCtaButtonHref) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Story Landing Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
