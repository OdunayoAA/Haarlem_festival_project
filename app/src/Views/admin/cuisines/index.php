<?php

/**
 * @var \App\ViewModels\Admin\Cuisines\CuisineIndexViewModel $viewModel
 * @var string $csrfToken
 */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Cuisines</h1>
            <p class="text-muted mb-0">Manage the cuisine labels used by Yummy restaurant events.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
            <a href="/admin/cuisines/create" class="btn btn-primary">Create Cuisine</a>
        </div>
    </div>

    <div class="mb-3 text-muted"><?= (int) $viewModel->totalCuisines ?> cuisines</div>

    <?php if ($viewModel->items === []): ?>
    <div class="alert alert-secondary mb-0">No cuisines found.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Cuisine</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($viewModel->items as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item->name) ?></strong></td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= htmlspecialchars($item->editUrl) ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form method="post" action="<?= htmlspecialchars($item->deleteAction) ?>" onsubmit="return confirm('Delete this cuisine?');">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
