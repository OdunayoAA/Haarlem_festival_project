<?php

namespace App\Models\Admin\Event;

final class AdminEventTicketPriceInput
{
    public function __construct(
        public readonly int $ticketTypeId,
        public readonly string $ticketTypeName,
        public readonly string $price,
        public readonly string $discount,
    ) {}
}
