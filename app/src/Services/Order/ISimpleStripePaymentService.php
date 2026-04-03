<?php

namespace App\Services\Order;

interface ISimpleStripePaymentService
{
    // Start a Stripe Checkout session for the active cart (new payment).
    public function startFromCart(int $userId, string $baseUrl): string;

    // Start a Stripe Checkout session for an existing pending order (retry).
    public function startRetry(int $userId, int $orderId, string $baseUrl): string;
}
