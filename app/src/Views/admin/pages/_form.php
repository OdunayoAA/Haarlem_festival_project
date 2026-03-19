<?php

/** @var \App\ViewModels\Admin\Pages\PageFormViewModel $viewModel */
/** @var string $csrfToken */

$inputs = $viewModel->inputs;
$errors = $viewModel->errors;
?>

<?php if (isset($errors['form'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($errors['form']) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<div class="mb-3">
    <label for="event_id" class="form-label">Event ID</label>
    <input type="text" class="form-control <?= isset($errors['event_id']) ? 'is-invalid' : '' ?>" id="event_id"
        name="event_id" value="<?= htmlspecialchars($inputs['event_id'] ?? '') ?>">
    <?php if (isset($errors['event_id'])): ?>
    <div class="invalid-feedback"><?= htmlspecialchars($errors['event_id']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="event_type_id" class="form-label">Event Type ID</label>
    <input type="text" class="form-control <?= isset($errors['event_type_id']) ? 'is-invalid' : '' ?>"
        id="event_type_id" name="event_type_id" value="<?= htmlspecialchars($inputs['event_type_id'] ?? '') ?>">
    <?php if (isset($errors['event_type_id'])): ?>
    <div class="invalid-feedback"><?= htmlspecialchars($errors['event_type_id']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title"
        value="<?= htmlspecialchars($inputs['title'] ?? '') ?>">
    <?php if (isset($errors['title'])): ?>
    <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="slug" class="form-label">Slug</label>
    <input type="text" class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" id="slug" name="slug"
        value="<?= htmlspecialchars($inputs['slug'] ?? '') ?>">
    <?php if (isset($errors['slug'])): ?>
    <div class="invalid-feedback"><?= htmlspecialchars($errors['slug']) ?></div>
    <?php endif; ?>
</div>
