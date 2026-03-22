<?php

/** @var \App\ViewModels\Admin\CmsDashboardViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="cms-dashboard-page">
    <section class="cms-dashboard-hero">
        <div class="container py-5">
            <?php require __DIR__ . '/../../shared/alerts.php'; ?>

            <div class="cms-dashboard-hero__panel">
                <div>
                    <p class="cms-dashboard-eyebrow">Admin CMS</p>
                    <h1>Festival content dashboard</h1>
                    <p class="cms-dashboard-intro">
                        Manage homepage content, landing pages, event detail pages, and supporting festival entities from one shared CMS flow.
                    </p>
                </div>

                <div class="cms-dashboard-actions">
                    <a href="/admin/events/create" class="btn btn-light btn-lg">Create Event</a>
                    <a href="/admin/events" class="btn btn-outline-light btn-lg">Open Events</a>
                    <a href="<?= htmlspecialchars($viewModel->createRestaurantUrl) ?>" class="btn btn-outline-light btn-lg">Create Restaurant</a>
                    <a href="<?= htmlspecialchars($viewModel->restaurantsUrl) ?>" class="btn btn-outline-light btn-lg">Manage Restaurants</a>
                    <a href="/admin/artists" class="btn btn-outline-light btn-lg">Manage Artists</a>
                    <a href="/admin/locations" class="btn btn-outline-light btn-lg">Manage Locations</a>
                    <a href="/admin/halls" class="btn btn-outline-light btn-lg">Manage Halls</a>
                    <a href="/admin/cuisines" class="btn btn-outline-light btn-lg">Manage Cuisines</a>
                    <a href="/admin/orders" class="btn btn-outline-light btn-lg">Manage Orders</a>
                    <a href="/admin/pages" class="btn btn-outline-light btn-lg">Manage Pages</a>
                    <a href="/users" class="btn btn-outline-light btn-lg">Manage Users</a>
                </div>
            </div>

            <div class="cms-dashboard-stats">
                <article class="cms-stat-card">
                    <span>Total Pages</span>
                    <strong><?= (int) $viewModel->totalPages ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Landing Pages</span>
                    <strong><?= (int) $viewModel->landingPagesCount ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Event Detail Pages</span>
                    <strong><?= (int) $viewModel->eventPagesCount ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Visible Sections</span>
                    <strong><?= (int) $viewModel->totalSections ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Artists</span>
                    <strong><?= (int) $viewModel->totalArtists ?></strong>
                </article>
            </div>
        </div>
    </section>

    <section class="container py-4">
        <form method="get" action="/admin/cms" class="cms-dashboard-filters">
            <div class="cms-dashboard-filter">
                <label for="event_type">Event Type</label>
                <select id="event_type" name="event_type" class="form-select">
                    <?php foreach ($viewModel->eventTypeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="cms-dashboard-filter">
                <label for="section_type">Section Type</label>
                <select id="section_type" name="section_type" class="form-select">
                    <?php foreach ($viewModel->sectionTypeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="cms-dashboard-filter cms-dashboard-filter--actions">
                <button type="submit" class="btn btn-dark">Apply Filters</button>
                <a href="/admin/cms" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </section>

    <section class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Fixed content</p>
                <h2>Homepage and landing pages</h2>
            </div>
            <a href="/admin/pages" class="btn btn-outline-dark">Browse pages</a>
        </div>

        <?php if ($viewModel->landingPages === []): ?>
        <div class="cms-dashboard-empty">No landing pages match the current filters.</div>
        <?php else: ?>
        <div class="cms-dashboard-grid">
            <?php foreach ($viewModel->landingPages as $page): ?>
            <article class="cms-page-card">
                <div class="cms-page-card__top">
                    <span class="cms-page-card__kind"><?= htmlspecialchars($page->pageKindLabel) ?></span>
                    <span class="cms-page-card__badge"><?= htmlspecialchars($page->eventType !== '' ? $page->eventType : 'Generic') ?></span>
                </div>

                <h3><?= htmlspecialchars($page->title) ?></h3>
                <p class="cms-page-card__slug">/<?= htmlspecialchars($page->slug) ?></p>
                <p class="cms-page-card__meta"><?= htmlspecialchars($page->eventLabel) ?></p>

                <div class="cms-page-card__stats">
                    <span><?= (int) $page->sectionsCount ?> sections</span>
                    <span><?= htmlspecialchars($page->sectionSummary) ?></span>
                </div>

                <div class="cms-page-card__actions">
                    <a href="<?= htmlspecialchars($page->sectionsUrl) ?>" class="btn btn-dark">Edit Sections</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <section class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Event content</p>
                <h2>Event detail pages</h2>
            </div>
            <a href="/admin/events" class="btn btn-outline-dark">Browse events</a>
        </div>

        <?php if ($viewModel->eventPages === []): ?>
        <div class="cms-dashboard-empty">No event detail pages match the current filters.</div>
        <?php else: ?>
        <div class="cms-dashboard-grid">
            <?php foreach ($viewModel->eventPages as $page): ?>
            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top">
                    <span class="cms-page-card__kind"><?= htmlspecialchars($page->pageKindLabel) ?></span>
                    <span class="cms-page-card__badge"><?= htmlspecialchars($page->eventType !== '' ? $page->eventType : 'Event') ?></span>
                </div>

                <h3><?= htmlspecialchars($page->title) ?></h3>
                <p class="cms-page-card__slug">/<?= htmlspecialchars($page->slug) ?></p>
                <p class="cms-page-card__meta"><?= htmlspecialchars($page->eventLabel) ?></p>

                <div class="cms-page-card__stats">
                    <span><?= (int) $page->sectionsCount ?> sections</span>
                    <span><?= htmlspecialchars($page->sectionSummary) ?></span>
                </div>

                <div class="cms-page-card__actions">
                    <a href="<?= htmlspecialchars($page->editUrl) ?>" class="btn btn-dark">Edit Event</a>
                    <a href="<?= htmlspecialchars($page->sectionsUrl) ?>" class="btn btn-outline-dark">Edit Sections</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
