<?php

namespace App\Models\Commerce\Order;

final class StripeCheckoutSessionData
{
    public function __construct(
        public readonly string $id,
        public readonly string $url,
        public readonly string $status,
        public readonly string $paymentStatus,
        public readonly int $orderId,
    ) {}
}