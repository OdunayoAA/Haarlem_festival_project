<?php

/**
 * @var \App\ViewModels\Admin\Cuisines\CuisineFormViewModel $viewModel
 * @var string $csrfToken
 */
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <label for="name" class="form-label">Cuisine Name</label>
        <input type="text" class="form-control <?= $viewModel->nameError !== '' ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= htmlspecialchars($viewModel->name) ?>">
        <?php if ($viewModel->nameError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->nameError) ?></div>
        <?php endif; ?>
    </div>
</div>
