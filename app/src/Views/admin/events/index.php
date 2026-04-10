<?php

/**
 * @var \App\ViewModels\Admin\Events\EventIndexViewModel $viewModel
 * @var string $csrfToken
 */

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
                    <h1><?= htmlspecialchars($viewModel->heading) ?></h1>
                    <p class="cms-dashboard-intro">
                        <?= htmlspecialchars($viewModel->intro) ?>
                    </p>
                </div>

                <div class="cms-dashboard-actions">
                    <div class="cms-dashboard-filter">
                        <label for="event-type-filter" class="form-label text-white mb-2">Filter by event type</label>
                        <select id="event-type-filter" class="form-select" onchange="if (this.value !== '') { window.location.href = this.value; }">
                            <?php foreach ($viewModel->eventTypeOptions as $option): ?>
                                <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($option->label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php foreach ($viewModel->heroActions as $action): ?>
                        <a href="<?= htmlspecialchars($action->url) ?>" class="<?= htmlspecialchars($action->cssClass) ?>"><?= htmlspecialchars($action->label) ?></a>
                    <?php endforeach; ?>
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

    <section class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Domain events</p>
                <h2><?= htmlspecialchars($viewModel->heading) ?></h2>
            </div>
        </div>

        <?php if ($viewModel->items === []): ?>
            <div class="cms-dashboard-empty">No events have been created yet.</div>
        <?php else: ?>
            <div class="cms-dashboard-grid">
                <?php foreach ($viewModel->items as $item): ?>
                    <article class="cms-page-card<?= $item->hasDetailPage ? ' cms-page-card--detail' : '' ?>">
                        <div class="cms-page-card__top">
                            <span class="cms-page-card__kind"><?= htmlspecialchars($item->eventType) ?></span>
                            <span class="cms-page-card__badge"><?= htmlspecialchars($item->statusLabel) ?></span>
                        </div>

                        <h3><?= htmlspecialchars($item->title) ?></h3>
                        <p class="cms-page-card__slug">/<?= htmlspecialchars($item->slug) ?></p>
                        <p class="cms-page-card__meta"><?= htmlspecialchars($item->detailPageLabel) ?></p>

                        <div class="cms-page-card__stats">
                            <span><?= (int) $item->sectionsCount ?> sections</span>
                            <span>Event ID <?= (int) $item->id ?></span>
                        </div>

                        <div class="cms-page-card__actions">
                            <?php foreach ($item->actions as $action): ?>
                                <a href="<?= htmlspecialchars($action->url) ?>" class="<?= htmlspecialchars($action->cssClass) ?>"><?= htmlspecialchars($action->label) ?></a>
                            <?php endforeach; ?>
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
