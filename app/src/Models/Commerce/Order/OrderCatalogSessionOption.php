<?php

namespace App\Models\Commerce\Order;

final class OrderCatalogSessionOption
{
    public function __construct(
        public readonly int $sessionId,
        public readonly string $label,
        public readonly string $dateLabel,
        public readonly string $timeLabel,
        public readonly string $locationLabel,
        public readonly int $availableSeats,
    ) {}
}
