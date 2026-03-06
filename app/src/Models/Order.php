<?php

namespace App\Models;

final class Order
{
    public function __construct(
        public ?int $id = null,
        public int $user_id = 0,
        public float $total_amount = 0.0,
        public string $status = 'pending',
        public ?string $created_at = null,
    ) {}
}
