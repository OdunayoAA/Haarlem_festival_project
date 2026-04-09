<?php

/** @var int $orderId */
/** @var int $ticketCount */
/** @var bool $emailSent */

$title = 'Payment Confirmed – Haarlem Festival';
$css   = ['/css/style.css', '/css/orders/payment_success.css'];

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1 d-flex align-items-center py-5" id="mainContent" tabindex="-1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">

                <!-- Success icon -->
                <div class="payment-success__icon mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round"
                         class="text-success">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12l3 3 5-5"/>
                    </svg>
                </div>

                <h1 class="payment-success__title h2 fw-bold mb-2">Payment confirmed!</h1>
                <p class="payment-success__subtitle text-muted mb-4">
                    Your order <?= (int) $orderId ?> has been paid successfully.
                </p>

                <!-- Ticket count -->
                <?php if ($ticketCount > 0): ?>
                    <div class="alert alert-success mb-4">
                        <?= (int) $ticketCount ?> ticket<?= (int) $ticketCount !== 1 ? 's' : '' ?>
                        generated and ready to view.
                    </div>
                <?php endif; ?>

                <!-- Email status -->
                <?php if ($emailSent): ?>
                    <p class="text-muted small mb-4">
                        A confirmation email with your tickets and invoice has been sent to
                        <strong><?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?></strong>.
                    </p>
                <?php else: ?>
                    <div class="alert alert-warning mb-4">
                        Your payment was successful but the confirmation email could not be sent.
                        Your tickets are still available below.
                    </div>
                <?php endif; ?>

                <!-- CTAs -->
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="/orders/<?= (int) $orderId ?>" class="btn btn-primary px-4">
                        View order &amp; tickets
                    </a>
                    <a href="/program" class="btn btn-outline-secondary px-4">
                        My program
                    </a>
                </div>

            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>


