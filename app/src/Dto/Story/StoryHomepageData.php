<?php

namespace App\Dto\Story;

final class StoryHomepageData
{
    public function __construct(
        public string $heroTitle,
        public string $heroSubtitle,
        public ?string $heroImage,
        public string $aboutTitle,
        public string $aboutParagraphOne,
        public string $aboutParagraphTwo,
        public ?string $aboutImage,
        public string $cardsIntroTitle,
        public string $cardsIntroBody,
    ) {}
}
