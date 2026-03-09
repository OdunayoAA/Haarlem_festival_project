<?php

namespace App\Dto\Story;

final class StoryCardData
{
    // Build one editable Story card payload from CMS form data.
    public function __construct(
        public string $title,
        public string $meta,
        public string $price,
        public string $time,
        public string $location,
        public ?string $image,
        public string $href,
    ) {}
}
