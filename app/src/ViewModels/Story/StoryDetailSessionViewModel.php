<?php

namespace App\ViewModels\Story;

final class StoryDetailSessionViewModel
{
    // Build one Story detail session row for the view.
    public function __construct(
        public string $day,
        public string $time,
        public string $language,
        public string $location,
        public string $price,
        public string $remarks,
    ) {}
}
