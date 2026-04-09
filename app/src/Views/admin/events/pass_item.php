<?php

use App\ViewModels\Admin\Events\EventPassViewModel;

/** @var EventPassViewModel $festivalPass */
/** @var string|int $passFieldIndex */
/** @var int $passDisplayIndex */

$fieldIndex = (string) $passFieldIndex;
$fieldId = preg_replace('/[^a-zA-Z0-9_]+/', '_', $fieldIndex) ?? 'pass';
$passFieldName = isset($passFieldName) ? (string) $passFieldName : 'passes';
$fieldName = static fn(string $name): string => $passFieldName . '[' . $fieldIndex . '][' . $name . ']';
?>

<div class="card" data-pass-item>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 mb-0" data-item-label="Pass"><?= 'Pass ' . $passDisplayIndex ?></h3>
            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-pass>Remove</button>
        </div>

        <input type="hidden" name="<?= htmlspecialchars($fieldName('id')) ?>" value="<?= htmlspecialchars($festivalPass->id) ?>">

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_title">Title</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_title" type="text" name="<?= htmlspecialchars($fieldName('title')) ?>" value="<?= htmlspecialchars($festivalPass->title) ?>" class="form-control <?= $festivalPass->titleError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($festivalPass->titleError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->titleError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_subtitle">Subtitle</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_subtitle" type="text" name="<?= htmlspecialchars($fieldName('subtitle')) ?>" value="<?= htmlspecialchars($festivalPass->subtitle) ?>" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_description">Description</label>
                <textarea id="pass_<?= htmlspecialchars($fieldId) ?>_description" name="<?= htmlspecialchars($fieldName('description')) ?>" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($festivalPass->description) ?></textarea>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_price">Price</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_price" type="number" min="0" step="0.01" name="<?= htmlspecialchars($fieldName('price')) ?>" value="<?= htmlspecialchars($festivalPass->price) ?>" class="form-control <?= $festivalPass->priceError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($festivalPass->priceError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->priceError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_badge_text">Badge Text</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_badge_text" type="text" name="<?= htmlspecialchars($fieldName('badge_text')) ?>" value="<?= htmlspecialchars($festivalPass->badgeText) ?>" class="form-control">
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_sort_order">Sort Order</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_sort_order" type="number" name="<?= htmlspecialchars($fieldName('sort_order')) ?>" value="<?= htmlspecialchars($festivalPass->sortOrder) ?>" class="form-control <?= $festivalPass->sortOrderError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($festivalPass->sortOrderError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->sortOrderError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_image_upload">Pass Image</label>
                <input type="hidden" name="<?= htmlspecialchars($fieldName('current_image_url')) ?>" value="<?= htmlspecialchars($festivalPass->imageUrl) ?>">
                <?php if ($festivalPass->imagePreviewUrl !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current pass image</div>
                    <img src="<?= htmlspecialchars($festivalPass->imagePreviewUrl) ?>" alt="<?= htmlspecialchars($festivalPass->title !== '' ? $festivalPass->title : 'Festival pass') ?>" class="img-fluid rounded mb-2">
                    <div class="small text-break"><?= htmlspecialchars($festivalPass->imageUrl) ?></div>
                </div>
                <?php endif; ?>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_image_upload" type="file" name="<?= htmlspecialchars($fieldName('image_upload')) ?>" class="form-control <?= $festivalPass->imageError !== '' ? 'is-invalid' : '' ?>" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <?php if ($festivalPass->imageError !== ''): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($festivalPass->imageError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_disclaimer">Disclaimer</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_disclaimer" type="text" name="<?= htmlspecialchars($fieldName('disclaimer')) ?>" value="<?= htmlspecialchars($festivalPass->disclaimer) ?>" class="form-control">
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label" for="pass_<?= htmlspecialchars($fieldId) ?>_button_text">Button Text</label>
                <input id="pass_<?= htmlspecialchars($fieldId) ?>_button_text" type="text" name="<?= htmlspecialchars($fieldName('button_text')) ?>" value="<?= htmlspecialchars($festivalPass->buttonText) ?>" class="form-control">
            </div>
        </div>
    </div>
</div>
