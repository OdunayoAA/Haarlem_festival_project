<?php

namespace App\Models\Public\Page;

final class HomeStatsSectionData
{
    public function __construct(
        public readonly int $dayCount,
        public readonly int $eventTypeCount,
        public readonly int $venueCount,
    ) {}
}
