<?php

/**
 * @var \App\ViewModels\Order\ProgramPageViewModel $viewModel
 * @var string $csrfToken
 */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="order-page order-page--program container py-4">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="order-page__heading d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">My Program</h1>
            <p class="text-muted mb-0">Placed and paid order items are shown here from the shared order tables.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/cart" class="btn btn-outline-dark">Open Cart</a>
            <a href="/" class="btn btn-outline-secondary">Browse Events</a>
        </div>
    </div>

    <?php if ($viewModel->orders === []): ?>
    <div class="card shadow-sm">
        <div class="card-body text-muted">No program items yet.</div>
    </div>
    <?php else: ?>
    <div class="vstack gap-4">
        <?php foreach ($viewModel->orders as $order): ?>
        <section class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-md-between gap-3 mb-4">
                    <div>
                        <div class="small text-muted">Order <?= (int) $order->orderId ?></div>
                        <h2 class="h4 mb-1"><?= htmlspecialchars($order->statusLabel) ?></h2>
                        <div class="text-muted"><?= htmlspecialchars($order->createdAtLabel) ?></div>
                    </div>

                    <div class="text-md-end">
                        <div class="small text-muted">Total</div>
                        <div class="fs-5 fw-semibold"><?= htmlspecialchars($order->totalAmountLabel) ?></div>
                        <a href="<?= htmlspecialchars($order->detailHref) ?>"
                            class="btn btn-outline-dark btn-sm mt-2">Open Order</a>
                    </div>
                </div>

                <div class="vstack gap-3">
                    <?php foreach ($order->lines as $line): ?>
                    <article class="border rounded p-3">
                        <div class="small text-muted mb-1">
                            <?= htmlspecialchars($line->isFestivalPass ? 'Festival Pass' : 'Ticket') ?></div>
                        <h3 class="h5 mb-1">
                            <a href="<?= htmlspecialchars($line->eventHref) ?>" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($line->eventTitle) ?>
                            </a>
                        </h3>
                        <div class="fw-semibold"><?= htmlspecialchars($line->lineTitle) ?></div>
                        <div class="text-muted mb-3"><?= htmlspecialchars($line->lineSubtitle) ?></div>

                        <div class="d-flex flex-column flex-md-row justify-content-md-between text-muted">
                            <span>Quantity: <?= (int) $line->quantity ?></span>
                            <span>Total: <?= htmlspecialchars($line->lineTotalLabel) ?></span>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

