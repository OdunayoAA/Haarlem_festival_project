<?php

namespace App\Models\Admin\Story;

final class StoryGallerySectionInput
{
    public function __construct(
        public readonly int $sectionId,
        public readonly string $title,
        public readonly StoryGalleryImageInput $imageOne,
        public readonly StoryGalleryImageInput $imageTwo,
        public readonly StoryGalleryImageInput $imageThree,
    ) {}
}
