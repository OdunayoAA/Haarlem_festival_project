<?php

use App\ViewModels\Admin\Pages\PageIndexViewModel;
use App\ViewModels\Admin\Pages\PageListItemViewModel;

/** @var PageIndexViewModel $viewModel */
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
                    <p class="cms-dashboard-eyebrow">Page Library</p>
                    <h1>Shared pages</h1>
                    <p class="cms-dashboard-intro">
                        Manage homepage and landing-page content here. Event detail records stay in the event CMS, while Dance detail pages stay in the artist CMS.
                    </p>
                </div>

                <div class="cms-dashboard-actions">
                    <a href="/admin/cms" class="btn btn-outline-light btn-lg">Back to Dashboard</a>
                    <a href="/admin/events" class="btn btn-outline-light btn-lg">Manage Events</a>
                </div>
            </div>

            <div class="cms-dashboard-stats">
                <article class="cms-stat-card">
                    <span>Visible In This View</span>
                    <strong><?= (int) $viewModel->totalPages ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Fixed Pages</span>
                    <strong><?= (int) count($viewModel->fixedPageItems) ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Landing Pages</span>
                    <strong><?= (int) count($viewModel->landingPageItems) ?></strong>
                </article>
            </div>
        </div>
    </section>

    <section class="container py-4">
        <form method="get" action="/admin/pages" class="cms-dashboard-filters">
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
                <label for="page_type">Page Type</label>
                <select id="page_type" name="page_type" class="form-select">
                    <?php foreach ($viewModel->pageTypeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="cms-dashboard-filter cms-dashboard-filter--actions">
                <button type="submit" class="btn btn-dark">Apply Filters</button>
                <a href="/admin/pages" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </section>

    <?php
    $renderGroup = static function (string $kicker, string $heading, array $items, string $emptyText) use ($csrfToken): void {
        ?>
        <section class="container pb-5">
            <div class="cms-dashboard-section-head">
                <div>
                    <p class="cms-dashboard-section-kicker"><?= htmlspecialchars($kicker) ?></p>
                    <h2><?= htmlspecialchars($heading) ?></h2>
                </div>
            </div>

            <?php if ($items === []): ?>
            <div class="cms-dashboard-empty"><?= htmlspecialchars($emptyText) ?></div>
            <?php else: ?>
            <div class="cms-dashboard-grid">
                <?php foreach ($items as $page): ?>
                <?php /** @var PageListItemViewModel $page */ ?>
                <article class="cms-page-card">
                    <div class="cms-page-card__top">
                        <span class="cms-page-card__kind">
                            <?= htmlspecialchars($page->eventType !== '' ? 'Landing Page' : 'Fixed Page') ?>
                        </span>
                        <span class="cms-page-card__badge">
                            <?= htmlspecialchars($page->eventType !== '' ? $page->eventType : 'Generic') ?>
                        </span>
                    </div>

                    <h3><?= htmlspecialchars($page->title) ?></h3>
                    <p class="cms-page-card__slug">/<?= htmlspecialchars($page->slug) ?></p>
                    <p class="cms-page-card__meta">
                        <?php if ($page->eventType !== ''): ?>
                        <?= htmlspecialchars($page->eventType) ?> landing page
                        <?php else: ?>
                        Shared fixed page
                        <?php endif; ?>
                    </p>

                    <div class="cms-page-card__stats">
                        <span><?= (int) $page->sectionsCount ?> sections</span>
                        <span>Page ID <?= (int) $page->id ?></span>
                    </div>

                    <div class="cms-page-card__actions">
                        <a href="/admin/pages/<?= (int) $page->id ?>/edit" class="btn btn-dark">Edit Page</a>
                        <?php if ($page->isDeletable): ?>
                        <form method="post" action="/admin/pages/<?= (int) $page->id ?>/delete" class="m-0"
                            onsubmit="return confirm('Delete this page?');">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>
        <?php
    };
    ?>

    <?php $renderGroup('Fixed Pages', 'Shared platform pages', $viewModel->fixedPageItems, 'No fixed pages match the current filters.'); ?>
    <?php $renderGroup('Landing Pages', 'Event landing pages', $viewModel->landingPageItems, 'No landing pages match the current filters.'); ?>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
