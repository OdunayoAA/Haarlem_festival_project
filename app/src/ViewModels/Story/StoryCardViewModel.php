<?php

namespace App\ViewModels\Story;

final class StoryCardViewModel
{
    public function __construct(
        public int $eventId,
        public string $title,
        public string $href,
        public string $meta,
        public string $time,
        public string $location,
        public string $price,
        public string $image,
        public string $imageAlt,
        public string $actionLabel,
    ) {}
}