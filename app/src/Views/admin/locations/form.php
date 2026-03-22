<?php

/** @var \App\ViewModels\Admin\Locations\LocationFormViewModel $viewModel */
/** @var string $csrfToken */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="row g-3">
    <div class="col-12">
        <label for="name" class="form-label">Location Name</label>
        <input type="text" class="form-control <?= $viewModel->nameError !== '' ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= htmlspecialchars($viewModel->name) ?>">
        <?php if ($viewModel->nameError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->nameError) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-12 col-lg-8">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($viewModel->address) ?>">
    </div>

    <div class="col-12 col-lg-4">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control" id="city" name="city" value="<?= htmlspecialchars($viewModel->city) ?>">
    </div>
</div>
