<?php

use App\ViewModels\Admin\Content\FixedPageSectionViewModel;

/** @var object $viewModel */
/** @var string $csrfToken */

$css = '/css/admin/cms-text-editor.css';

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1"><?= htmlspecialchars($viewModel->heading) ?></h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->title) ?><?php if ($viewModel->slug !== ''): ?> /<?= htmlspecialchars($viewModel->slug) ?><?php endif; ?></div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary"><?= htmlspecialchars($viewModel->backLabel) ?></a>
            <?php if ($viewModel->backUrl !== '/admin/cms'): ?>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="alert alert-secondary mb-4">
            This editor updates the real stored section rows that the current public page already renders.
        </div>

        <?php foreach ($viewModel->sections as $index => $section): ?>
        <?php
        /** @var FixedPageSectionViewModel $section */
        $prefix = $section->fieldPrefix;
        $inputName = static fn(string $name): string => $prefix . '[' . $name . ']';
        $inputId = static fn(string $name): string => str_replace(['[', ']'], ['_', ''], $prefix . '_' . $name);
        ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <h2 class="h5 mb-1"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $section->sectionType))) ?></h2>
                    <div class="small text-muted"><?= htmlspecialchars($section->sectionType) ?></div>
                </div>

                <input type="hidden" name="<?= htmlspecialchars($inputName('id')) ?>" value="<?= (int) $section->id ?>">
                <input type="hidden" name="<?= htmlspecialchars($inputName('section_type')) ?>" value="<?= htmlspecialchars($section->sectionType) ?>">
                <input type="hidden" name="<?= htmlspecialchars($inputName('sort_order')) ?>" value="<?= htmlspecialchars($section->sortOrder) ?>">

                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('title')) ?>" class="form-label">Title</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('title')) ?>"
                            name="<?= htmlspecialchars($inputName('title')) ?>"
                            value="<?= htmlspecialchars($section->title) ?>">
                    </div>

                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('subtitle')) ?>" class="form-label">Subtitle</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('subtitle')) ?>"
                            name="<?= htmlspecialchars($inputName('subtitle')) ?>"
                            value="<?= htmlspecialchars($section->subtitle) ?>">
                    </div>

                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('label_text')) ?>" class="form-label">Label Text</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('label_text')) ?>"
                            name="<?= htmlspecialchars($inputName('label_text')) ?>"
                            value="<?= htmlspecialchars($section->labelText) ?>">
                    </div>

                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('button_text')) ?>" class="form-label">Button Text</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('button_text')) ?>"
                            name="<?= htmlspecialchars($inputName('button_text')) ?>"
                            value="<?= htmlspecialchars($section->buttonText) ?>">
                    </div>

                    <div class="col-12">
                        <label for="<?= htmlspecialchars($inputId('button_url')) ?>" class="form-label">Button URL</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('button_url')) ?>"
                            name="<?= htmlspecialchars($inputName('button_url')) ?>"
                            value="<?= htmlspecialchars($section->buttonUrl) ?>">
                    </div>

                    <div class="col-12">
                        <label for="<?= htmlspecialchars($inputId('content')) ?>" class="form-label">Content</label>
                        <textarea class="form-control"
                            id="<?= htmlspecialchars($inputId('content')) ?>"
                            name="<?= htmlspecialchars($inputName('content')) ?>"
                            rows="8" data-cms-text><?= htmlspecialchars($section->content) ?></textarea>
                        <?php if ($section->isJsonContent): ?>
                        <div class="form-text">This section currently stores structured JSON. Keep the JSON valid when editing it.</div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('image_url')) ?>" class="form-label">Image URL</label>
                        <input type="text" class="form-control"
                            id="<?= htmlspecialchars($inputId('image_url')) ?>"
                            name="<?= htmlspecialchars($inputName('image_url')) ?>"
                            value="<?= htmlspecialchars($section->imageUrl) ?>">
                    </div>

                    <div class="col-12 col-lg-6">
                        <label for="<?= htmlspecialchars($inputId('image_file')) ?>" class="form-label">Upload New Image</label>
                        <input type="file" class="form-control"
                            id="<?= htmlspecialchars($inputId('image_file')) ?>"
                            name="<?= htmlspecialchars($inputName('image_file')) ?>"
                            accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                    </div>

                    <?php if ($section->imageUrl !== ''): ?>
                    <div class="col-12">
                        <div class="rounded border p-2 bg-light">
                            <div class="small text-muted mb-2">Current image</div>
                            <img src="<?= htmlspecialchars($section->imageUrl) ?>" alt="<?= htmlspecialchars($section->sectionType) ?>" class="img-fluid rounded">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
