<?php

/** @var \App\ViewModels\Admin\Artists\ArtistIndexViewModel $viewModel */
/** @var string $csrfToken */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Dance Artists</h1>
            <p class="text-muted mb-0">Manage dance artist detail pages and public artist-card content. Event schedules and prices stay in the event CMS flow.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/cms" class="btn btn-outline-secondary">Back to Dashboard</a>
            <a href="/admin/artists/create" class="btn btn-primary">Create Dance Artist</a>
        </div>
    </div>

    <form method="get" action="/admin/artists" class="row g-3 align-items-end mb-4">
        <div class="col-12 col-lg-4">
            <label for="q" class="form-label">Search</label>
            <input type="text" id="q" name="q" class="form-control" value="<?= htmlspecialchars($viewModel->search) ?>" placeholder="Search by artist name">
        </div>
        <div class="col-12 col-lg-4">
            <label for="type" class="form-label">Artist Type</label>
            <select id="type" name="type" class="form-select">
                <?php foreach ($viewModel->typeOptions as $option): ?>
                <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                    <?= htmlspecialchars($option->label) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-lg-4 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Apply Filters</button>
            <a href="/admin/artists" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="mb-3 text-muted"><?= (int) $viewModel->totalArtists ?> dance artists</div>

    <?php if ($viewModel->items === []): ?>
    <div class="alert alert-secondary mb-0">No artists match the current filters.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Artist</th>
                    <th>Type</th>
                    <th>Linked Event Types</th>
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
                    <td><?= htmlspecialchars($item->eventTypesLabel) ?></td>
                    <td>
                        <div><?= (int) $item->sessionsCount ?> sessions</div>
                        <div class="small text-muted"><?= (int) $item->sectionsCount ?> content sections</div>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= htmlspecialchars($item->editUrl) ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form method="post" action="/admin/artists/<?= (int) $item->id ?>/delete" onsubmit="return confirm('Delete this artist and its linked records?');">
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

