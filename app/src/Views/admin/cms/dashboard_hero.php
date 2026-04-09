<section class="cms-dashboard-hero">
    <div class="container py-5">
        <?php require __DIR__ . '/../../shared/alerts.php'; ?>

        <div class="cms-dashboard-hero__panel">
            <div>
                <p class="cms-dashboard-eyebrow">Admin CMS</p>
                <h1>Festival content dashboard</h1>
                <p class="cms-dashboard-intro">
                    Manage fixed landing content and domain data from one simpler CMS flow. Landing pages stay fixed, and event or artist detail pages follow their domain layout automatically.
                </p>
            </div>

            <div class="cms-dashboard-actions">
                <div class="cms-dashboard-filter">
                    <label for="dashboard-event-filter" class="form-label text-white mb-2">Filter by event type</label>
                    <select id="dashboard-event-filter" class="form-select">
                        <?php foreach ($viewModel->eventTypeFilterOptions as $option): ?>
                            <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? ' selected' : '' ?>>
                                <?= htmlspecialchars($option->label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <a href="#landing-pages" class="btn btn-light btn-lg">Landing Pages</a>
                <a href="#event-cms" class="btn btn-outline-light btn-lg">Event CMS</a>
                <a href="#support-data" class="btn btn-outline-light btn-lg">Support Data</a>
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