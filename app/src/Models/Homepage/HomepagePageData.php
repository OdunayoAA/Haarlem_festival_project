<?php

namespace App\Models\Homepage;

use App\Models\Location;
use App\Models\Page;

final class HomepagePageData
{
    /**
     * @param HomepagePromoCardData[] $cards
     * @param Location[] $locations
     */
    public function __construct(
        public Page $page,
        public int $dayCount,
        public int $eventTypeCount,
        public int $venueCount,
        public array $cards,
        public array $locations,
    ) {}
}
