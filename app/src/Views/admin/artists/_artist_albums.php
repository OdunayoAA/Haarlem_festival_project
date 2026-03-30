<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Tracks And Albums</h2>
            <p class="text-muted mb-0">These cards feed the public dance artist tracks section and the jazz album highlight cards.</p>
        </div>

        <div class="d-flex flex-column gap-3">
            <?php foreach ($viewModel->albums as $albumIndex => $album): ?>
            <div class="card">
                <div class="card-body">
                    <h3 class="h5 mb-3">Album Card <?= $albumIndex + 1 ?></h3>

                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="album_<?= $albumIndex ?>_title">Title</label>
                            <input id="album_<?= $albumIndex ?>_title" type="text" name="albums[<?= $albumIndex ?>][title]" value="<?= htmlspecialchars($album->title) ?>" class="form-control">
                        </div>

                        <div class="col-12 col-lg-3">
                            <label class="form-label" for="album_<?= $albumIndex ?>_release_date">Release Date</label>
                            <input id="album_<?= $albumIndex ?>_release_date" type="date" name="albums[<?= $albumIndex ?>][release_date]" value="<?= htmlspecialchars($album->releaseDate) ?>" class="form-control">
                        </div>

                        <div class="col-12 col-lg-3">
                            <label class="form-label" for="album_<?= $albumIndex ?>_sort_order">Sort Order</label>
                            <input id="album_<?= $albumIndex ?>_sort_order" type="number" min="1" name="albums[<?= $albumIndex ?>][sort_order]" value="<?= htmlspecialchars($album->sortOrder) ?>" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="album_<?= $albumIndex ?>_description">Description</label>
                            <textarea id="album_<?= $albumIndex ?>_description" name="albums[<?= $albumIndex ?>][description]" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($album->description) ?></textarea>
                        </div>

                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="album_<?= $albumIndex ?>_listen_url">Listen URL</label>
                            <input id="album_<?= $albumIndex ?>_listen_url" type="text" name="albums[<?= $albumIndex ?>][listen_url]" value="<?= htmlspecialchars($album->listenUrl) ?>" class="form-control">
                        </div>

                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="album_<?= $albumIndex ?>_button_text">Button Text</label>
                            <input id="album_<?= $albumIndex ?>_button_text" type="text" name="albums[<?= $albumIndex ?>][button_text]" value="<?= htmlspecialchars($album->buttonText) ?>" class="form-control">
                        </div>

                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="album_<?= $albumIndex ?>_cover_image_upload">Cover Image</label>
                            <input type="hidden" name="albums[<?= $albumIndex ?>][current_cover_image]" value="<?= htmlspecialchars($album->coverImage) ?>">
                            <?php if ($album->coverImage !== ''): ?>
                            <div class="mb-2 rounded border p-2 bg-light">
                                <div class="small text-muted mb-2">Current cover</div>
                                <img src="<?= htmlspecialchars($album->coverImage) ?>" alt="<?= htmlspecialchars($album->title !== '' ? $album->title : 'Album cover') ?>" class="img-fluid rounded mb-2">
                                <div class="small text-break"><?= htmlspecialchars($album->coverImage) ?></div>
                            </div>
                            <?php endif; ?>
                            <input id="album_<?= $albumIndex ?>_cover_image_upload" type="file" name="albums[<?= $albumIndex ?>][cover_image_upload]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
