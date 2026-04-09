<?php

namespace App\Models\Commerce\Order;

final class UserOrder
{
    /**
     * @param OrderLine[] $lines
     */
    public function __construct(
        public readonly int $orderId,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly float $totalAmount,
        public readonly array $lines,
    ) {}
}
