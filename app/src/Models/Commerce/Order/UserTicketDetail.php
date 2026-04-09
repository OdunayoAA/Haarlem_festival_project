<?php

namespace App\Models\Commerce\Order;

final class UserTicketDetail
{
    public function __construct(
        public readonly string $ticketCode,
        public readonly string $status,
        public readonly string $eventTitle,
        public readonly string $eventHref,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly int $orderId,
        public readonly ?string $scannedAt = null,
    ) {}
}