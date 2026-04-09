<?php

namespace App\Models\Database\Commerce;

class TicketPrice
{
    public function __construct(
        public readonly int    $id,
        public readonly int    $sessionId,
        public readonly int    $ticketTypeId,
        public readonly float  $price,
        public readonly float  $discount,
        public readonly ?string $ticketType = null,
    ) {}

    public function finalPrice(): float
    {
        return $this->price - $this->discount;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id:           (int)$row['id'],
            sessionId:    (int)$row['session_id'],
            ticketTypeId: (int)$row['ticket_type_id'],
            price:        (float)$row['price'],
            discount:     (float)($row['discount'] ?? 0),
            ticketType:   $row['ticket_type'] ?? null,
        );
    }
}