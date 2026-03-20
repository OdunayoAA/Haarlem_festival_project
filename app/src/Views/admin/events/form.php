<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
<input type="hidden" name="current_hero_image" value="<?= htmlspecialchars($viewModel->heroImage) ?>">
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
        <div class="form-text">Choose the event type first so the CMS can reuse the correct shared detail-page structure.</div>
    </div>

    <?php foreach ($viewModel->eventTypeTemplates as $template): ?>
    <div class="col-12<?= $template->eventTypeId === $viewModel->eventTypeId ? '' : ' d-none' ?>" data-event-type-panel="<?= htmlspecialchars($template->eventTypeId) ?>">
        <div class="alert alert-secondary mb-0">
            <strong><?= htmlspecialchars($template->eventTypeLabel) ?> template:</strong>
            <?php if ($template->defaultSectionLabels === []): ?>
            This event type does not have a shared detail-page section pattern yet, so the event will be created first and sections can be added afterwards.
            <?php else: ?>
            This event type will reuse the shared detail-page sections: <?= htmlspecialchars(implode(', ', $template->defaultSectionLabels)) ?>.
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <input type="hidden" name="event_type_id" value="<?= htmlspecialchars($viewModel->eventTypeId) ?>">
    <div class="col-12 col-lg-6">
        <label class="form-label">Event Type</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->eventTypeLabel) ?>" readonly>
        <div class="form-text">This event already belongs to its current shared event type, so the template is locked while you edit it.</div>
    </div>
    <?php endif; ?>

    <div class="col-12 col-lg-6">
        <label for="title" class="form-label">Event Title</label>
        <input type="text" class="form-control <?= $viewModel->titleError !== '' ? 'is-invalid' : '' ?>"
            id="title" name="title" value="<?= htmlspecialchars($viewModel->title) ?>">
        <?php if ($viewModel->titleError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->titleError) ?></div>
        <?php endif; ?>
        <div class="form-text">The CMS derives the event slug from this title when a new event is created or renamed.</div>
    </div>

    <div class="col-12 col-lg-6">
        <label class="form-label">Derived Slug</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->derivedSlug) ?>" readonly>
        <div class="form-text">Admins do not type the slug directly.</div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($viewModel->description) ?></textarea>
        <div class="form-text">This content feeds the shared event detail pipeline.</div>
    </div>

    <div class="col-12 col-lg-4">
        <label for="hero_image_upload" class="form-label">Hero Image</label>
        <?php if ($viewModel->heroImage !== ''): ?>
        <div class="mb-2 rounded border p-2 bg-light">
            <div class="small text-muted mb-2">Current hero image</div>
            <img src="<?= htmlspecialchars($viewModel->heroImage) ?>" alt="Current hero image" class="img-fluid rounded mb-2">
            <div class="small text-break"><?= htmlspecialchars($viewModel->heroImage) ?></div>
        </div>
        <?php endif; ?>
        <input type="file" class="form-control <?= $viewModel->heroImageError !== '' ? 'is-invalid' : '' ?>"
            id="hero_image_upload" name="hero_image_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
        <?php if ($viewModel->heroImageError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->heroImageError) ?></div>
        <?php endif; ?>
        <div class="form-text">Upload a new hero image to replace the current one.</div>
    </div>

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
        <div class="form-text">Upload a promo video file directly instead of typing a URL.</div>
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
        <div class="form-text">Upload the thumbnail image used by the shared promo video block.</div>
    </div>
</div>

<?php if ($viewModel->showEventTypeSelector): ?>
<script>
(() => {
    const eventTypeSelect = document.querySelector('[data-event-type-select]');
    const panels = Array.from(document.querySelectorAll('[data-event-type-panel]'));

    if (!eventTypeSelect) {
        return;
    }

    const applyEventTypeState = () => {
        const selectedType = eventTypeSelect.value;

        panels.forEach((panel) => {
            panel.classList.toggle('d-none', panel.getAttribute('data-event-type-panel') !== selectedType);
        });
    };

    eventTypeSelect.addEventListener('change', applyEventTypeState);
    applyEventTypeState();
})();
</script>
<?php endif; ?>
