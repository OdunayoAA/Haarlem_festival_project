<?php

namespace App\Models;

final class OrderItem
{
    public function __construct(
        public ?int $id = null,
        public int $order_id = 0,
        public int $ticket_price_id = 0,
        public int $quantity = 0,
        public float $unit_price = 0.0,
    ) {}
}
