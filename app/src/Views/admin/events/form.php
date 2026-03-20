<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="row g-3">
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

    <div class="col-12 col-lg-6">
        <label for="title" class="form-label">Event Title</label>
        <input type="text" class="form-control <?= $viewModel->titleError !== '' ? 'is-invalid' : '' ?>"
            id="title" name="title" value="<?= htmlspecialchars($viewModel->title) ?>">
        <?php if ($viewModel->titleError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->titleError) ?></div>
        <?php endif; ?>
        <div class="form-text">The CMS derives the event slug from this title when a new event is created.</div>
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
        <label for="hero_image" class="form-label">Hero Image Path</label>
        <input type="text" class="form-control" id="hero_image" name="hero_image" value="<?= htmlspecialchars($viewModel->heroImage) ?>">
    </div>

    <div class="col-12 col-lg-4">
        <label for="promo_video_url" class="form-label">Promo Video URL</label>
        <input type="text" class="form-control" id="promo_video_url" name="promo_video_url" value="<?= htmlspecialchars($viewModel->promoVideoUrl) ?>">
    </div>

    <div class="col-12 col-lg-4">
        <label for="promo_video_thumbnail" class="form-label">Promo Video Thumbnail</label>
        <input type="text" class="form-control" id="promo_video_thumbnail" name="promo_video_thumbnail" value="<?= htmlspecialchars($viewModel->promoVideoThumbnail) ?>">
    </div>
</div>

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
