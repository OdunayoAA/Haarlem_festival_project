<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Event Basics</h2>
            <p class="text-muted mb-0">Choose the event type, then fill in the shared event information that powers the public cards and detail pages.</p>
        </div>

        <input type="hidden" name="current_card_image" value="<?= htmlspecialchars($viewModel->heroImage) ?>">
        <input type="hidden" name="current_promo_video_url" value="<?= htmlspecialchars($viewModel->promoVideoUrl) ?>">
        <input type="hidden" name="current_promo_video_thumbnail" value="<?= htmlspecialchars($viewModel->promoVideoThumbnail) ?>">

        <div class="row g-3">
            <?php if ($viewModel->showEventTypeSelector): ?>
            <div class="col-12 col-lg-6">
                <label for="event_type_id" class="form-label">Event Type</label>
                <select class="form-select <?= $viewModel->eventTypeError !== '' ? 'is-invalid' : '' ?>"
                    id="event_type_id" name="event_type_id" data-event-type-select>
                    <?php foreach ($viewModel->eventTypeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($viewModel->eventTypeError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->eventTypeError) ?></div>
                <?php endif; ?>
                <div class="form-text">Choose the event type first so the CMS can load the correct detail-page template.</div>
            </div>

            <?php foreach ($viewModel->eventTypeTemplates as $template): ?>
            <div class="col-12<?= $template->eventTypeId === $viewModel->eventTypeId ? '' : ' d-none' ?>" data-event-type-panel="<?= htmlspecialchars($template->eventTypeId) ?>">
                <div class="alert alert-secondary mb-0">
                    <strong><?= htmlspecialchars($template->eventTypeLabel) ?> template:</strong>
                    <?php if ($template->defaultSectionLabels === []): ?>
                    This event type does not use the shared event detail-page blocks.
                    <?php else: ?>
                    Detail-page blocks: <?= htmlspecialchars(implode(', ', $template->defaultSectionLabels)) ?>.
                    <?php endif; ?>
                    <?php if ($template->mediaSlotLabels !== []): ?>
                    <div class="mt-2 small text-muted">
                        Detail media uploads: <?= htmlspecialchars(implode(', ', $template->mediaSlotLabels)) ?>.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <input type="hidden" name="event_type_id" value="<?= htmlspecialchars($viewModel->eventTypeId) ?>">
            <div class="col-12 col-lg-6">
                <label class="form-label">Event Type</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->eventTypeLabel) ?>" readonly>
                <div class="form-text">The event type is locked while you edit this event.</div>
            </div>
            <?php endif; ?>

            <div class="col-12 col-lg-6">
                <label for="title" class="form-label">Event Title</label>
                <input type="text" class="form-control <?= $viewModel->titleError !== '' ? 'is-invalid' : '' ?>"
                    id="title" name="title" value="<?= htmlspecialchars($viewModel->title) ?>">
                <?php if ($viewModel->titleError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->titleError) ?></div>
                <?php endif; ?>
                <div class="form-text">The slug is generated from this title when the event is saved.</div>
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label">Derived Slug</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->derivedSlug) ?>" readonly>
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Main Description</label>
                <textarea class="form-control <?= $viewModel->descriptionError !== '' ? 'is-invalid' : '' ?>"
                    id="description" name="description" rows="6" data-cms-text><?= htmlspecialchars($viewModel->description) ?></textarea>
                <?php if ($viewModel->descriptionError !== ''): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($viewModel->descriptionError) ?></div>
                <?php endif; ?>
                <div class="form-text"><?= htmlspecialchars($viewModel->descriptionHelp) ?></div>
            </div>

            <div class="col-12<?= $viewModel->showPromoVideoFields ? ' col-lg-4' : ' col-lg-6' ?>">
                <label for="card_image_upload" class="form-label"><?= htmlspecialchars($viewModel->cardImageLabel) ?></label>
                <?php if ($viewModel->heroImage !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current image</div>
                    <img src="<?= htmlspecialchars($viewModel->heroImage) ?>" alt="Current card image" class="img-fluid rounded mb-2">
                    <div class="small text-break"><?= htmlspecialchars($viewModel->heroImage) ?></div>
                </div>
                <?php endif; ?>
                <input type="file" class="form-control <?= $viewModel->heroImageError !== '' ? 'is-invalid' : '' ?>"
                    id="card_image_upload" name="card_image_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <?php if ($viewModel->heroImageError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->heroImageError) ?></div>
                <?php endif; ?>
                <div class="form-text"><?= htmlspecialchars($viewModel->cardImageHelp) ?></div>
            </div>

            <?php if ($viewModel->showPromoVideoFields): ?>
            <div class="col-12 col-lg-4">
                <label for="promo_video_upload" class="form-label">Promo Video</label>
                <?php if ($viewModel->promoVideoUrl !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current promo video</div>
                    <?php if (preg_match('/\.(mp4|webm|ogv)$/i', $viewModel->promoVideoUrl)): ?>
                    <video controls class="w-100 rounded">
                        <source src="<?= htmlspecialchars($viewModel->promoVideoUrl) ?>">
                    </video>
                    <?php endif; ?>
                    <div class="small text-break mt-2"><?= htmlspecialchars($viewModel->promoVideoUrl) ?></div>
                </div>
                <?php endif; ?>
                <input type="file" class="form-control <?= $viewModel->promoVideoUrlError !== '' ? 'is-invalid' : '' ?>"
                    id="promo_video_upload" name="promo_video_upload" accept="video/mp4,video/webm,video/ogg">
                <?php if ($viewModel->promoVideoUrlError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->promoVideoUrlError) ?></div>
                <?php endif; ?>
                <div class="form-text"><?= htmlspecialchars($viewModel->promoVideoHelp) ?></div>
            </div>

            <div class="col-12 col-lg-4">
                <label for="promo_video_thumbnail_upload" class="form-label">Promo Video Thumbnail</label>
                <?php if ($viewModel->promoVideoThumbnail !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current promo thumbnail</div>
                    <img src="<?= htmlspecialchars($viewModel->promoVideoThumbnail) ?>" alt="Current promo thumbnail" class="img-fluid rounded mb-2">
                    <div class="small text-break"><?= htmlspecialchars($viewModel->promoVideoThumbnail) ?></div>
                </div>
                <?php endif; ?>
                <input type="file" class="form-control <?= $viewModel->promoVideoThumbnailError !== '' ? 'is-invalid' : '' ?>"
                    id="promo_video_thumbnail_upload" name="promo_video_thumbnail_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <?php if ($viewModel->promoVideoThumbnailError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->promoVideoThumbnailError) ?></div>
                <?php endif; ?>
                <div class="form-text"><?= htmlspecialchars($viewModel->promoVideoThumbnailHelp) ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
