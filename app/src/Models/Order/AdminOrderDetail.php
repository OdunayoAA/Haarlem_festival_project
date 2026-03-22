<?php

namespace App\Models\Order;

use App\Models\Payment;

final class AdminOrderDetail
{
    /**
     * @param OrderLine[] $lines
     * @param Payment[] $payments
     */
    public function __construct(
        public readonly AdminOrderSummary $summary,
        public readonly array $lines,
        public readonly array $payments,
    ) {}
}
