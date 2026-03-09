<?php

namespace App\ViewModels\Story;

use App\Models\Event;
use App\Models\Page;

final class StoryLandingPageViewModel
{
    /**
     * @param Event[] $events
     * @param StoryLandingStepViewModel[] $howItWorksSteps
     */
    public function __construct(
        public ?Page $page,
        public string $heroTitle,
        public string $heroSubtitle,
        public ?string $heroImage,
        public string $aboutTitle,
        public string $aboutBody,
        public ?string $aboutImage,
        public string $cardsIntroTitle,
        public string $cardsIntroBody,
        public array $events,
        public array $howItWorksSteps,
        public string $title = 'Story - Haarlem Festival',
        public string $css = '/css/story/homePage.css',
    ) {}
}
