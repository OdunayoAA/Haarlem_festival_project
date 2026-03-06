<?php

namespace App\Models;

final class TicketPrice
{
    public function __construct(
        public ?int $id = null,
        public int $session_id = 0,
        public int $ticket_type_id = 0,
        public float $price = 0.0,
        public float $discount = 0.0,
    ) {}
}
