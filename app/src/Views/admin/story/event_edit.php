<?php

/**
 * @var \App\ViewModels\Admin\Story\StoryEventFormViewModel $viewModel
 * @var string $csrfToken
 */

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

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="current_card_image" value="<?= htmlspecialchars($viewModel->heroImage) ?>">

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h4 mb-3">Edit Story Detail Page</h2>
                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <label for="title" class="form-label">Story Title</label>
                        <input id="title" name="title" type="text" value="<?= htmlspecialchars($viewModel->title) ?>"
                            class="form-control <?= $viewModel->titleError !== '' ? 'is-invalid' : '' ?>">
                        <?php if ($viewModel->titleError !== ''): ?><div class="invalid-feedback">
                            <?= htmlspecialchars($viewModel->titleError) ?></div><?php endif; ?>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label">Derived Slug</label>
                        <input type="text" value="<?= htmlspecialchars($viewModel->derivedSlug) ?>" class="form-control"
                            readonly>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Main Description</label>
                        <textarea id="description" name="description" rows="5"
                            class="form-control <?= $viewModel->descriptionError !== '' ? 'is-invalid' : '' ?>"
                            data-cms-text><?= htmlspecialchars($viewModel->description) ?></textarea>
                        <?php if ($viewModel->descriptionError !== ''): ?><div class="invalid-feedback d-block">
                            <?= htmlspecialchars($viewModel->descriptionError) ?></div><?php endif; ?>
                        <div class="form-text">This description feeds the Story landing cards and Story schedule cards.
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label for="card_image_upload" class="form-label">Story Card Image</label>
                        <?php if ($viewModel->heroImagePreview !== ''): ?>
                        <div class="mb-2 rounded border p-2 bg-light">
                            <div class="small text-muted mb-2">Current image</div>
                            <img src="<?= htmlspecialchars($viewModel->heroImagePreview) ?>"
                                alt="Current Story card image" class="img-fluid rounded mb-2">
                            <div class="small text-break"><?= htmlspecialchars($viewModel->heroImage) ?></div>
                        </div>
                        <?php endif; ?>
                        <input id="card_image_upload" name="card_image_upload" type="file"
                            accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"
                            class="form-control <?= $viewModel->heroImageError !== '' ? 'is-invalid' : '' ?>">
                        <?php if ($viewModel->heroImageError !== ''): ?><div class="invalid-feedback">
                            <?= htmlspecialchars($viewModel->heroImageError) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h4 mb-1">Story Sessions And Ticket Pricing</h2>
                        <p class="text-muted mb-0">Manage the real Story sessions, seats, and ticket prices.</p>
                    </div>
                    <button type="button" class="btn btn-outline-primary" data-add-session>Add Session</button>
                </div>

                <div class="d-flex flex-column gap-3" data-session-list
                    data-next-index="<?= count($viewModel->sessions) ?>">
                    <?php foreach ($viewModel->sessions as $sessionIndex => $session): ?>
                    <?php $sessionFieldIndex = (string) $sessionIndex; $sessionDisplayIndex = $sessionIndex + 1; ?>
                    <?php require __DIR__ . '/event_session_item.php'; ?>
                    <?php endforeach; ?>
                </div>

                <template data-session-template>
                    <?php $session = $viewModel->emptySession; $sessionFieldIndex = '__INDEX__'; $sessionDisplayIndex = 1; ?>
                    <?php require __DIR__ . '/event_session_item.php'; ?>
                </template>
            </div>
        </section>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit"
                class="btn btn-primary"><?= $viewModel->id === null ? 'Create Event' : 'Save Changes' ?></button>
            <a href="<?= htmlspecialchars($viewModel->indexUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>

    <?php if ($viewModel->id !== null): ?>
    <form method="post" action="<?= htmlspecialchars($viewModel->deleteAction) ?>" class="mt-4"
        onsubmit="return confirm('Delete this Story event and its linked CMS data?');">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-outline-danger">Delete Event</button>
    </form>
    <?php endif; ?>
</div>

<script src="/js/cms-text-editor.js"></script>
<script src="/js/admin-event-form.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>