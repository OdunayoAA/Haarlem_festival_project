<?php
/**
 * Show a retry button on the order detail page when the 24-hour window is still open.
 * Expects $viewModel and $csrfToken in scope.
 */
?>
<?php if ($viewModel->canRetryPayment ?? false): ?>
    <div class="retry-payment mt-4 p-4 border rounded-3">
        <h5 class="retry-payment__title mb-1">Complete your payment</h5>
        <?php if (!empty($viewModel->paymentDueAtLabel) && $viewModel->paymentDueAtLabel !== '-'): ?>
            <p class="retry-payment__deadline text-muted small mb-3">
                Payment window closes:
                <strong><?= htmlspecialchars($viewModel->paymentDueAtLabel) ?></strong>
            </p>
        <?php endif; ?>

        <form method="POST"
              action="/payments/stripe/retry/<?= (int) $viewModel->orderId ?>">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="btn btn-primary">
                Pay now via Stripe
            </button>
        </form>
    </div>
<?php endif; ?>
