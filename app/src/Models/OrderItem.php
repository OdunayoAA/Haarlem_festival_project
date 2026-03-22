<?php

namespace App\Models;

final class OrderItem
{
    public function __construct(
        public ?int $id = null,
        public int $orderId = 0,
        public ?int $ticketPriceId = null,
        public ?int $festivalPassId = null,
        public int $quantity = 0,
        public float $unitPrice = 0.0,
    ) {}

    /**
     * Maps one order-item row into the shared typed order-item model.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            orderId: (int) ($row['order_id'] ?? 0),
            ticketPriceId: isset($row['ticket_price_id']) ? (int) $row['ticket_price_id'] : null,
            festivalPassId: isset($row['festival_pass_id']) ? (int) $row['festival_pass_id'] : null,
            quantity: (int) ($row['quantity'] ?? 0),
            unitPrice: (float) ($row['unit_price'] ?? 0),
        );
    }
}
