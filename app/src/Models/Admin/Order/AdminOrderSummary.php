<?php

namespace App\Models\Admin\Order;

final class AdminOrderSummary
{
    public function __construct(
        public readonly int $orderId,
        public readonly int $userId,
        public readonly string $userName,
        public readonly string $userEmail,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly float $totalAmount,
        public readonly int $itemCount,
    ) {}
}
