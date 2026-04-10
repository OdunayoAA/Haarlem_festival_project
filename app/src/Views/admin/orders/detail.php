<?php

/**
 * @var \App\ViewModels\Admin\Orders\OrderDetailViewModel $viewModel
 * @var string $csrfToken
 */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="admin-order-page container py-4">
    <?php require __DIR__ . '/../../shared/alerts.php'; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-1">Order Detail</p>
            <h1 class="mb-1">Order <?= (int) $viewModel->orderId ?></h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($viewModel->statusLabel) ?> - <?= htmlspecialchars($viewModel->createdAtLabel) ?></p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/orders" class="btn btn-outline-secondary">Back to Orders</a>
            <?php if ($viewModel->canMarkPaid): ?>
            <form method="post" action="<?= htmlspecialchars($viewModel->markPaidAction) ?>">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-outline-success">Mark Paid</button>
            </form>
            <?php endif; ?>
            <?php if ($viewModel->canCancel): ?>
            <form method="post" action="<?= htmlspecialchars($viewModel->cancelAction) ?>"
                  onsubmit="return confirm('Cancel this order and release all reserved seats?')">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-outline-danger">Cancel Order</button>
            </form>
            <?php endif; ?>
            <button type="button" class="btn btn-dark" onclick="window.print()">Print Order</button>
        </div>
    </div>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="text-muted small">Customer</div>
                    <div class="fw-semibold"><?= htmlspecialchars($viewModel->userName) ?></div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="text-muted small">Email</div>
                    <div class="fw-semibold"><?= htmlspecialchars($viewModel->userEmail) ?></div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="text-muted small">Items</div>
                    <div class="fw-semibold"><?= (int) $viewModel->itemCount ?></div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="text-muted small">Total</div>
                    <div class="fw-semibold"><?= htmlspecialchars($viewModel->totalAmountLabel) ?></div>
                </div>
            </div>
        </div>
    </section>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h4 mb-3">Order Lines</h2>

            <?php if ($viewModel->lines === []): ?>
            <p class="text-muted mb-0">No purchased items found.</p>
            <?php else: ?>
            <div class="vstack gap-3">
                <?php foreach ($viewModel->lines as $line): ?>
                <article class="border rounded p-3">
                    <div class="small text-muted mb-1"><?= htmlspecialchars($line->isFestivalPass ? 'Festival Pass' : 'Ticket') ?></div>
                    <div class="fw-semibold"><?= htmlspecialchars($line->eventTitle) ?></div>
                    <div><?= htmlspecialchars($line->lineTitle) ?></div>
                    <div class="text-muted mb-2"><?= htmlspecialchars($line->lineSubtitle) ?></div>
                    <div class="d-flex flex-column flex-md-row justify-content-md-between text-muted">
                        <span>Quantity: <?= (int) $line->quantity ?></span>
                        <span>Total: <?= htmlspecialchars($line->lineTotalLabel) ?></span>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-3">Payments</h2>

            <?php if ($viewModel->payments === []): ?>
            <p class="text-muted mb-0">No payment attempts found for this order yet.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($viewModel->payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment->method) ?></td>
                            <td><?= htmlspecialchars($payment->statusLabel) ?></td>
                            <td><?= htmlspecialchars($payment->amountLabel) ?></td>
                            <td><?= htmlspecialchars($payment->createdAtLabel) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
