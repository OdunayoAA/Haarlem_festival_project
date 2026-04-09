<?php

namespace App\Models\Admin\Order;

use App\Models\Database\Commerce\Order;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\User\User;
use App\Models\Commerce\Order\OrderLine;

final class AdminOrderExportSource
{
    /**
     * @param \App\Models\Commerce\Order\OrderLine[] $lines
     */
    public function __construct(
        public readonly Order $order,
        public readonly ?User $user,
        public readonly ?Payment $payment,
        public readonly array $lines,
    ) {}
}
