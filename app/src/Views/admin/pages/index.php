<?php

/** @var \App\ViewModels\Admin\Pages\PageListItemViewModel[] $pageItems */
/** @var string $csrfToken */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Pages</h1>
        <a href="/admin/pages/create" class="btn btn-primary">Create Page</a>
    </div>

    <?php if (empty($pageItems)): ?>
    <p>No pages found.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Event Type</th>
                    <th>Event ID</th>
                    <th>Sections</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pageItems as $page): ?>
                <tr>
                    <td><?= (int) $page->id ?></td>
                    <td><?= htmlspecialchars($page->title) ?></td>
                    <td><?= htmlspecialchars($page->slug) ?></td>
                    <td><?= htmlspecialchars($page->eventType) ?></td>
                    <td><?= htmlspecialchars($page->eventId) ?></td>
                    <td><?= (int) $page->sectionsCount ?></td>
                    <td class="d-flex gap-2">
                        <a href="/admin/pages/<?= (int) $page->id ?>/edit" class="btn btn-sm btn-outline-light">
                            Edit
                        </a>

                        <a href="/admin/pages/<?= (int) $page->id ?>/sections" class="btn btn-sm btn-outline-info">
                            Sections
                        </a>

                        <form method="post" action="/admin/pages/<?= (int) $page->id ?>/delete"
                            onsubmit="return confirm('Delete this page?');">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
