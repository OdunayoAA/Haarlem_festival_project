<?php

namespace App\Models\Public\Page;

final class EventMetaSession
{
    public function __construct(
        public readonly int $id,
        public readonly int $eventId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $dayLabel,
        public readonly string $dateLabel,
        public readonly string $startTimeLabel,
        public readonly string $endTimeLabel,
        public readonly ?string $language,
        public readonly ?float $minPrice,
        public readonly string $priceLabel,
        public readonly string $locationLabel,
        public readonly ?EventMetaNamedItem $location,
        public readonly ?EventMetaNamedItem $hall,
    ) {}
}
