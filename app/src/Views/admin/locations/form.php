<?php

/**
 * @var \App\ViewModels\Admin\Locations\LocationFormViewModel $viewModel
 * @var string $csrfToken
 */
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

    <div class="col-12 col-lg-6">
        <label for="lat" class="form-label">Latitude <small class="text-muted">(optional — used for map pin)</small></label>
        <input type="number" step="any" class="form-control" id="lat" name="lat"
               value="<?= htmlspecialchars($viewModel->lat) ?>"
               placeholder="e.g. 52.3814">
    </div>

    <div class="col-12 col-lg-6">
        <label for="lng" class="form-label">Longitude <small class="text-muted">(optional — used for map pin)</small></label>
        <input type="number" step="any" class="form-control" id="lng" name="lng"
               value="<?= htmlspecialchars($viewModel->lng) ?>"
               placeholder="e.g. 4.6368">
    </div>
</div>
