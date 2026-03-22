<?php

/** @var \App\ViewModels\Order\TicketPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <div class="small text-muted">Ticket</div>
            <h1 class="mb-1"><?= htmlspecialchars($viewModel->ticketCode) ?></h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($viewModel->statusLabel) ?></p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->orderHref) ?>" class="btn btn-outline-dark">Back to Order</a>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print Ticket</button>
        </div>
    </div>

    <section class="card shadow-sm">
        <div class="card-body">
            <div class="small text-muted mb-2">Present this code at the entrance</div>
            <div class="border rounded p-3 mb-4 fs-4 fw-semibold text-center"><?= htmlspecialchars($viewModel->ticketCode) ?></div>

            <dl class="row mb-0">
                <dt class="col-sm-3">Event</dt>
                <dd class="col-sm-9"><a href="<?= htmlspecialchars($viewModel->eventHref) ?>" class="text-decoration-none"><?= htmlspecialchars($viewModel->eventTitle) ?></a></dd>
                <dt class="col-sm-3">Ticket</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->lineTitle) ?></dd>
                <dt class="col-sm-3">Details</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->lineSubtitle) ?></dd>
                <dt class="col-sm-3">Scanned</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($viewModel->scannedAtLabel) ?></dd>
            </dl>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>