<?php

/**
 * @var \App\ViewModels\Admin\Jazz\JazzDetailPageAdminViewModel $viewModel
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
            <h1 class="mb-1">Edit Jazz Detail Page</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->state->eventTitle) ?> /<?= htmlspecialchars($viewModel->state->slug) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to Events</a>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($viewModel->state->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->state->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <section class="card shadow-sm mb-4"><div class="card-body"><h2 class="h5 mb-3">Hero</h2><div class="row g-3"><div class="col-12 col-lg-6"><label class="form-label">Title</label><input type="text" name="hero_title" value="<?= htmlspecialchars($input->heroTitle) ?>" class="form-control"></div><div class="col-12 col-lg-6"><label class="form-label">Back Button Text</label><input type="text" name="hero_button_text" value="<?= htmlspecialchars($input->heroButtonText) ?>" class="form-control"></div><div class="col-12"><label class="form-label">Body</label><textarea name="hero_body" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->heroBody) ?></textarea></div></div></div></section>

        <section class="card shadow-sm mb-4"><div class="card-body"><h2 class="h5 mb-3">Session Meta</h2><div class="row g-3"><div class="col-12 col-lg-6"><label class="form-label">Button Text</label><input type="text" name="meta_button_text" value="<?= htmlspecialchars($input->metaButtonText) ?>" class="form-control"></div><div class="col-12 col-lg-6"><label class="form-label">Button URL</label><input type="text" name="meta_button_url" value="<?= htmlspecialchars($input->metaButtonUrl) ?>" class="form-control"></div><div class="col-12 col-lg-3"><label class="form-label">Starts Label</label><input type="text" name="starts_label" value="<?= htmlspecialchars($input->startsLabel) ?>" class="form-control"></div><div class="col-12 col-lg-3"><label class="form-label">Ends Label</label><input type="text" name="ends_label" value="<?= htmlspecialchars($input->endsLabel) ?>" class="form-control"></div><div class="col-12 col-lg-3"><label class="form-label">Price Label</label><input type="text" name="price_label" value="<?= htmlspecialchars($input->priceLabel) ?>" class="form-control"></div><div class="col-12 col-lg-3"><label class="form-label">Location Label</label><input type="text" name="location_label" value="<?= htmlspecialchars($input->locationLabel) ?>" class="form-control"></div><div class="col-12"><label class="form-label">Empty State Text</label><textarea name="meta_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->metaBody) ?></textarea></div></div></div></section>

        <section class="card shadow-sm mb-4"><div class="card-body"><h2 class="h5 mb-3">Description</h2><div class="row g-3"><div class="col-12"><label class="form-label">Title</label><input type="text" name="description_title" value="<?= htmlspecialchars($input->descriptionTitle) ?>" class="form-control"></div><div class="col-12"><label class="form-label">Body</label><textarea name="description_body" rows="6" class="form-control" data-cms-text><?= htmlspecialchars($input->descriptionBody) ?></textarea></div></div></div></section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Albums And Highlights</h2>

                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label class="form-label">Section Title</label>
                        <input type="text" name="albums_title" value="<?= htmlspecialchars($input->albumsTitle) ?>" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Empty State Text</label>
                        <textarea name="albums_body" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($input->albumsBody) ?></textarea>
                    </div>
                </div>

                <?php foreach ([1, 2, 3] as $index): ?>
                <?php
                $suffix = ['', 'One', 'Two', 'Three'][$index];
                $title = 'album' . $suffix . 'Title';
                $date = 'album' . $suffix . 'ReleaseDate';
                $body = 'album' . $suffix . 'Description';
                $url = 'album' . $suffix . 'ListenUrl';
                $button = 'album' . $suffix . 'ButtonText';
                $image = 'album' . $suffix . 'CoverImage';
                ?>
                <div class="border rounded p-3 mb-3">
                    <h3 class="h6">Album <?= $index ?></h3>

                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="album_<?= $index ?>_title" value="<?= htmlspecialchars($input->$title) ?>" class="form-control">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Release Date</label>
                            <input type="text" name="album_<?= $index ?>_release_date" value="<?= htmlspecialchars($input->$date) ?>" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="album_<?= $index ?>_description" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($input->$body) ?></textarea>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Listen URL</label>
                            <input type="text" name="album_<?= $index ?>_listen_url" value="<?= htmlspecialchars($input->$url) ?>" class="form-control">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="album_<?= $index ?>_button_text" value="<?= htmlspecialchars($input->$button) ?>" class="form-control">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Upload Cover Image</label>
                            <input type="file" name="album_<?= $index ?>_cover_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                        </div>

                        <?php if ($input->$image !== ''): ?>
                        <div class="col-12">
                            <div class="rounded border p-2 bg-light">
                                <div class="small text-muted mb-2">Current cover</div>
                                <img src="<?= htmlspecialchars($viewModel->preview($input->$image)) ?>" alt="Album cover" class="img-fluid rounded border admin-cms-preview-image">
                                <div class="small text-break mt-2"><?= htmlspecialchars($input->$image) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="card shadow-sm mb-4"><div class="card-body"><h2 class="h5 mb-3">Gallery</h2><div class="row g-3"><div class="col-12"><label class="form-label">Title</label><input type="text" name="gallery_title" value="<?= htmlspecialchars($input->galleryTitle) ?>" class="form-control"></div><div class="col-12"><label class="form-label">Empty State Text</label><textarea name="gallery_empty_text" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($input->galleryEmptyText) ?></textarea></div></div></div></section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Jazz Detail Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
