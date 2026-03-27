<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */

if ($viewModel->mediaGroups === []) {
    return;
}
?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Detail Page Media</h2>
            <p class="text-muted mb-0">Upload the event-owned images that the selected detail-page template renders.</p>
        </div>

        <?php foreach ($viewModel->mediaGroups as $mediaGroup): ?>
        <div class="<?= $mediaGroup->eventTypeId === $viewModel->eventTypeId ? '' : 'd-none' ?>" data-event-media-group="<?= htmlspecialchars($mediaGroup->eventTypeId) ?>">
            <div class="row g-3">
                <?php foreach ($mediaGroup->slots as $slot): ?>
                <div class="col-12 col-lg-6">
                    <label for="media_slot_upload_<?= htmlspecialchars($slot->imageType) ?>" class="form-label"><?= htmlspecialchars($slot->label) ?></label>
                    <input type="hidden" name="media_slot_current[<?= htmlspecialchars($slot->imageType) ?>]" value="<?= htmlspecialchars($slot->currentValue) ?>">
                    <?php if ($slot->currentPreviewUrl !== ''): ?>
                    <div class="mb-2 rounded border p-2 bg-light">
                        <div class="small text-muted mb-2">Current media</div>
                        <img src="<?= htmlspecialchars($slot->currentPreviewUrl) ?>" alt="<?= htmlspecialchars($slot->label) ?>" class="img-fluid rounded mb-2">
                        <div class="small text-break"><?= htmlspecialchars($slot->currentValue) ?></div>
                    </div>
                    <?php endif; ?>
                    <input type="file"
                        class="form-control <?= $slot->error !== '' ? 'is-invalid' : '' ?>"
                        id="media_slot_upload_<?= htmlspecialchars($slot->imageType) ?>"
                        name="media_slot_upload[<?= htmlspecialchars($slot->imageType) ?>]"
                        accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                    <?php if ($slot->error !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($slot->error) ?></div>
                    <?php endif; ?>
                    <?php if ($slot->helpText !== ''): ?>
                    <div class="form-text"><?= htmlspecialchars($slot->helpText) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
