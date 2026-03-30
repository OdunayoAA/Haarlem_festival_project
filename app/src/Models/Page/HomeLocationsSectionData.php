<?php

namespace App\Models\Page;

final class HomeLocationsSectionData
{
    /**
     * @param string[] $filters
     * @param HomeLocationCard[] $locations
     */
    public function __construct(
        public readonly array $filters,
        public readonly array $locations,
    ) {}
}
