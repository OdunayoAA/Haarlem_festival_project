<?php

namespace App\Services\Order;

interface ISimpleStripePaymentService
{
    public function startFromCart(int $userId, string $baseUrl): string;

    public function startRetry(int $userId, int $orderId, string $baseUrl): string;
}