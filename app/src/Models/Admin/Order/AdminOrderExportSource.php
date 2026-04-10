<?php

namespace App\Models\Admin\Order;

use App\Models\Database\Commerce\Order;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\User\User;
use App\Models\Commerce\Order\PurchasedItem;

final class AdminOrderExportSource
{
    /** @param PurchasedItem[] $lines */
    public function __construct(
        public readonly Order $order,
        public readonly ?User $user,
        public readonly ?Payment $payment,
        public readonly array $lines,
    ) {}
}
