<?php

namespace App\ViewModels\Story;

final class StoryGalleryImageViewModel
{
    public function __construct(
        public string $image,
        public string $caption,
        public string $altText,
    ) {}
}