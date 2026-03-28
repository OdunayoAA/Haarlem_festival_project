<?php

use App\ViewModels\Admin\Pages\PageSectionBlockViewModel;

/** @var PageSectionBlockViewModel $block */

$form = $block->form;
$prefix = $block->fieldPrefix;
$inputName = static fn(string $name): string => $prefix . '[' . $name . ']';
$inputId = static fn(string $name): string => str_replace(['[', ']'], ['_', ''], $prefix . '_' . $name);
$errors = $form->errors;
$inputs = $form->inputs;
?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h2 class="h5 mb-1"><?= htmlspecialchars($block->heading) ?></h2>
                <div class="small text-muted"><?= htmlspecialchars($form->sectionType) ?></div>
            </div>
        </div>

        <input type="hidden" name="<?= htmlspecialchars($inputName('section_type')) ?>" value="<?= htmlspecialchars($inputs['section_type'] ?? '') ?>">
        <input type="hidden" name="<?= htmlspecialchars($inputName('sort_order')) ?>" value="<?= htmlspecialchars($inputs['sort_order'] ?? '0') ?>">

        <?php if (($errors['form'] ?? '') !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['form']) ?></div>
        <?php endif; ?>

        <?php if ($form->formNotice !== ''): ?>
        <div class="alert alert-secondary"><?= htmlspecialchars($form->formNotice) ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <?php if ($form->showTitle): ?>
            <div class="col-12">
                <label for="<?= htmlspecialchars($inputId('title')) ?>" class="form-label">Title</label>
                <input type="text" class="form-control <?= ($errors['title'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('title')) ?>"
                    name="<?= htmlspecialchars($inputName('title')) ?>"
                    value="<?= htmlspecialchars((string) ($inputs['title'] ?? '')) ?>">
                <?php if (($errors['title'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($form->showSubtitle): ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($inputId('subtitle')) ?>" class="form-label">Subtitle</label>
                <input type="text" class="form-control <?= ($errors['subtitle'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('subtitle')) ?>"
                    name="<?= htmlspecialchars($inputName('subtitle')) ?>"
                    value="<?= htmlspecialchars((string) ($inputs['subtitle'] ?? '')) ?>">
                <?php if (($errors['subtitle'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['subtitle']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($form->showLabelText): ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($inputId('label_text')) ?>" class="form-label">Label Text</label>
                <input type="text" class="form-control <?= ($errors['label_text'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('label_text')) ?>"
                    name="<?= htmlspecialchars($inputName('label_text')) ?>"
                    value="<?= htmlspecialchars((string) ($inputs['label_text'] ?? '')) ?>">
                <?php if (($errors['label_text'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['label_text']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($form->showContent): ?>
            <div class="col-12">
                <label for="<?= htmlspecialchars($inputId('content')) ?>" class="form-label">Content</label>
                <textarea class="form-control <?= ($errors['content'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('content')) ?>"
                    name="<?= htmlspecialchars($inputName('content')) ?>"
                    rows="6" <?= $form->showContentEditor ? 'data-cms-text' : '' ?>><?= htmlspecialchars((string) ($inputs['content'] ?? '')) ?></textarea>
                <?php if (($errors['content'] ?? '') !== ''): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['content']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php foreach ($form->structuredFields as $field): ?>
            <?php
            $fieldKey = (string) $field['key'];
            $fieldError = $errors['structured.' . $fieldKey] ?? '';
            $fieldId = $inputId('structured_' . $fieldKey);
            ?>
            <div class="col-12 <?= $field['type'] === 'textarea' ? '' : 'col-lg-6' ?>">
                <label for="<?= htmlspecialchars($fieldId) ?>" class="form-label"><?= htmlspecialchars((string) $field['label']) ?></label>
                <?php if ($field['type'] === 'textarea'): ?>
                <textarea class="form-control <?= $fieldError !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($fieldId) ?>"
                    name="<?= htmlspecialchars($inputName('structured][' . $fieldKey . '')) ?>"
                    rows="4" <?= !empty($field['usesTextEditor']) ? 'data-cms-text' : '' ?>><?= htmlspecialchars((string) $field['value']) ?></textarea>
                <?php else: ?>
                <input type="<?= htmlspecialchars((string) $field['type']) ?>"
                    class="form-control <?= $fieldError !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($fieldId) ?>"
                    name="<?= htmlspecialchars($inputName('structured][' . $fieldKey . '')) ?>"
                    value="<?= htmlspecialchars((string) $field['value']) ?>">
                <?php endif; ?>
                <?php if ($fieldError !== ''): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($fieldError) ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <?php if ($form->showImageUpload): ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($inputId('image_file')) ?>" class="form-label">Image</label>
                <input type="hidden" name="<?= htmlspecialchars($inputName('existing_image_url')) ?>" value="<?= htmlspecialchars((string) ($inputs['image_url'] ?? '')) ?>">
                <?php if ($form->currentImagePreviewUrl !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current image</div>
                    <img src="<?= htmlspecialchars($form->currentImagePreviewUrl) ?>" alt="<?= htmlspecialchars($block->heading) ?>" class="img-fluid rounded">
                </div>
                <?php endif; ?>
                <input type="file" class="form-control <?= ($errors['image_file'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('image_file')) ?>"
                    name="<?= htmlspecialchars($inputName('image_file')) ?>"
                    accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <?php if (($errors['image_file'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['image_file']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php foreach ($form->structuredImageFields as $field): ?>
            <?php
            $fieldKey = (string) $field['key'];
            $fieldError = $errors['structured.' . $fieldKey] ?? '';
            $fieldId = $inputId('structured_image_' . $fieldKey);
            ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($fieldId) ?>" class="form-label"><?= htmlspecialchars((string) $field['label']) ?></label>
                <input type="hidden"
                    name="<?= htmlspecialchars($inputName('structured_existing_images][' . $fieldKey . '')) ?>"
                    value="<?= htmlspecialchars((string) $field['currentValue']) ?>">
                <?php if ((string) $field['currentPreviewUrl'] !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current media</div>
                    <?php if ((string) $field['storageKind'] === 'video'): ?>
                    <video controls class="w-100 rounded">
                        <source src="<?= htmlspecialchars((string) $field['currentPreviewUrl']) ?>">
                    </video>
                    <?php else: ?>
                    <img src="<?= htmlspecialchars((string) $field['currentPreviewUrl']) ?>" alt="<?= htmlspecialchars((string) $field['label']) ?>" class="img-fluid rounded">
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <input type="file"
                    class="form-control <?= $fieldError !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($fieldId) ?>"
                    name="<?= htmlspecialchars($inputName('structured_images][' . $fieldKey . '')) ?>"
                    accept="<?= htmlspecialchars((string) $field['accept']) ?>">
                <?php if ($fieldError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($fieldError) ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <?php if ($form->showButton): ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($inputId('button_text')) ?>" class="form-label"><?= htmlspecialchars($form->buttonTextLabel) ?></label>
                <input type="text" class="form-control <?= ($errors['button_text'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('button_text')) ?>"
                    name="<?= htmlspecialchars($inputName('button_text')) ?>"
                    value="<?= htmlspecialchars((string) ($inputs['button_text'] ?? '')) ?>">
                <?php if (($errors['button_text'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['button_text']) ?></div>
                <?php endif; ?>
            </div>

            <?php if ($form->showButtonUrl): ?>
            <div class="col-12 col-lg-6">
                <label for="<?= htmlspecialchars($inputId('button_url')) ?>" class="form-label"><?= htmlspecialchars($form->buttonUrlLabel) ?></label>
                <input type="text" class="form-control <?= ($errors['button_url'] ?? '') !== '' ? 'is-invalid' : '' ?>"
                    id="<?= htmlspecialchars($inputId('button_url')) ?>"
                    name="<?= htmlspecialchars($inputName('button_url')) ?>"
                    value="<?= htmlspecialchars((string) ($inputs['button_url'] ?? '')) ?>">
                <?php if (($errors['button_url'] ?? '') !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors['button_url']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
