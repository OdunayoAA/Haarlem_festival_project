<?php

/**
 * @var \App\ViewModels\Order\CartPageViewModel $viewModel
 * @var string $csrfToken
 */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="order-page order-page--cart container py-4">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="order-page__heading d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Cart</h1>
            <p class="text-muted mb-0">Your selections stay in your cart until you place the order and start payment.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/program" class="btn btn-outline-dark">My Program</a>
            <a href="/" class="btn btn-outline-secondary">Continue Browsing</a>
        </div>
    </div>

    <?php if ($viewModel->catalog !== null): ?>
    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h4 mb-3">Add <?= htmlspecialchars($viewModel->catalog->eventTitle) ?></h2>
            <p class="text-muted mb-4">Choose a DB-backed ticket or pass for this event.</p>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <h3 class="h5">Session Tickets</h3>
                    <?php if ($viewModel->catalog->ticketOptions === []): ?>
                    <p class="text-muted mb-0">No ticket options are available for this event yet.</p>
                    <?php else: ?>
                    <form method="post" action="/cart/tickets/add" class="vstack gap-3">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="event_id" value="<?= (int) $viewModel->catalog->eventId ?>">

                        <div>
                            <label class="form-label" for="ticket_price_id">Ticket option</label>
                            <select id="ticket_price_id" name="ticket_price_id" class="form-select" required>
                                <option value="">Choose ticket</option>
                                <?php foreach ($viewModel->catalog->ticketOptions as $option): ?>
                                <option value="<?= htmlspecialchars($option->value) ?>">
                                    <?= htmlspecialchars($option->label . ' · ' . $option->priceLabel) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label" for="ticket_quantity">Quantity</label>
                            <input id="ticket_quantity" type="number" min="1" name="quantity" value="1" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-dark">Add Ticket</button>
                    </form>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-6">
                    <h3 class="h5">Festival Passes</h3>
                    <?php if ($viewModel->catalog->passOptions === []): ?>
                    <p class="text-muted mb-0">No pass options are available for this event type yet.</p>
                    <?php else: ?>
                    <form method="post" action="/cart/passes/add" class="vstack gap-3">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="event_id" value="<?= (int) $viewModel->catalog->eventId ?>">

                        <div>
                            <label class="form-label" for="festival_pass_id">Festival pass</label>
                            <select id="festival_pass_id" name="festival_pass_id" class="form-select" required>
                                <option value="">Choose pass</option>
                                <?php foreach ($viewModel->catalog->passOptions as $option): ?>
                                <option value="<?= htmlspecialchars($option->value) ?>">
                                    <?= htmlspecialchars($option->title . ' · ' . $option->priceLabel) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label" for="pass_quantity">Quantity</label>
                            <input id="pass_quantity" type="number" min="1" name="quantity" value="1" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-outline-dark">Add Pass</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="h4 mb-1">Current Order</h2>
                    <p class="text-muted mb-0"><?= (int) $viewModel->itemCount ?> item(s)</p>
                </div>
                <div class="text-md-end">
                    <div class="text-muted small">Total</div>
                    <div class="fs-5 fw-semibold"><?= htmlspecialchars($viewModel->totalAmountLabel) ?></div>
                    <?php if ($viewModel->lines !== []): ?>
                    <a href="/checkout" class="btn btn-dark btn-sm mt-2">Continue to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($viewModel->lines === []): ?>
            <p class="text-muted mb-0">Your cart is empty.</p>
            <?php else: ?>
            <div class="vstack gap-3">
                <?php foreach ($viewModel->lines as $line): ?>
                <article class="border rounded p-3">
                    <div class="d-flex flex-column flex-lg-row justify-content-lg-between gap-3">
                        <div>
                            <div class="small text-muted mb-1"><?= htmlspecialchars($line->isFestivalPass ? 'Festival Pass' : 'Ticket') ?></div>
                            <h3 class="h5 mb-1">
                                <a href="<?= htmlspecialchars($line->eventHref) ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($line->eventTitle) ?>
                                </a>
                            </h3>
                            <div class="fw-semibold"><?= htmlspecialchars($line->lineTitle) ?></div>
                            <div class="text-muted"><?= htmlspecialchars($line->lineSubtitle) ?></div>
                            <?php if ($line->availabilityLabel !== null): ?>
                            <div class="text-muted small">Seats available: <?= htmlspecialchars($line->availabilityLabel) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-2 align-items-md-end">
                            <?php if ($line->isReservation): ?>
                            <button type="button" class="btn btn-outline-dark btn-sm"
                                data-bs-toggle="collapse"
                                data-bs-target="#reservation-edit-<?= (int) $line->orderItemId ?>">
                                Edit Reservation
                            </button>
                            <?php else: ?>
                            <form method="post" action="<?= htmlspecialchars($line->updateAction) ?>" class="d-flex gap-2 align-items-center">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="number" min="0" name="quantity" value="<?= (int) $line->quantity ?>" class="form-control" style="max-width: 100px;">
                                <button type="submit" class="btn btn-outline-dark btn-sm">Update</button>
                            </form>
                            <?php endif; ?>

                            <form method="post" action="<?= htmlspecialchars($line->removeAction) ?>">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                            </form>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-md-between mt-3 text-muted">
                        <span>Unit price: <?= htmlspecialchars($line->unitPriceLabel) ?></span>
                        <span>Total: <?= htmlspecialchars($line->lineTotalLabel) ?></span>
                    </div>

                    <?php if ($line->isReservation): ?>
                    <div class="collapse mt-3" id="reservation-edit-<?= (int) $line->orderItemId ?>">
                        <form method="post" action="/reservation/<?= (int) $line->orderItemId ?>/update" class="border-top pt-3">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Adults</label>
                                    <div class="guest-stepper">
                                        <button type="button" class="stepper-btn"
                                            data-target="cart-adults-<?= (int) $line->orderItemId ?>"
                                            data-input="cart-adults-input-<?= (int) $line->orderItemId ?>"
                                            data-delta="-1" data-min="1">−</button>
                                        <span class="stepper-value" id="cart-adults-<?= (int) $line->orderItemId ?>"><?= (int) $line->adults ?></span>
                                        <button type="button" class="stepper-btn"
                                            data-target="cart-adults-<?= (int) $line->orderItemId ?>"
                                            data-input="cart-adults-input-<?= (int) $line->orderItemId ?>"
                                            data-delta="1" data-min="1">+</button>
                                    </div>
                                    <input type="hidden" name="adults" id="cart-adults-input-<?= (int) $line->orderItemId ?>" value="<?= (int) $line->adults ?>">
                                </div>

                                <div class="col-sm-6">
                                    <label class="form-label">Children</label>
                                    <div class="guest-stepper">
                                        <button type="button" class="stepper-btn"
                                            data-target="cart-children-<?= (int) $line->orderItemId ?>"
                                            data-input="cart-children-input-<?= (int) $line->orderItemId ?>"
                                            data-delta="-1" data-min="0">−</button>
                                        <span class="stepper-value" id="cart-children-<?= (int) $line->orderItemId ?>"><?= (int) $line->children ?></span>
                                        <button type="button" class="stepper-btn"
                                            data-target="cart-children-<?= (int) $line->orderItemId ?>"
                                            data-input="cart-children-input-<?= (int) $line->orderItemId ?>"
                                            data-delta="1" data-min="0">+</button>
                                    </div>
                                    <input type="hidden" name="children" id="cart-children-input-<?= (int) $line->orderItemId ?>" value="<?= (int) $line->children ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dietary Restrictions</label>
                                <input type="text" name="dietary" class="form-control"
                                    value="<?= htmlspecialchars((string) ($line->dietary ?? '')) ?>"
                                    placeholder="e.g. vegan, nut allergy">
                            </div>

                            <button type="submit" class="btn btn-dark btn-sm">Save Changes</button>
                        </form>
                    </div>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
document.querySelectorAll('.stepper-btn[data-input]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const display = document.getElementById(btn.dataset.target);
        const input   = document.getElementById(btn.dataset.input);
        const min     = parseInt(btn.dataset.min ?? '0', 10);
        if (!display || !input) return;
        const newVal = Math.max(min, (parseInt(display.textContent, 10) || 0) + parseInt(btn.dataset.delta, 10));
        display.textContent = newVal;
        input.value = newVal;
    });
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>

