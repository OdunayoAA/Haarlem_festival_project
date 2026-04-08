<?php

use App\ViewModels\Admin\Pages\PageEditorViewModel;

/** @var PageEditorViewModel $viewModel */
/** @var string $csrfToken */

$title = $viewModel->pageTitle;
$css = $viewModel->css;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1"><?= htmlspecialchars($viewModel->heading) ?></h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->title) ?><?php if ($viewModel->slug !== ''): ?> /<?= htmlspecialchars($viewModel->slug) ?><?php endif; ?></div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary"><?= htmlspecialchars($viewModel->backLabel) ?></a>
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="alert alert-secondary mb-4">
            <strong><?= htmlspecialchars($viewModel->pageKindLabel) ?>:</strong>
            This page editor updates the real DB-backed content blocks that the public page renders.
        </div>

        <?php foreach ($viewModel->blocks as $block): ?>
        <?php require __DIR__ . '/_block.php'; ?>
        <?php endforeach; ?>

        <?php require __DIR__ . '/_festival_passes.php'; ?>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<script src="/js/admin-event-form.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>

