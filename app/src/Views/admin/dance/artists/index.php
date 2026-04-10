<?php

/**
 * @var \App\ViewModels\Admin\Dance\DanceArtistIndexViewModel $viewModel
 * @var string $csrfToken
 */

$title = $viewModel->title;
$css = $viewModel->css;

require_once __DIR__ . '/../../../partials/head.php';
require_once __DIR__ . '/../../../partials/navbar.php';
require_once __DIR__ . '/../../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Dance Artists</h1>
            <p class="text-muted mb-0">Manage dance artist card data and fixed artist detail pages from the Dance CMS.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
            <a href="/admin/dance/artists/create" class="btn btn-primary">Create Dance Artist</a>
        </div>
    </div>

    <div class="mb-3 text-muted"><?= (int) $viewModel->totalArtists ?> dance artists</div>

    <?php if ($viewModel->items === []): ?>
    <div class="alert alert-secondary mb-0">No dance artists have been created yet.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Artist</th>
                    <th>Type</th>
                    <th>Sessions</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($viewModel->items as $item): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($item->imageUrl !== ''): ?>
                            <img src="<?= htmlspecialchars($item->imageUrl) ?>" alt="<?= htmlspecialchars($item->name) ?>" class="img-thumbnail rounded-3" width="56" height="56">
                            <?php endif; ?>
                            <div>
                                <strong class="d-block"><?= htmlspecialchars($item->name) ?></strong>
                                <?php if ($item->slug !== ''): ?>
                                <span class="small text-muted">/<?= htmlspecialchars($item->slug) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($item->type) ?></td>
                    <td>
                        <div><?= (int) $item->sessionsCount ?> sessions</div>
                        <div class="small text-muted"><?= (int) $item->sectionsCount ?> content sections</div>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= htmlspecialchars($item->editUrl) ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                            <a href="<?= htmlspecialchars($item->detailEditUrl) ?>" class="btn btn-dark btn-sm">Edit Detail Page</a>
                            <form method="post" action="<?= htmlspecialchars($item->deleteAction) ?>" onsubmit="return confirm('Delete this artist and its linked records?');">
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

<?php require __DIR__ . '/../../../partials/footer.php'; ?>
