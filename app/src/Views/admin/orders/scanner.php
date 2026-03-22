<?php

/** @var \App\ViewModels\Admin\Orders\TicketScannerPageViewModel $viewModel */
/** @var string $csrfToken */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="container py-4">
    <?php require __DIR__ . '/../../shared/alerts.php'; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-1">Employee Scanner</p>
            <h1 class="mb-1">Scan Tickets</h1>
            <p class="text-muted mb-0">Scan a code from a ticket page or paste it manually.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/orders" class="btn btn-outline-secondary">Back to Orders</a>
        </div>
    </div>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="post" action="/admin/tickets/scanner" class="row g-3 align-items-end">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                <div class="col-12 col-lg-9">
                    <label for="ticket_code" class="form-label">Ticket code</label>
                    <input id="ticket_code" name="ticket_code" type="text" class="form-control" required autofocus>
                </div>
                <div class="col-12 col-lg-3">
                    <button type="submit" class="btn btn-dark w-100">Scan Ticket</button>
                </div>
            </form>
        </div>
    </section>

    <?php if ($viewModel->result !== null): ?>
    <section class="card shadow-sm">
        <div class="card-body">
            <div class="alert <?= $viewModel->result->success ? 'alert-success' : 'alert-danger' ?> mb-4">
                <?= htmlspecialchars($viewModel->result->message) ?>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-3">Ticket</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->ticketCode) ?></dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->statusLabel) ?></dd>
                <dt class="col-sm-3">Owner</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->ticketOwner) ?></dd>
                <dt class="col-sm-3">Event</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->eventTitle) ?></dd>
                <dt class="col-sm-3">Ticket type</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->lineTitle) ?></dd>
                <dt class="col-sm-3">Details</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->lineSubtitle) ?></dd>
                <dt class="col-sm-3">Scanned at</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->result->scannedAtLabel) ?></dd>
            </dl>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>