<?php

/**
 * @var \App\ViewModels\Admin\Story\StoryDetailPageAdminViewModel $viewModel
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
            <h1 class="mb-1">Edit Story Detail Page</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->eventTitle) ?> /<?= htmlspecialchars($viewModel->slug) ?></div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to Events</a>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Hero</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label">Back Label</label><input type="text" name="hero_back_label" value="<?= htmlspecialchars($input->hero->backLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Reserve Button Label</label><input type="text" name="hero_reserve_label" value="<?= htmlspecialchars($input->hero->reserveLabel) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Paragraph One</label><textarea name="hero_paragraph_one" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->paragraphOne) ?></textarea></div>
                    <div class="col-12"><label class="form-label">Paragraph Two</label><textarea name="hero_paragraph_two" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->paragraphTwo) ?></textarea></div>
                    <div class="col-12"><label class="form-label">Paragraph Three</label><textarea name="hero_paragraph_three" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->paragraphThree) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Caption</label><input type="text" name="hero_image_caption" value="<?= htmlspecialchars($input->hero->imageCaption) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Alt</label><input type="text" name="hero_image_alt" value="<?= htmlspecialchars($input->hero->imageAlt) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Hero Image URL</label><input type="text" name="hero_image_url" value="<?= htmlspecialchars($input->hero->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Hero Image</label><input type="file" name="hero_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($input->hero->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->hero->imageUrl)) ?>" alt="Hero preview" class="img-fluid rounded border"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Info Panels</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label">Left Title</label><input type="text" name="left_info_title" value="<?= htmlspecialchars($input->infoPanels->leftInfoTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Right Title</label><input type="text" name="right_info_title" value="<?= htmlspecialchars($input->infoPanels->rightInfoTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Left Body</label><textarea name="left_info_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->infoPanels->leftInfoBody) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Right Body</label><textarea name="right_info_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->infoPanels->rightInfoBody) ?></textarea></div>
                    <div class="col-12"><label class="form-label">Left Note</label><textarea name="left_info_note" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->infoPanels->leftInfoNote) ?></textarea></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Highlights</h2>
                <div class="row g-3 mb-3"><div class="col-12"><label class="form-label">Highlights Heading</label><input type="text" name="highlights_title" value="<?= htmlspecialchars($input->highlights->highlightsTitle) ?>" class="form-control"></div></div>
                <?php foreach (['highlight1' => $input->highlights->cardOne, 'highlight2' => $input->highlights->cardTwo, 'highlight3' => $input->highlights->cardThree] as $prefix => $card): ?>
                <div class="border rounded p-3 mb-3">
                    <h3 class="h6"><?= htmlspecialchars(strtoupper($prefix)) ?></h3>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6"><label class="form-label">Title</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_title" value="<?= htmlspecialchars($card->title) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Image URL</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_image_url" value="<?= htmlspecialchars($card->imageUrl) ?>" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Body</label><textarea name="<?= htmlspecialchars($prefix) ?>_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($card->body) ?></textarea></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Upload New Image</label><input type="file" name="<?= htmlspecialchars($prefix) ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                        <?php if ($card->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($card->imageUrl)) ?>" alt="Highlight preview" class="img-fluid rounded border"></div><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Media And Schedule</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label">Left Card Title</label><input type="text" name="media_left_title" value="<?= htmlspecialchars($input->mediaSchedule->mediaLeftTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Left Image Alt</label><input type="text" name="media_left_image_alt" value="<?= htmlspecialchars($input->mediaSchedule->mediaLeftImageAlt) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Left Image URL</label><input type="text" name="media_left_image" value="<?= htmlspecialchars($input->mediaSchedule->mediaLeftImage) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Left Image</label><input type="file" name="media_left_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Preview Video URL</label><input type="text" name="preview_video" value="<?= htmlspecialchars($input->mediaSchedule->previewVideo) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Preview Title</label><input type="text" name="preview_title" value="<?= htmlspecialchars($input->mediaSchedule->previewTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Preview Meta</label><input type="text" name="preview_meta" value="<?= htmlspecialchars($input->mediaSchedule->previewMeta) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Preview Tip Heading</label><input type="text" name="preview_tip_primary" value="<?= htmlspecialchars($input->mediaSchedule->previewTipPrimary) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Preview Tip Body</label><textarea name="preview_tip_secondary" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->mediaSchedule->previewTipSecondary) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Right Card Title</label><input type="text" name="media_right_title" value="<?= htmlspecialchars($input->mediaSchedule->mediaRightTitle) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Schedule Action Label</label><input type="text" name="schedule_action_label" value="<?= htmlspecialchars($input->mediaSchedule->scheduleActionLabel) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Schedule Intro</label><textarea name="schedule_intro" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->mediaSchedule->scheduleIntro) ?></textarea></div>
                    <div class="col-12"><label class="form-label">Schedule Note</label><textarea name="schedule_note" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->mediaSchedule->scheduleNote) ?></textarea></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Day Label</label><input type="text" name="schedule_day_label" value="<?= htmlspecialchars($input->mediaSchedule->scheduleDayLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Time Label</label><input type="text" name="schedule_time_label" value="<?= htmlspecialchars($input->mediaSchedule->scheduleTimeLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Show Label</label><input type="text" name="schedule_show_label" value="<?= htmlspecialchars($input->mediaSchedule->scheduleShowLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Language Label</label><input type="text" name="schedule_language_label" value="<?= htmlspecialchars($input->mediaSchedule->scheduleLanguageLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Price Label</label><input type="text" name="schedule_price_label" value="<?= htmlspecialchars($input->mediaSchedule->schedulePriceLabel) ?>" class="form-control"></div>
                    <?php if ($input->mediaSchedule->mediaLeftImage !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->mediaSchedule->mediaLeftImage)) ?>" alt="Preview media" class="img-fluid rounded border"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Gallery</h2>
                <div class="row g-3 mb-3"><div class="col-12"><label class="form-label">Gallery Heading</label><input type="text" name="gallery_title" value="<?= htmlspecialchars($input->gallery->title) ?>" class="form-control"></div></div>
                <?php foreach (['gallery1' => $input->gallery->imageOne, 'gallery2' => $input->gallery->imageTwo, 'gallery3' => $input->gallery->imageThree] as $prefix => $image): ?>
                <div class="border rounded p-3 mb-3">
                    <h3 class="h6"><?= htmlspecialchars(strtoupper($prefix)) ?></h3>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6"><label class="form-label">Image URL</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_image_url" value="<?= htmlspecialchars($image->imageUrl) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Alt Text</label><input type="text" name="<?= htmlspecialchars($prefix) ?>_alt" value="<?= htmlspecialchars($image->altText) ?>" class="form-control"></div>
                        <div class="col-12 col-lg-6"><label class="form-label">Upload New Image</label><input type="file" name="<?= htmlspecialchars($prefix) ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                        <?php if ($image->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($image->imageUrl)) ?>" alt="Gallery preview" class="img-fluid rounded border"></div><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Story Detail Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
