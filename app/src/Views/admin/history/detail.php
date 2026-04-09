<?php

/** @var \App\ViewModels\Admin\History\HistoryDetailPageAdminViewModel $viewModel */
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
            <h1 class="mb-1">Edit History Detail Page</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->state->eventTitle) ?>
                /<?= htmlspecialchars($viewModel->state->slug) ?></div>
        </div>
        <div class="d-flex gap-2"><a href="<?= htmlspecialchars($viewModel->backUrl) ?>"
                class="btn btn-outline-secondary">Back to Events</a><a href="/admin/cms"
                class="btn btn-outline-secondary">Back to Dashboard</a></div>
    </div>
    <?php if ($viewModel->state->formError !== ''): ?><div class="alert alert-danger">
        <?= htmlspecialchars($viewModel->state->formError) ?></div><?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Hero</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text"
                            name="hero_title" value="<?= htmlspecialchars($input->heroTitle) ?>" class="form-control">
                    </div>
                    <div class="col-12 col-lg-6"><label class="form-label">Title Line One</label><input type="text"
                            name="hero_line_one" value="<?= htmlspecialchars($input->heroLineOne) ?>"
                            class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Title Line Two</label><input type="text"
                            name="hero_line_two" value="<?= htmlspecialchars($input->heroLineTwo) ?>"
                            class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload Background Image</label><input
                            type="file" name="hero_image_upload" class="form-control"
                            accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12 col-lg-3"><label class="form-label">Button Text</label><input type="text"
                            name="hero_button_text" value="<?= htmlspecialchars($input->heroButtonText) ?>"
                            class="form-control"></div>
                    <div class="col-12 col-lg-3"><label class="form-label">Button URL</label><input type="text"
                            name="hero_button_url" value="<?= htmlspecialchars($input->heroButtonUrl) ?>"
                            class="form-control"></div><?php if ($input->heroImageUrl !== ''): ?><div class="col-12">
                        <img src="<?= htmlspecialchars($viewModel->preview($input->heroImageUrl)) ?>" alt="Hero preview"
                            class="img-fluid rounded border">
                    </div><?php endif; ?>
                </div>
            </div>
        </section>
        <?php foreach ([['explore','Explore',$input->exploreTitle,$input->exploreBadge,$input->exploreImageUrl,$input->exploreImageCaption,$input->exploreBody],['significance','Significance',$input->significanceTitle,'',$input->significanceImageUrl,$input->significanceImageCaption,$input->significanceBody],['relevance','Relevance',$input->relevanceTitle,'',$input->relevanceImageUrl,$input->relevanceImageCaption,$input->relevanceBody]] as $section): ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3"><?= htmlspecialchars($section[1]) ?></h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Title</label><input type="text"
                            name="<?= htmlspecialchars($section[0]) ?>_title"
                            value="<?= htmlspecialchars($section[2]) ?>" class="form-control"></div>
                    <?php if ($section[0] === 'explore'): ?><div class="col-12"><label
                            class="form-label">Badge</label><input type="text" name="explore_badge"
                            value="<?= htmlspecialchars($section[3]) ?>" class="form-control"></div><?php endif; ?><div
                        class="col-12 col-lg-6"><label class="form-label">Upload Image</label><input type="file"
                            name="<?= htmlspecialchars($section[0]) ?>_image_upload" class="form-control"
                            accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Image Caption</label><input type="text"
                            name="<?= htmlspecialchars($section[0]) ?>_image_caption"
                            value="<?= htmlspecialchars($section[5]) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea
                            name="<?= htmlspecialchars($section[0]) ?>_body" rows="6" class="form-control"
                            data-cms-text><?= htmlspecialchars($section[6]) ?></textarea></div>
                    <?php if ($section[4] !== ''): ?><div class="col-12"><img
                            src="<?= htmlspecialchars($viewModel->preview($section[4])) ?>" alt="Section preview"
                            class="img-fluid rounded border"></div><?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Location</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Title</label><input type="text" name="location_title"
                            value="<?= htmlspecialchars($input->locationTitle) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="location_body" rows="5"
                            class="form-control" data-cms-text><?= htmlspecialchars($input->locationBody) ?></textarea>
                    </div>
                    <div class="col-12 col-lg-4"><label class="form-label">Latitude</label><input type="text"
                            name="location_lat" value="<?= htmlspecialchars($input->locationLat) ?>"
                            class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Longitude</label><input type="text"
                            name="location_lng" value="<?= htmlspecialchars($input->locationLng) ?>"
                            class="form-control"></div>
                    <div class="col-12 col-lg-4"><label class="form-label">Zoom</label><input type="text"
                            name="location_zoom" value="<?= htmlspecialchars($input->locationZoom) ?>"
                            class="form-control"></div>
                </div>
            </div>
        </section>
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Save History Detail Page</button><a
                href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
