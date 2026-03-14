<?php

namespace App\ViewModels\Homepage;

final class FoodSectionViewModel
{
    public function __construct(
        public string $backgroundWord,
        public string $title,
        public string $subtitle,
        public string $bodyHtml,
        public string $buttonLabel,
        public string $buttonHref,
        public string $imageLeftPath,
        public string $imageLeftAlt,
        public string $imageRightPath,
        public string $imageRightAlt,
        public string $floatingImageOnePath,
        public string $floatingImageOneAlt,
        public string $floatingImageTwoPath,
        public string $floatingImageTwoAlt,
    ) {}
}