<?php

namespace App\Models\Order;

final class PaymentCompletionResult
{
    public function __construct(
        public readonly int $orderId,
        public readonly int $ticketCount,
        public readonly bool $emailSent,
    ) {}
}