<?php

namespace App\Models\Admin\Story;

final class StoryLandingInfoInput
{
    public function __construct(
        public readonly string $expectTitle,
        public readonly string $expectBody,
        public readonly string $budgetTitle,
        public readonly string $budgetBody,
        public readonly string $buttonLabel,
        public readonly string $buttonHref,
        public readonly StoryGalleryImageInput $galleryImageOne,
        public readonly StoryGalleryImageInput $galleryImageTwo,
        public readonly StoryGalleryImageInput $galleryImageThree,
        public readonly StoryGalleryImageInput $galleryImageFour,
    ) {}
}
