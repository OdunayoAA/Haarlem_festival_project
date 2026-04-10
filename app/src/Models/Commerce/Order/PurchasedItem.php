<?php

namespace App\Models\Commerce\Order;

final class PurchasedItem
{
    public function __construct(
        public readonly int $orderItemId,
        public readonly PurchasedItemType $type,
        public readonly string $eventTitle,
        public readonly string $eventSlug,
        public readonly string $eventType,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly int $quantity,
        public readonly float $unitPrice,
        public readonly float $lineTotal,
        public readonly ?int $sessionId = null,
        public readonly ?int $ticketPriceId = null,
        public readonly ?int $festivalPassId = null,
        public readonly ?int $availableSeats = null,
        public readonly ?int $totalSeats = null,
        public readonly bool $isReservation = false,
        public readonly int $adults = 0,
        public readonly int $children = 0,
        public readonly ?string $dietary = null,
    ) {}
}
