<?php

namespace App\ViewModels\Story;

final class StoryHighlightCardViewModel
{
    public function __construct(
        public string $image,
        public string $title,
        public string $body,
    ) {}
}