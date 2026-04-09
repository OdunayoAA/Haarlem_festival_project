<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */

$css = '/css/admin/cms-text-editor.css';

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <h1 class="mb-0"><?= htmlspecialchars($viewModel->heading) ?></h1>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->indexUrl) ?>" class="btn btn-outline-secondary">Back to Events</a>
            <?php if ($viewModel->detailEditUrl !== ''): ?>
            <a href="<?= htmlspecialchars($viewModel->detailEditUrl) ?>" class="btn btn-dark">Edit Detail Page</a>
            <?php endif; ?>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <?php require __DIR__ . '/form.php'; ?>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><?= $viewModel->id === null ? 'Create Event' : 'Save Changes' ?></button>
            <a href="<?= htmlspecialchars($viewModel->indexUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>

    <?php if ($viewModel->id !== null): ?>
    <form method="post" action="<?= htmlspecialchars($viewModel->deleteAction) ?>" class="mt-4" onsubmit="return confirm('Delete this event and its linked CMS data?');">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-outline-danger">Delete Event</button>
    </form>
    <?php endif; ?>
</div>

<script src="/js/cms-text-editor.js"></script>
<script src="/js/admin-event-form.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
