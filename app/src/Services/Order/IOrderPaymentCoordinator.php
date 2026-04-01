<?php

namespace App\Services\Order;

use App\Models\Order;

interface IOrderPaymentCoordinator
{
    public function placeActiveCart(int $userId, string $paymentMethod): Order;

    public function startRetry(int $userId, int $orderId, string $paymentMethod): Order;

    public function markLatestAttemptFailed(int $userId, int $orderId): void;
}