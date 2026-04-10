<?php

/** @var \App\ViewModels\Admin\Orders\OrderIndexViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="cms-dashboard-page admin-order-page">
    <section class="cms-dashboard-hero">
        <div class="container py-5">
            <?php require __DIR__ . '/../../shared/alerts.php'; ?>

            <div class="cms-dashboard-hero__panel">
                <div>
                    <p class="cms-dashboard-eyebrow">Orders</p>
                    <h1>Manage customer orders</h1>
                    <p class="cms-dashboard-intro">Review stored orders, inspect their lines, print the detail page, and export the current order library with the columns and file format you need.</p>
                </div>

                <div class="cms-dashboard-actions">
                    <a href="/admin/cms" class="btn btn-outline-light btn-lg">Back to Dashboard</a>
                    <a href="/admin/tickets/scanner" class="btn btn-outline-light btn-lg">Ticket Scanner</a>
                </div>
            </div>

            <div class="cms-dashboard-stats">
                <article class="cms-stat-card">
                    <span>Total Orders</span>
                    <strong><?= (int) $viewModel->totalOrders ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Paid Orders</span>
                    <strong><?= (int) $viewModel->paidOrders ?></strong>
                </article>
                <article class="cms-stat-card">
                    <span>Paid Amount</span>
                    <strong><?= htmlspecialchars($viewModel->paidAmountLabel) ?></strong>
                </article>
            </div>
        </div>
    </section>

    <section class="container pb-5">
        <section class="card shadow-sm mt-4">
            <div class="card-body">
                <h2 class="h4 mb-3">Export Orders</h2>
                <form method="get" action="<?= htmlspecialchars($viewModel->exportForm->action) ?>" class="row g-3">
                    <div class="col-12 col-lg-3">
                        <label for="export-format" class="form-label fw-semibold">Format</label>
                        <select id="export-format" name="format" class="form-select">
                            <?php foreach ($viewModel->exportForm->formats as $format): ?>
                            <option value="<?= htmlspecialchars($format->value) ?>" <?= $format->checked ? 'selected' : '' ?>>
                                <?= htmlspecialchars($format->label) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-lg-9">
                        <div class="form-label fw-semibold">Columns</div>
                        <div class="row g-2">
                            <?php foreach ($viewModel->exportForm->columns as $column): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="columns[]"
                                        value="<?= htmlspecialchars($column->key) ?>"
                                        id="column-<?= htmlspecialchars($column->key) ?>"
                                        <?= $column->checked ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="column-<?= htmlspecialchars($column->key) ?>">
                                        <?= htmlspecialchars($column->label) ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-dark">Export Orders</button>
                    </div>
                </form>
            </div>
        </section>

        <?php if ($viewModel->items === []): ?>
        <div class="cms-dashboard-empty mt-4">No orders have been placed yet.</div>
        <?php else: ?>
        <div class="table-responsive mt-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Created</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($viewModel->items as $item): ?>
                    <tr>
                        <td><?= (int) $item->orderId ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($item->userName) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($item->userEmail) ?></div>
                        </td>
                        <td><?= htmlspecialchars($item->statusLabel) ?></td>
                        <td><?= (int) $item->itemCount ?></td>
                        <td><?= htmlspecialchars($item->totalAmountLabel) ?></td>
                        <td><?= htmlspecialchars($item->createdAtLabel) ?></td>
                        <td class="text-end">
                            <a href="<?= htmlspecialchars($item->detailUrl) ?>" class="btn btn-outline-dark btn-sm">View Order</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
