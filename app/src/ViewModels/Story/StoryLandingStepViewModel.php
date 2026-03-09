<?php

namespace App\ViewModels\Story;

final class StoryLandingStepViewModel
{
    public function __construct(
        public string $title,
        public string $content,
        public ?string $imageUrl,
    ) {}
}
