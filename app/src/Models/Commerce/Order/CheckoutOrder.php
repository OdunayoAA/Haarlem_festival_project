<?php

namespace App\Models\Commerce\Order;

final class CheckoutOrder
{
    /**
     * @param OrderLine[] $lines
     */
    public function __construct(
        public readonly int $orderId,
        public readonly string $customerName,
        public readonly string $customerEmail,
        public readonly string $customerPhone,
        public readonly string $customerAddress,
        public readonly array $lines,
        public readonly int $itemCount,
        public readonly float $totalAmount,
    ) {}
}