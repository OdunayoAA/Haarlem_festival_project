<?php

namespace App\Models\Admin\Story;

final class StoryHighlightsSectionInput
{
    public function __construct(
        public readonly int $sectionId,
        public readonly string $highlightsTitle,
        public readonly StoryHighlightCardInput $cardOne,
        public readonly StoryHighlightCardInput $cardTwo,
        public readonly StoryHighlightCardInput $cardThree,
    ) {}
}
