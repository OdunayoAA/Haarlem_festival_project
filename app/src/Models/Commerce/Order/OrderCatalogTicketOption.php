<?php

namespace App\Models\Commerce\Order;

final class OrderCatalogTicketOption
{
    public function __construct(
        public readonly int $ticketPriceId,
        public readonly int $sessionId,
        public readonly string $label,
        public readonly string $ticketTypeLabel,
        public readonly float $price,
        public readonly bool $selected = false,
    ) {}
}
