<?php

namespace App\Models\Commerce\Order;

final class TicketScanResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly string $ticketCode,
        public readonly string $status,
        public readonly string $eventTitle,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly string $ticketOwner,
        public readonly ?string $scannedAt = null,
    ) {}
}