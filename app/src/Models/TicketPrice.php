<?php

namespace App\Models;

class TicketPrice {
    public function __construct(
        public readonly string $ticketType,
        public readonly float  $price,
        public readonly float  $discount,
    ) {}

    public static function fromRow(array $row): self {
        return new self(
            ticketType: $row['ticket_type'],
            price:      (float) $row['price'],
            discount:   (float) $row['discount'],
        );
    }
}