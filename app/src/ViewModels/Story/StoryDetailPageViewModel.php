<?php

namespace App\ViewModels\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;

final class StoryDetailPageViewModel
{
    /**
     * @param StoryDetailSessionViewModel[] $sessions
     * @param Image[] $images
     */
    // Build typed Story detail page view data.
    public function __construct(
        public ?Page $page,
        public Event $event,
        public string $introTitle,
        public string $introBody,
        public string $sessionsTitle,
        public string $sessionsBody,
        public string $pricingTitle,
        public string $pricingBody,
        public string $galleryTitle,
        public array $sessions,
        public array $images,
        public string $backLabel = 'Back',
        public string $backHref = '/stories',
        public string $title = 'Story Detail - Haarlem Festival',
        public string $css = '/css/story/detailPage.css',
    ) {}
}
