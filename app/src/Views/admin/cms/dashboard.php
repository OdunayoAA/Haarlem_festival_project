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
                        Manage fixed landing content and domain data from one simpler CMS flow. Landing pages stay fixed, and event or artist detail pages follow their domain layout automatically.
                    </p>
                </div>

                <div class="cms-dashboard-actions">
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

    <section id="landing-pages" class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Fixed content</p>
                <h2>Landing pages</h2>
            </div>
        </div>

        <div class="cms-dashboard-grid">
            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Homepage</span><span class="cms-page-card__badge">Fixed</span></div>
                <h3>Homepage</h3>
                <p class="cms-page-card__slug">/</p>
                <p class="cms-page-card__meta">Edit the real homepage sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/homepage" class="btn btn-dark">Edit Homepage</a>
                </div>
            </article>
            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Jazz</span><span class="cms-page-card__badge">Landing</span></div>
                <h3>Jazz</h3>
                <p class="cms-page-card__slug">/jazz</p>
                <p class="cms-page-card__meta">Edit the real Jazz landing sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/jazz" class="btn btn-dark">Edit Landing</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Story</span><span class="cms-page-card__badge">Landing</span></div>
                <h3>Story</h3>
                <p class="cms-page-card__slug">/stories</p>
                <p class="cms-page-card__meta">Edit the real Story landing sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/story" class="btn btn-dark">Edit Landing</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Yummy</span><span class="cms-page-card__badge">Landing</span></div>
                <h3>Yummy</h3>
                <p class="cms-page-card__slug">/yummy</p>
                <p class="cms-page-card__meta">Edit the real Yummy landing sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/yummy" class="btn btn-dark">Edit Landing</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">History</span><span class="cms-page-card__badge">Landing</span></div>
                <h3>History</h3>
                <p class="cms-page-card__slug">/history</p>
                <p class="cms-page-card__meta">Edit the real History landing sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/history" class="btn btn-dark">Edit Landing</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Dance</span><span class="cms-page-card__badge">Landing</span></div>
                <h3>Dance</h3>
                <p class="cms-page-card__slug">/dance</p>
                <p class="cms-page-card__meta">Edit the real Dance landing sections shown on the public site.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/dance" class="btn btn-dark">Edit Landing</a>
                </div>
            </article>
        </div>
    </section>

    <section id="event-cms" class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Domain data</p>
                <h2>Event CMS</h2>
            </div>
        </div>

        <div class="cms-dashboard-grid">
            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Jazz</span><span class="cms-page-card__badge">Events</span></div>
                <h3>Jazz Events</h3>
                <p class="cms-page-card__slug">/admin/jazz/events</p>
                <p class="cms-page-card__meta">Create Jazz events and edit the fixed Jazz detail pages they own.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/jazz/events" class="btn btn-dark">Manage Jazz Events</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Story</span><span class="cms-page-card__badge">Events</span></div>
                <h3>Story Events</h3>
                <p class="cms-page-card__slug">/admin/story/events</p>
                <p class="cms-page-card__meta">Create Story events and edit the real Story detail content shown on the public page.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/story/events" class="btn btn-dark">Manage Story Events</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Yummy</span><span class="cms-page-card__badge">Events</span></div>
                <h3>Yummy Events</h3>
                <p class="cms-page-card__slug">/admin/yummy/events</p>
                <p class="cms-page-card__meta">Create Yummy events and edit the fixed Yummy detail pages they own.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/yummy/events" class="btn btn-dark">Manage Yummy Events</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">History</span><span class="cms-page-card__badge">Events</span></div>
                <h3>History Events</h3>
                <p class="cms-page-card__slug">/admin/history/events</p>
                <p class="cms-page-card__meta">Create History events and edit the fixed History detail pages they own.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/history/events" class="btn btn-dark">Manage History Events</a>
                </div>
            </article>

            <article class="cms-page-card cms-page-card--detail">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Dance</span><span class="cms-page-card__badge">Events</span></div>
                <h3>Dance</h3>
                <p class="cms-page-card__slug">/admin/dance/events</p>
                <p class="cms-page-card__meta">Manage Dance events and the separate Dance artist library from one place.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/dance/events" class="btn btn-dark">Manage Dance Events</a>
                    <a href="/admin/dance/artists" class="btn btn-outline-dark">Manage Dance Artists</a>
                </div>
            </article>
        </div>
    </section>

    <section id="support-data" class="container pb-5">
        <div class="cms-dashboard-section-head">
            <div>
                <p class="cms-dashboard-section-kicker">Support data</p>
                <h2>Shared admin areas</h2>
            </div>
        </div>

        <div class="cms-dashboard-grid">
            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Locations</span><span class="cms-page-card__badge">Shared</span></div>
                <h3>Locations</h3>
                <p class="cms-page-card__meta">Manage the stored location records used across the festival.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/locations" class="btn btn-dark">Manage Locations</a>
                </div>
            </article>

            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Halls</span><span class="cms-page-card__badge">Shared</span></div>
                <h3>Halls</h3>
                <p class="cms-page-card__meta">Manage hall data without going through the event CMS.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/halls" class="btn btn-dark">Manage Halls</a>
                </div>
            </article>

            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Cuisines</span><span class="cms-page-card__badge">Shared</span></div>
                <h3>Cuisines</h3>
                <p class="cms-page-card__meta">Manage cuisine records used by Yummy events.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/cuisines" class="btn btn-dark">Manage Cuisines</a>
                </div>
            </article>

            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Orders</span><span class="cms-page-card__badge">Operations</span></div>
                <h3>Orders</h3>
                <p class="cms-page-card__meta">Review orders without mixing them into the content CMS.</p>
                <div class="cms-page-card__actions">
                    <a href="/admin/orders" class="btn btn-dark">Manage Orders</a>
                </div>
            </article>

            <article class="cms-page-card">
                <div class="cms-page-card__top"><span class="cms-page-card__kind">Users</span><span class="cms-page-card__badge">Operations</span></div>
                <h3>Users</h3>
                <p class="cms-page-card__meta">Manage users from the normal admin area.</p>
                <div class="cms-page-card__actions">
                    <a href="/users" class="btn btn-dark">Manage Users</a>
                </div>
            </article>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
