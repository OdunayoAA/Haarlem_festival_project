<?php

namespace App\Models\Commerce\Order;

final class PaymentRedirect
{
    public function __construct(
        public readonly int $orderId,
        public readonly string $checkoutUrl,
        public readonly bool $started = true,
    ) {}
}