<?php

/** @var \App\ViewModels\Admin\Dance\DanceArtistPageAdminViewModel $viewModel */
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
            <h1 class="mb-1">Edit Dance Artist Page</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->pageTitle) ?> /<?= htmlspecialchars($viewModel->slug) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to Artists</a>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Artist Hero</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label">Top Songs Heading</label><input type="text" name="hero_top_songs_heading" value="<?= htmlspecialchars($input->hero->topSongsHeading) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Top Albums Heading</label><input type="text" name="hero_top_albums_heading" value="<?= htmlspecialchars($input->hero->topAlbumsHeading) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Schedule Button Label</label><input type="text" name="hero_schedule_button_label" value="<?= htmlspecialchars($input->hero->scheduleButtonLabel) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Button Target</label><input type="text" value="#event-schedule" class="form-control" disabled></div>
                    <div class="col-12"><label class="form-label">Intro Text</label><textarea name="hero_intro_text" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->introText) ?></textarea></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Artist Tracks</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="tracks_title" value="<?= htmlspecialchars($input->tracks->title) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Career Highlights</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="career_title" value="<?= htmlspecialchars($input->career->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="career_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->career->body) ?></textarea></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Event Schedule</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="schedule_title" value="<?= htmlspecialchars($input->schedule->title) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Gallery</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="gallery_title" value="<?= htmlspecialchars($input->gallery->title) ?>" class="form-control"></div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Platforms</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Platform List</label><textarea name="platforms_list" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->platforms->platformList) ?></textarea></div>
                </div>
            </div>
        </section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Dance Artist Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
