<?php

/** @var \App\ViewModels\Order\CheckoutPageViewModel $viewModel */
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
            <h1 class="mb-1">Checkout</h1>
            <p class="text-muted mb-0">Review your cart and place the order.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/cart" class="btn btn-outline-dark">Back to Cart</a>
            <a href="/program" class="btn btn-outline-secondary">My Program</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <section class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h4 mb-3">Order Items</h2>
                    <div class="text-muted mb-4"><?= (int) $viewModel->itemCount ?> item(s)</div>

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
        </div>

        <div class="col-12 col-lg-5">
            <section class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Customer Details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Name</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->customerName) ?></dd>
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->customerEmail) ?></dd>
                        <dt class="col-sm-4">Phone</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->customerPhone !== '' ? $viewModel->customerPhone : '-') ?></dd>
                        <dt class="col-sm-4">Address</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->customerAddress !== '' ? $viewModel->customerAddress : '-') ?></dd>
                    </dl>
                </div>
            </section>

            <section class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-3">Place Order</h2>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total</span>
                        <span class="fw-semibold"><?= htmlspecialchars($viewModel->totalAmountLabel) ?></span>
                    </div>

                    <p class="text-muted">Online payment uses Stripe Checkout. Pay later reserves your selections for 24 hours.</p>

                    <div class="d-grid gap-2">
                        <form method="post" action="/checkout/pay-now">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-dark w-100">Pay Now</button>
                        </form>

                        <form method="post" action="<?= htmlspecialchars($viewModel->payLaterAction) ?>">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-outline-dark w-100">Place Order and Pay Later</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>