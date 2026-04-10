<?php

namespace App\Models\Commerce\Order;

final class UserOrderDetail
{
    /**
     * @param PurchasedItem[] $lines
     * @param OrderTicketReference[] $tickets
     */
    public function __construct(
        public readonly int $orderId,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly float $totalAmount,
        public readonly array $lines,
        public readonly ?string $paymentMethod = null,
        public readonly ?string $paymentStatus = null,
        public readonly ?string $paymentDueAt = null,
        public readonly bool $canRetryPayment = false,
        public readonly array $tickets = [],
    ) {}
}
