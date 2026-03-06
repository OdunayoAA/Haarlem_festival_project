<?php

namespace App\Models;

final class Payment
{
    public function __construct(
        public ?int $id = null,
        public int $order_id = 0,
        public ?string $payment_method = null,
        public float $amount = 0.0,
        public string $status = 'pending',
        public ?string $created_at = null,
    ) {}
}
