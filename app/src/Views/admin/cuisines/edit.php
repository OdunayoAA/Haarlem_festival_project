<?php

/** @var \App\ViewModels\Admin\Cuisines\CuisineFormViewModel $viewModel */
/** @var string $csrfToken */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <h1 class="mb-0"><?= htmlspecialchars($viewModel->heading) ?></h1>
        <div class="d-flex gap-2">
            <a href="/admin/cuisines" class="btn btn-outline-secondary">Back to Cuisines</a>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" class="card card-body shadow-sm">
        <?php require __DIR__ . '/form.php'; ?>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/admin/cuisines" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>

    <form method="post" action="/admin/cuisines/<?= (int) $viewModel->id ?>/delete" class="mt-4" onsubmit="return confirm('Delete this cuisine?');">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-outline-danger">Delete Cuisine</button>
    </form>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
