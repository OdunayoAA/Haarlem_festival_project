<?php

namespace App\Models\Order;

final class OrderCart
{
    /**
     * @param OrderLine[] $lines
     */
    public function __construct(
        public readonly ?int $orderId,
        public readonly string $status,
        public readonly array $lines,
        public readonly int $itemCount,
        public readonly float $totalAmount,
    ) {}
}
