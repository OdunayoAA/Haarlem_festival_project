<?php

namespace App\Models\Admin\Order;

use App\Models\Commerce\Order\OrderLine;
use App\Models\Database\Commerce\Payment;

final class AdminOrderDetail
{
    /**
     * @param \App\Models\Commerce\Order\OrderLine[] $lines
     * @param Payment[] $payments
     */
    public function __construct(
        public readonly AdminOrderSummary $summary,
        public readonly array $lines,
        public readonly array $payments,
    ) {}
}
