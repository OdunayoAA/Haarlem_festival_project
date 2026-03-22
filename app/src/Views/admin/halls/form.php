<?php

/** @var \App\ViewModels\Admin\Halls\HallFormViewModel $viewModel */
/** @var string $csrfToken */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <label for="location_id" class="form-label">Location</label>
        <select id="location_id" name="location_id" class="form-select <?= $viewModel->locationError !== '' ? 'is-invalid' : '' ?>">
            <?php foreach ($viewModel->locationOptions as $option): ?>
            <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                <?= htmlspecialchars($option->label) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if ($viewModel->locationError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->locationError) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-12 col-lg-6">
        <label for="name" class="form-label">Hall Name</label>
        <input type="text" class="form-control <?= $viewModel->nameError !== '' ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= htmlspecialchars($viewModel->name) ?>">
        <?php if ($viewModel->nameError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->nameError) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-12 col-lg-4">
        <label for="capacity" class="form-label">Capacity</label>
        <input type="number" min="0" class="form-control <?= $viewModel->capacityError !== '' ? 'is-invalid' : '' ?>" id="capacity" name="capacity" value="<?= htmlspecialchars($viewModel->capacity) ?>">
        <?php if ($viewModel->capacityError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->capacityError) ?></div>
        <?php endif; ?>
    </div>
</div>
