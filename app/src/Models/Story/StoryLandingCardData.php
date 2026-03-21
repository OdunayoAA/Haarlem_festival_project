<?php

namespace App\Models\Story;

final class StoryLandingCardData
{
    /**
     * @param string[] $dayFilters
     * @param string[] $languageFilters
     */
    public function __construct(
        public readonly int $eventId,
        public readonly string $title,
        public readonly string $href,
        public readonly string $meta,
        public readonly string $time,
        public readonly string $location,
        public readonly string $price,
        public readonly string $image,
        public readonly string $imageAlt,
        public readonly string $actionLabel,
        public readonly array $dayFilters = [],
        public readonly array $languageFilters = [],
        public readonly string $ageFilter = '',
    ) {}
}