<?php

namespace App\Models;

class TicketPrice {
    public function __construct(
        public readonly int     $id,
        public readonly string  $ticketType,
        public readonly float   $price,
        public readonly float   $discount,
    ) {}
}