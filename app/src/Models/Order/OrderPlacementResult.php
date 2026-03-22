<?php

namespace App\Models\Order;

final class OrderPlacementResult
{
    public function __construct(
        public readonly int $orderId,
        public readonly bool $emailSent,
    ) {}
}