<?php

namespace App\Services\Order;

interface ISimpleStripePaymentService
{
    // Start a Stripe Checkout session. $orderId = null for new cart, int for retry.
    public function startPayment(int $userId, ?int $orderId, string $baseUrl): string;
}
