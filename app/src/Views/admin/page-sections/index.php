<?php

/** @var string $pageTitle */
/** @var int $pageId */
/** @var \App\ViewModels\Admin\PageSections\PageSectionListItemViewModel[] $sectionItems */
/** @var string $csrfToken */

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Page Sections</h1>
            <p class="mb-0">
                <strong>Page:</strong>
                <?= htmlspecialchars($pageTitle) ?>
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/pages/<?= (int) $pageId ?>/sections/create"
                class="btn btn-primary">
                Add Section
            </a>
            <a href="/admin/pages" class="btn btn-outline-secondary">Back to Pages</a>
        </div>
    </div>

    <?php if (empty($sectionItems)): ?>
    <p>No sections found for this page.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Section Type</th>
                    <th>Title</th>
                    <th>Sort Order</th>
                    <th>Visible</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sectionItems as $section): ?>
                <tr>
                    <td><?= (int) $section->id ?></td>
                    <td><?= htmlspecialchars($section->sectionType) ?></td>
                    <td><?= htmlspecialchars($section->title) ?></td>
                    <td><?= (int) $section->sortOrder ?></td>
                    <td><?= $section->isVisible ? 'Yes' : 'No' ?></td>
                    <td class="d-flex gap-2">
                        <a href="/admin/sections/<?= (int) $section->id ?>/edit" class="btn btn-sm btn-outline-light">
                            Edit
                        </a>

                        <form method="post" action="/admin/sections/<?= (int) $section->id ?>/delete"
                            onsubmit="return confirm('Delete this section?');">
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
