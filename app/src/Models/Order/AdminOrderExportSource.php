<?php

namespace App\Models\Order;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User\User;

final class AdminOrderExportSource
{
    /**
     * @param OrderLine[] $lines
     */
    public function __construct(
        public readonly Order $order,
        public readonly ?User $user,
        public readonly ?Payment $payment,
        public readonly array $lines,
    ) {}
}
