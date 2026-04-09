<?php

/** @var \App\ViewModels\Admin\Dance\DanceArtistFormViewModel $viewModel */
/** @var string $csrfToken */

$form = $viewModel->form;
$css = '/css/admin/cms-text-editor.css';

require_once __DIR__ . '/../../../partials/head.php';
require_once __DIR__ . '/../../../partials/navbar.php';
require_once __DIR__ . '/../../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <h1 class="mb-0"><?= htmlspecialchars($form->heading) ?></h1>

        <div class="d-flex gap-2">
            <a href="/admin/dance/artists" class="btn btn-outline-secondary">Back to Dance Artists</a>
            <?php if ($form->detailEditUrl !== ''): ?>
            <a href="<?= htmlspecialchars($form->detailEditUrl) ?>" class="btn btn-dark">Edit Detail Page</a>
            <?php endif; ?>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <form method="post" action="<?= htmlspecialchars($form->formAction) ?>" enctype="multipart/form-data">
        <?php $viewModel = $form; require __DIR__ . '/../../artists/form.php'; ?>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><?= $form->id === null ? 'Create Dance Artist' : 'Save Changes' ?></button>
            <a href="/admin/dance/artists" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>

    <?php if ($form->id !== null): ?>
    <form method="post" action="/admin/dance/artists/<?= (int) $form->id ?>/delete" class="mt-4" onsubmit="return confirm('Delete this artist and its linked records?');">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-outline-danger">Delete Dance Artist</button>
    </form>
    <?php endif; ?>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../../partials/footer.php'; ?>
