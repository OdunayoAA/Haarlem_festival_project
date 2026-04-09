<?php

namespace App\Models\Public\Page;

final class YummyRestaurantCardsSectionData
{
    /**
     * @param YummyRestaurantCard[] $restaurants
     */
    public function __construct(
        public readonly array $restaurants,
        public readonly YummyRestaurantFilters $filters,
    ) {}
}
