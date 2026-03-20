<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <h1 class="mb-4"><?= htmlspecialchars($viewModel->heading) ?></h1>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>">
        <?php require __DIR__ . '/form.php'; ?>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Create Event</button>
            <a href="/admin/events" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
