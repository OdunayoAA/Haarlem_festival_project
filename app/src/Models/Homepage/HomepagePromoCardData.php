<?php

namespace App\Models\Homepage;

final class HomepagePromoCardData
{
    public function __construct(
        public string $sectionType,
        public string $title,
        public string $body,
        public string $imagePath,
        public string $imageAlt,
        public string $buttonLabel,
        public string $buttonHref,
    ) {}
}
