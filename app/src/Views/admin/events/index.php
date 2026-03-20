<?php

/** @var \App\ViewModels\Admin\Events\EventIndexViewModel $viewModel */
/** @var string $csrfToken */

$title = $viewModel->title;
$css = $viewModel->css;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
?>

<main class="cms-dashboard-page">
    <section class="cms-dashboard-hero">
        <div class="container py-5">
            <?php require __DIR__ . '/../../shared/alerts.php'; ?>

            <div class="cms-dashboard-hero__panel">
                <div>
                    <p class="cms-dashboard-eyebrow">Event CMS</p>
                    <h1>Manage festival events</h1>
                    <p class="cms-dashboard-intro">
                        Create, edit, upload media, and delete events through one shared CMS flow, then continue into sections for the linked detail page.
                    </p>
                </div>

                <div class="cms-dashboard-actions">
                    <a href="/admin/cms" class="btn btn-outline-light btn-lg">Back to Dashboard</a>
                    <a href="/admin/events/create" class="btn btn-light btn-lg">Create Event</a>
                    <a href="/admin/pages" class="btn btn-outline-light btn-lg">Manage Pages</a>
                </div>
            </div>

            <div class="cms-dashboard-stats">
                <article class="cms-stat-card">
                    <span>Total Events</span>
                    <strong><?= (int) $viewModel->totalEvents ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Events With Detail Page</span>
                    <strong><?= (int) $viewModel->eventsWithPages ?></strong>
                </article>
            </div>
        </div>
    </section>

    <section class="container py-4">
        <form method="get" action="/admin/events" class="cms-dashboard-filters">
            <div class="cms-dashboard-filter">
                <label for="event_type_id">Event Type</label>
                <select id="event_type_id" name="event_type_id" class="form-select">
                    <?php foreach ($viewModel->eventTypeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="cms-dashboard-filter cms-dashboard-filter--actions">
                <button type="submit" class="btn btn-dark">Apply Filters</button>
                <a href="/admin/events" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </section>

    <section class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">All event types</p>
                <h2>Shared event library</h2>
            </div>
        </div>

        <?php if ($viewModel->items === []): ?>
        <div class="cms-dashboard-empty">No events match the current filters.</div>
        <?php else: ?>
        <div class="cms-dashboard-grid">
            <?php foreach ($viewModel->items as $item): ?>
            <article class="cms-page-card<?= $item->hasDetailPage ? ' cms-page-card--detail' : '' ?>">
                <div class="cms-page-card__top">
                    <span class="cms-page-card__kind"><?= htmlspecialchars($item->eventType) ?></span>
                    <span class="cms-page-card__badge"><?= htmlspecialchars($item->hasDetailPage ? 'Detail page ready' : 'Event only') ?></span>
                </div>

                <h3><?= htmlspecialchars($item->title) ?></h3>
                <p class="cms-page-card__slug">/<?= htmlspecialchars($item->slug) ?></p>
                <p class="cms-page-card__meta"><?= htmlspecialchars($item->detailPageLabel) ?></p>

                <div class="cms-page-card__stats">
                    <span><?= (int) $item->sectionsCount ?> sections</span>
                    <span>Event ID #<?= (int) $item->id ?></span>
                </div>

                <div class="cms-page-card__actions">
                    <a href="<?= htmlspecialchars($item->editUrl) ?>" class="btn btn-dark">Edit Event</a>
                    <?php if ($item->sectionsUrl !== ''): ?>
                    <a href="<?= htmlspecialchars($item->sectionsUrl) ?>" class="btn btn-outline-dark">Edit Sections</a>
                    <?php endif; ?>
                </div>

                <form method="post" action="<?= htmlspecialchars($item->deleteAction) ?>" class="mt-3" onsubmit="return confirm('Delete this event and its linked CMS data?');">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="btn btn-outline-danger w-100">Delete Event</button>
                </form>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
