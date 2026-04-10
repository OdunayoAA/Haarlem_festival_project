<?php

namespace App\ViewModels\Story;

final class StoryCardViewModel
{
    /**
     * @param string[] $dayFilters
     * @param string[] $languageFilters
     */
    public function __construct(
        public int $eventId,
        public string $title,
        public string $href,
        public string $meta,
        public string $time,
        public string $location,
        public string $price,
        public string $image,
        public string $imageAlt,
        public string $actionLabel,
        public array $dayFilters = [],
        public array $languageFilters = [],
        public string $ageFilter = '',
    ) {}
}
