<?php

use App\Enum\CmsPageType;
use App\Enum\EventType;

/** @var \App\ViewModels\Admin\Pages\PageListItemViewModel[] $fixedPageItems */
/** @var \App\ViewModels\Admin\Pages\PageListItemViewModel[] $landingPageItems */
/** @var \App\ViewModels\Admin\Pages\PageListItemViewModel[] $eventPageItems */
/** @var string $csrfToken */

$title = 'All Pages - Haarlem Festival CMS';
$css = '/css/admin/cms-dashboard.css';

$selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
$selectedPageType = trim((string) ($_GET['page_type'] ?? CmsPageType::All->value));
$totalPages = count($fixedPageItems) + count($landingPageItems);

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
                        Manage homepage and landing pages here. Individual event records now live in the shared event CMS.
                    </p>
                </div>

                <div class="cms-dashboard-actions">
                    <a href="/admin/cms" class="btn btn-outline-light btn-lg">Back to Dashboard</a>
                    <a href="/admin/pages/create" class="btn btn-light btn-lg">Create Page</a>
                    <a href="/admin/events" class="btn btn-outline-light btn-lg">Manage Events</a>
                </div>
            </div>

            <div class="cms-dashboard-stats">
                <article class="cms-stat-card">
                    <span>Visible In This View</span>
                    <strong><?= (int) $totalPages ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Fixed Pages</span>
                    <strong><?= (int) count($fixedPageItems) ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Landing Pages</span>
                    <strong><?= (int) count($landingPageItems) ?></strong>
                </article>
            </div>
        </div>
    </section>

    <section class="container py-4">
        <form method="get" action="/admin/pages" class="cms-dashboard-filters">
            <div class="cms-dashboard-filter">
                <label for="event_type">Event Type</label>
                <select id="event_type" name="event_type" class="form-select">
                    <option value="" <?= $selectedEventType === '' ? 'selected' : '' ?>>All event types</option>
                    <?php foreach (EventType::cases() as $eventType): ?>
                    <option value="<?= htmlspecialchars($eventType->value) ?>"
                        <?= strcasecmp($selectedEventType, $eventType->value) === 0 ? 'selected' : '' ?>>
                        <?= htmlspecialchars($eventType->label()) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="cms-dashboard-filter">
                <label for="page_type">Page Type</label>
                <select id="page_type" name="page_type" class="form-select">
                    <?php foreach ([CmsPageType::All, CmsPageType::Fixed, CmsPageType::Landing] as $pageType): ?>
                    <option value="<?= htmlspecialchars($pageType->value) ?>"
                        <?= $selectedPageType === $pageType->value ? 'selected' : '' ?>>
                        <?= htmlspecialchars($pageType->label()) ?>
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
                        <span>Page ID #<?= (int) $page->id ?></span>
                    </div>

                    <div class="cms-page-card__actions">
                        <a href="/admin/pages/<?= (int) $page->id ?>/edit" class="btn btn-dark">Edit Page</a>
                        <a href="/admin/pages/<?= (int) $page->id ?>/sections" class="btn btn-outline-dark">Edit Sections</a>
                        <form method="post" action="/admin/pages/<?= (int) $page->id ?>/delete" class="m-0"
                            onsubmit="return confirm('Delete this page?');">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>
        <?php
    };
    ?>

    <?php $renderGroup('Fixed content', 'Homepage and fixed pages', $fixedPageItems, 'No fixed pages match the current filters.'); ?>
    <?php $renderGroup('Landing content', 'Landing pages', $landingPageItems, 'No landing pages match the current filters.'); ?>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
