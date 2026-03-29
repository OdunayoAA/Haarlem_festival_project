<?php

namespace App\Models\Page;

final class YummyRestaurantFilters
{
    /**
     * @param string[] $cuisines
     * @param float[] $prices
     */
    public function __construct(
        public readonly array $cuisines,
        public readonly array $prices,
    ) {}
}
