<?php

namespace App\ViewModels\Homepage;

final class PromoSectionViewModel
{
    public function __construct(
        public string $kicker,
        public string $title,
        public string $body,
        public string $buttonLabel,
        public string $buttonHref,
        public string $imagePath,
        public string $imageAlt,
    ) {}
}