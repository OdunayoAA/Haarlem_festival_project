<?php

/** @var \App\ViewModels\Order\TicketPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="order-page order-page--ticket container py-4">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="order-page__heading d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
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
            <div class="row g-4 align-items-center">
                <div class="col-12 col-lg-5 text-center">
                    <div class="small text-muted mb-2">Present this QR code at the entrance</div>
                    <div class="order-ticket__qr border rounded bg-white p-3 d-inline-flex justify-content-center align-items-center">
                        <?= $viewModel->qrSvg ?>
                    </div>
                    <div class="small text-muted mt-3">Ticket code: <?= htmlspecialchars($viewModel->ticketCode) ?></div>
                </div>

                <div class="col-12 col-lg-7">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Event</dt>
                        <dd class="col-sm-8"><a href="<?= htmlspecialchars($viewModel->eventHref) ?>" class="text-decoration-none"><?= htmlspecialchars($viewModel->eventTitle) ?></a></dd>
                        <dt class="col-sm-4">Ticket</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->lineTitle) ?></dd>
                        <dt class="col-sm-4">Details</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->lineSubtitle) ?></dd>
                        <dt class="col-sm-4">Scanned</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($viewModel->scannedAtLabel) ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
