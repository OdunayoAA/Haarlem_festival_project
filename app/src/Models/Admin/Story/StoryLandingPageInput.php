<?php

namespace App\Models\Admin\Story;

final class StoryLandingPageInput
{
    public function __construct(
        public readonly StoryLandingHeroInput $hero,
        public readonly StoryLandingAboutInput $about,
        public readonly StoryLandingInfoInput $info,
        public readonly StoryLandingCardsInput $cards,
    ) {}
}
