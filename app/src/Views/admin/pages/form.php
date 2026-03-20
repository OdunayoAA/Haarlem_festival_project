<?php

/** @var \App\ViewModels\Admin\Pages\PageFormViewModel $viewModel */
/** @var string $csrfToken */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <label for="page_type" class="form-label">Page Type</label>
        <select class="form-select <?= $viewModel->pageTypeError !== '' ? 'is-invalid' : '' ?>"
            id="page_type" name="page_type" data-page-type-select>
            <?php foreach ($viewModel->pageTypeOptions as $option): ?>
            <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                <?= htmlspecialchars($option->label) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if ($viewModel->pageTypeError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->pageTypeError) ?></div>
        <?php endif; ?>
        <div class="form-text">Choose whether this is a fixed page or a landing page before filling in the rest of the form.</div>
    </div>

    <div class="col-12" data-page-type-panel="fixed">
        <div class="alert alert-secondary mb-0">
            Fixed pages come from the shared CMS page definitions. Use this for shared pages like the homepage.
        </div>
    </div>

    <div class="col-12 d-none" data-page-type-panel="landing">
        <div class="alert alert-secondary mb-0">
            Landing pages also come from shared CMS page definitions, so the title and slug stay consistent across the site.
        </div>
    </div>

    <div class="col-12 col-lg-6" data-page-type-field="fixed landing">
        <label for="page_definition_id" class="form-label">Shared Page</label>
        <select class="form-select <?= $viewModel->pageError !== '' ? 'is-invalid' : '' ?>"
            id="page_definition_id" name="page_definition_id">
            <?php foreach ($viewModel->pageOptions as $option): ?>
            <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                <?= htmlspecialchars($option->label) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if ($viewModel->pageError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->pageError) ?></div>
        <?php endif; ?>
        <div class="form-text">Pick the shared page definition from the database instead of typing the slug manually.</div>
    </div>

    <div class="col-12 col-lg-6">
        <label class="form-label">Derived Title</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->derivedTitle) ?>" readonly>
        <div class="form-text">This value comes from the selected shared page definition.</div>
    </div>

    <div class="col-12 col-lg-6">
        <label class="form-label">Derived Slug</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->derivedSlug) ?>" readonly>
        <div class="form-text">Slugs are controlled by the shared database structure instead of manual typing.</div>
    </div>
</div>

<script>
(() => {
    const pageTypeSelect = document.querySelector('[data-page-type-select]');
    const fieldGroups = Array.from(document.querySelectorAll('[data-page-type-field]'));
    const panels = Array.from(document.querySelectorAll('[data-page-type-panel]'));

    if (!pageTypeSelect) {
        return;
    }

    const applyPageTypeState = () => {
        const selectedType = pageTypeSelect.value;

        fieldGroups.forEach((group) => {
            const allowedTypes = (group.getAttribute('data-page-type-field') || '').split(' ').filter(Boolean);
            const isVisible = allowedTypes.includes(selectedType);

            group.classList.toggle('d-none', !isVisible);

            group.querySelectorAll('input, select, textarea').forEach((element) => {
                element.disabled = !isVisible;
            });
        });

        panels.forEach((panel) => {
            panel.classList.toggle('d-none', panel.getAttribute('data-page-type-panel') !== selectedType);
        });
    };

    pageTypeSelect.addEventListener('change', applyPageTypeState);
    applyPageTypeState();
})();
</script>
