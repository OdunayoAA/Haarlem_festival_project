<?php

namespace App\ViewModels\Homepage;

final class HeroSectionViewModel
{
    public function __construct(
        public string $kicker,
        public string $title,
        public string $subtitle,
        public string $imagePath,
        public string $imageAlt,
    ) {}
}