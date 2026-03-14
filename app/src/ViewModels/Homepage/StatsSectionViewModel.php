<?php

namespace App\ViewModels\Homepage;

final class StatsSectionViewModel
{
    public function __construct(
        public int $days,
        public int $eventCount,
        public string $venueCountLabel,
        public string $venueCountSubLabel,
        public string $imageLeftPath,
        public string $imageLeftAlt,
        public string $imageRightPath,
        public string $imageRightAlt,
        public string $daysLabel,
        public string $eventsLabel,
        public string $venuesLabel,
    ) {}
}