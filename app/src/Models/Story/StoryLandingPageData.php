<?php

namespace App\Models\Story;

use App\Models\Page;

final class StoryLandingPageData
{
    /**
     * @param StoryLandingCardData[] $cards
     */
    public function __construct(
        public readonly Page $page,
        public readonly array $cards,
    ) {}
}
