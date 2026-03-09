<?php

namespace App\Dto\Story;

final class StoryDetailData
{
    // Build typed Story detail payload from CMS form data.
    public function __construct(
        public string $eventTitle,
        public string $eventDescription,
        public ?string $heroImage,
        public string $aboutParagraphTwo,
        public string $aboutParagraphThree,
        public string $sessionsTitle,
        public string $sessionsBody,
        public string $pricingTitle,
        public string $pricingBody,
        public string $pricingNote,
        public string $galleryTitle,
    ) {}
}
