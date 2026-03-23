<?php

/** @var \App\ViewModels\Admin\PageSections\PageSectionEditViewModel $viewModel */
/** @var string $csrfToken */

use App\Enum\SectionType;

$css = '/css/admin/cms-text-editor.css';

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';

$inputs = $viewModel->inputs;
$errors = $viewModel->errors;
$isCreate = $viewModel->id === 0;
$isEventHeroSection = $viewModel->sectionType === 'event_hero';
$existingImageFieldName = $isEventHeroSection ? 'existing_header_image' : 'existing_image_url';
$imageUploadFieldName = $isEventHeroSection ? 'header_image' : 'image_file';
$imageUploadFieldId = $isEventHeroSection ? 'header_image' : 'image_file';
$currentImageLabel = $isEventHeroSection ? 'Current Header Hero Image' : 'Current Image';
$uploadImageLabel = $isEventHeroSection ? 'Upload Header Hero Image' : 'Upload New Image';
$sectionTypeReloadUrl = $isCreate
    ? '/admin/pages/' . (int) $viewModel->pageId . '/sections/create'
    : str_replace('/update', '/edit', $viewModel->formAction);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1"><?= htmlspecialchars($viewModel->heading) ?></h1>
            <p class="mb-0">
                <strong>Context:</strong> <?= htmlspecialchars($viewModel->eventType) ?>
            </p>
        </div>

        <a href="/admin/pages/<?= (int) $viewModel->pageId ?>/sections" class="btn btn-outline-secondary">
            Back to Sections
        </a>
    </div>

    <?php if (isset($errors['form'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errors['form']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="<?= htmlspecialchars($existingImageFieldName) ?>"
            value="<?= htmlspecialchars((string) ($inputs['image_url'] ?? '')) ?>">

        <div class="mb-3">
            <label for="section_type" class="form-label">Section Type</label>
            <select id="section_type" name="section_type"
                class="form-select <?= isset($errors['section_type']) ? 'is-invalid' : '' ?>"
                data-section-reload-url="<?= htmlspecialchars($sectionTypeReloadUrl) ?>">
                <?php foreach ($viewModel->sectionTypeOptions as $sectionTypeOption): ?>
                <?php $sectionTypeLabel = SectionType::tryFrom($sectionTypeOption)?->label() ?? ucwords(str_replace('_', ' ', $sectionTypeOption)); ?>
                <option value="<?= htmlspecialchars($sectionTypeOption) ?>"
                    <?= $sectionTypeOption === $viewModel->sectionType ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sectionTypeLabel) ?>
                </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors['section_type'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['section_type']) ?></div>
            <?php endif; ?>
            <div class="form-text">Changing the section type reloads the editor fields for this page context.</div>
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" class="form-control <?= isset($errors['sort_order']) ? 'is-invalid' : '' ?>"
                id="sort_order" name="sort_order"
                value="<?= htmlspecialchars((string) ($inputs['sort_order'] ?? '0')) ?>">
            <?php if (isset($errors['sort_order'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['sort_order']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" role="switch" id="is_visible" name="is_visible" value="1"
                <?= ($inputs['is_visible'] ?? '0') === '1' ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_visible">Visible</label>
        </div>

        <?php if ($viewModel->showLabelText): ?>
        <div class="mb-3">
            <label for="label_text" class="form-label">Label Text</label>
            <input type="text" class="form-control <?= isset($errors['label_text']) ? 'is-invalid' : '' ?>"
                id="label_text" name="label_text"
                value="<?= htmlspecialchars((string) ($inputs['label_text'] ?? '')) ?>">
            <?php if (isset($errors['label_text'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['label_text']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->showSubtitle): ?>
        <div class="mb-3">
            <label for="subtitle" class="form-label">Subtitle</label>
            <input type="text" class="form-control <?= isset($errors['subtitle']) ? 'is-invalid' : '' ?>" id="subtitle"
                name="subtitle" value="<?= htmlspecialchars((string) ($inputs['subtitle'] ?? '')) ?>">
            <?php if (isset($errors['subtitle'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['subtitle']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->showTitle): ?>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title"
                name="title" value="<?= htmlspecialchars((string) ($inputs['title'] ?? '')) ?>">
            <?php if (isset($errors['title'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php foreach ($viewModel->structuredFields as $field): ?>
        <?php
            $fieldKey = (string) $field['key'];
            $fieldName = 'structured[' . $fieldKey . ']';
            $fieldId = 'structured_' . $fieldKey;
            $fieldLabel = (string) $field['label'];
            $fieldType = (string) ($field['type'] ?? 'text');
            $fieldValue = (string) ($field['value'] ?? '');
            $fieldError = $errors['structured.' . $fieldKey] ?? null;
            $fieldUsesTextEditor = (bool) ($field['usesTextEditor'] ?? false);
        ?>
        <div class="mb-3">
            <label for="<?= htmlspecialchars($fieldId) ?>" class="form-label"><?= htmlspecialchars($fieldLabel) ?></label>
            <?php if ($fieldType === 'textarea' ): ?>
            <textarea id="<?= htmlspecialchars($fieldId) ?>" name="<?= htmlspecialchars($fieldName) ?>"
                class="form-control <?= $fieldError !== null ? 'is-invalid' : '' ?>"
                rows="4" <?= $fieldUsesTextEditor ? 'data-cms-text' : '' ?>><?= htmlspecialchars($fieldValue) ?></textarea>
            <?php else: ?>
            <input type="text" id="<?= htmlspecialchars($fieldId) ?>" name="<?= htmlspecialchars($fieldName) ?>"
                class="form-control <?= $fieldError !== null ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($fieldValue) ?>">
            <?php endif; ?>
            <?php if ($fieldError !== null): ?>
            <div class="invalid-feedback <?= $fieldUsesTextEditor ? 'd-block' : '' ?>"><?= htmlspecialchars((string) $fieldError) ?></div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if ($viewModel->showContent): ?>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea class="form-control" id="content" name="content"
                rows="8" <?= $viewModel->showContentEditor ? 'data-cms-text' : '' ?>><?= htmlspecialchars((string) ($inputs['content'] ?? '')) ?></textarea>
        </div>
        <?php endif; ?>

        <?php if ($viewModel->showImageUpload): ?>
        <div class="mb-4">
            <label class="form-label"><?= htmlspecialchars($currentImageLabel) ?></label>
            <div class="mb-2">
                <?php if ($viewModel->currentImagePreviewUrl !== ''): ?>
                <div class="small text-muted mb-2"><?= htmlspecialchars((string) ($inputs['image_url'] ?? '')) ?></div>
                <img src="<?= htmlspecialchars($viewModel->currentImagePreviewUrl) ?>" alt="Current section image"
                    class="img-fluid rounded-4">
                <?php else: ?>
                <div class="text-muted">No image selected.</div>
                <?php endif; ?>
            </div>

            <label for="<?= htmlspecialchars($imageUploadFieldId) ?>" class="form-label"><?= htmlspecialchars($uploadImageLabel) ?></label>
            <input type="file" class="form-control <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>"
                id="<?= htmlspecialchars($imageUploadFieldId) ?>" name="<?= htmlspecialchars($imageUploadFieldName) ?>" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
            <?php if (isset($errors['image_file'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['image_file']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php foreach ($viewModel->structuredImageFields as $field): ?>
        <?php
            $fieldKey = (string) $field['key'];
            $fieldLabel = (string) $field['label'];
            $fieldError = $errors['structured.' . $fieldKey] ?? null;
            $currentValue = (string) ($field['currentValue'] ?? '');
            $currentPreviewUrl = (string) ($field['currentPreviewUrl'] ?? '');
        ?>
        <div class="mb-4">
            <label class="form-label"><?= htmlspecialchars($fieldLabel) ?></label>
            <input type="hidden" name="structured_existing_images[<?= htmlspecialchars($fieldKey) ?>]"
                value="<?= htmlspecialchars($currentValue) ?>">

            <?php if ($currentPreviewUrl !== ''): ?>
            <div class="mb-2">
                <div class="small text-muted mb-2"><?= htmlspecialchars($currentValue) ?></div>
                <img src="<?= htmlspecialchars($currentPreviewUrl) ?>" alt="<?= htmlspecialchars($fieldLabel) ?>"
                    class="img-fluid rounded-4">
            </div>
            <?php else: ?>
            <div class="text-muted mb-2">No image selected.</div>
            <?php endif; ?>

            <input type="file" class="form-control <?= $fieldError !== null ? 'is-invalid' : '' ?>"
                id="structured_image_<?= htmlspecialchars($fieldKey) ?>"
                name="structured_images[<?= htmlspecialchars($fieldKey) ?>]" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
            <?php if ($fieldError !== null): ?>
            <div class="invalid-feedback"><?= htmlspecialchars((string) $fieldError) ?></div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if ($viewModel->showButton): ?>
        <div class="mb-3">
            <label for="button_text" class="form-label">Button Text</label>
            <input type="text" class="form-control <?= isset($errors['button_text']) ? 'is-invalid' : '' ?>"
                id="button_text" name="button_text"
                value="<?= htmlspecialchars((string) ($inputs['button_text'] ?? '')) ?>">
            <?php if (isset($errors['button_text'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['button_text']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="button_url" class="form-label">Button URL</label>
            <input type="text" class="form-control <?= isset($errors['button_url']) ? 'is-invalid' : '' ?>"
                id="button_url" name="button_url"
                value="<?= htmlspecialchars((string) ($inputs['button_url'] ?? '')) ?>">
            <?php if (isset($errors['button_url'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['button_url']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $isCreate ? 'Create Section' : 'Save Changes' ?></button>
            <a href="/admin/pages/<?= (int) $viewModel->pageId ?>/sections" class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sectionTypeSelect = document.getElementById('section_type');

    if (!sectionTypeSelect) {
        return;
    }

    sectionTypeSelect.addEventListener('change', function () {
        const reloadUrl = sectionTypeSelect.dataset.sectionReloadUrl || '';

        if (reloadUrl === '') {
            return;
        }

        const nextUrl = new URL(reloadUrl, window.location.origin);
        nextUrl.searchParams.set('section_type', sectionTypeSelect.value);
        window.location.href = nextUrl.toString();
    });
});
</script>

<?php require __DIR__ . '/../../partials/footer.php'; ?>


