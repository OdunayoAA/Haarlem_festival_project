<?php

namespace App\ViewModels\Story;

final class StorySessionViewModel
{
    public function __construct(
        public string $day,
        public string $time,
        public string $language,
        public string $location,
        public string $price,
        public string $remarks,
        public string $reserveHref,
    ) {}
}
