<?php

/**
 * @var \App\ViewModels\Admin\Orders\TicketScannerPageViewModel $viewModel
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
            <p class="text-muted mb-1">Staff Scanner</p>
            <h1 class="mb-1">Scan Tickets</h1>
            <p class="text-muted mb-0">Admins and employees can scan a ticket with the device camera or enter the code manually when needed.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/orders" class="btn btn-outline-secondary">Back to Orders</a>
        </div>
    </div>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-12 col-xl-7">
                    <h2 class="h5 mb-3">Camera Scanner</h2>
                    <div class="rounded overflow-hidden bg-dark mb-3 mx-auto" style="width:260px; height:260px;">
                        <video data-scanner-video class="w-100 h-100 object-fit-cover" autoplay playsinline muted></video>
                    </div>
                    <p class="text-muted mb-3" data-scanner-status>
                        Start the camera scanner to read the QR code directly from the ticket.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-dark" data-start-scanner>Start Camera Scanner</button>
                        <button type="button" class="btn btn-outline-secondary" data-stop-scanner disabled>Stop Camera Scanner</button>
                    </div>
                </div>

                <div class="col-12 col-xl-5">
                    <h2 class="h5 mb-3">Manual Fallback</h2>
                    <form method="post" action="/admin/tickets/scanner" class="row g-3 align-items-end" data-ticket-scan-form>
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <div class="col-12">
                            <label for="ticket_code" class="form-label">Ticket code</label>
                            <input id="ticket_code" name="ticket_code" type="text" class="form-control" required autofocus data-ticket-code-input>
                            <div class="form-text">Use this when the camera is unavailable or when a group ticket needs manual confirmation.</div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dark w-100">Check Ticket</button>
                        </div>
                    </form>
                </div>
            </div>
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

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script src="/js/admin-ticket-scanner.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
