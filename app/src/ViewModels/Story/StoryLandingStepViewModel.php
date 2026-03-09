<?php

namespace App\ViewModels\Story;

final class StoryLandingStepViewModel
{
    // Build one Story landing step block for the view.
    public function __construct(
        public string $title,
        public string $content,
        public ?string $imageUrl,
    ) {}
}
