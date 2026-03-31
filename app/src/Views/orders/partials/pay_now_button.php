<?php
/**
 * Include inside the checkout view where the payment CTA goes.
 * Expects $csrfToken in scope.
 */
?>
<div class="checkout-actions d-flex flex-column gap-3">
    <form method="POST" action="/payments/stripe/start">
        <!-- protects against CSRF attacks by including a unique token in the form that must be validated on the server side upon submission -->
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-primary btn-lg w-100">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="me-2">
                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                <line x1="1" y1="10" x2="23" y2="10"/>
            </svg>
            Pay now
        </button>
        <p class="text-muted small text-center mt-1 mb-0">
            Secure payment via Stripe. Tickets are sent after successful payment.
        </p>
    </form>
</div>
