<?php

/** @var \App\ViewModels\Order\OrderDetailPageViewModel $viewModel */
/** @var string $csrfToken */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <div class="small text-muted">Order #<?= (int) $viewModel->orderId ?></div>
            <h1 class="mb-1"><?= htmlspecialchars($viewModel->statusLabel) ?></h1>
            <p class="text-muted mb-0">Placed on <?= htmlspecialchars($viewModel->createdAtLabel) ?></p>
        </div>

        <div class="d-flex gap-2">
            <a href="/program" class="btn btn-outline-dark">Back to My Program</a>
            <a href="/cart" class="btn btn-outline-secondary">Open Cart</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <section class="card shadow-sm h-100 mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Order Items</h2>

                    <div class="vstack gap-3">
                        <?php foreach ($viewModel->lines as $line): ?>
                        <article class="border rounded p-3">
                            <div class="small text-muted mb-1"><?= htmlspecialchars($line->isFestivalPass ? 'Festival Pass' : 'Ticket') ?></div>
                            <h3 class="h5 mb-1">
                                <a href="<?= htmlspecialchars($line->eventHref) ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($line->eventTitle) ?>
                                </a>
                            </h3>
                            <div class="fw-semibold"><?= htmlspecialchars($line->lineTitle) ?></div>
                            <div class="text-muted mb-3"><?= htmlspecialchars($line->lineSubtitle) ?></div>

                            <div class="d-flex flex-column flex-md-row justify-content-md-between text-muted">
                                <span>Quantity: <?= (int) $line->quantity ?></span>
                                <span><?= htmlspecialchars($line->lineTotalLabel) ?></span>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-3">Tickets</h2>

                    <?php if ($viewModel->tickets === []): ?>
                    <p class="text-muted mb-0">No tickets have been generated for this order yet.</p>
                    <?php else: ?>
                    <div class="vstack gap-2">
                        <?php foreach ($viewModel->tickets as $ticket): ?>
                        <a href="<?= htmlspecialchars($ticket->ticketHref) ?>" class="border rounded p-3 text-decoration-none text-dark d-flex flex-column flex-md-row justify-content-md-between gap-2">
                            <span class="fw-semibold"><?= htmlspecialchars($ticket->ticketCode) ?></span>
                            <span class="text-muted"><?= htmlspecialchars($ticket->statusLabel) ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Order Summary</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Status</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($viewModel->statusLabel) ?></dd>
                        <dt class="col-sm-5">Payment</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($viewModel->paymentStatusLabel) ?></dd>
                        <dt class="col-sm-5">Method</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($viewModel->paymentMethodLabel) ?></dd>
                        <dt class="col-sm-5">Due</dt>
                        <dd class="col-sm-7"><?= htmlspecialchars($viewModel->paymentDueAtLabel) ?></dd>
                        <dt class="col-sm-5">Total</dt>
                        <dd class="col-sm-7 fw-semibold"><?= htmlspecialchars($viewModel->totalAmountLabel) ?></dd>
                    </dl>
                </div>
            </section>

            <?php if ($viewModel->canRetryPayment): ?>
            <section class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-2">Payment Window Open</h2>
                    <p class="text-muted">This order is still inside the 24-hour payment window.</p>
                    <form method="post" action="/orders/<?= (int) $viewModel->orderId ?>/pay-now">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" class="btn btn-dark w-100">Pay Now with Stripe</button>
                    </form>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>