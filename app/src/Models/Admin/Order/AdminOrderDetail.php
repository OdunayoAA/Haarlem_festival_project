<?php

namespace App\Models\Admin\Order;

use App\Models\Commerce\Order\PurchasedItem;
use App\Models\Database\Commerce\Payment;

final class AdminOrderDetail
{
    /**
     * @param PurchasedItem[] $lines
     * @param Payment[] $payments
     */
    public function __construct(
        public readonly AdminOrderSummary $summary,
        public readonly array $lines,
        public readonly array $payments,
    ) {}
}
