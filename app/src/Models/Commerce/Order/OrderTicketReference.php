<?php

namespace App\Models\Commerce\Order;

final class OrderTicketReference
{
    public function __construct(
        public readonly string $ticketCode,
        public readonly string $status,
    ) {}
}