<?php

class EventPriceSummary
{
    public function __construct(
        public readonly int $eventId,
        public readonly float $minPrice,
        public readonly float $maxPrice,
        public readonly ?string $ticketType = null,
    ) {}
}
