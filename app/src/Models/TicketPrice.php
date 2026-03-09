<?php

namespace App\Models;

final class TicketPrice
{
    public string $ticketType;

    public function __construct(
        public ?int $id = null,
        public int $session_id = 0,
        public int $ticket_type_id = 0,
        public float $price = 0.0,
        public float $discount = 0.0,
        ?string $ticketType = null,
    ) {
        $this->ticketType = (string)($ticketType ?? '');
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            session_id: (int)($row['session_id'] ?? 0),
            ticket_type_id: (int)($row['ticket_type_id'] ?? 0),
            price: (float)($row['price'] ?? 0),
            discount: (float)($row['discount'] ?? 0),
            ticketType: isset($row['ticket_type']) ? (string)$row['ticket_type'] : null,
        );
    }
}
