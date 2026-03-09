<?php
namespace App\Models\Jazz;

final class JazzLandingContent
{
    public function __construct(
        public string $heroTitle,
        public ?string $heroSubtitle,
        public ?string $heroButtonText,
        public ?string $heroButtonLink,
        public ?string $heroImage,

        public ?string $aboutTitle,
        public ?string $aboutText,
        public ?string $aboutImage,

        public ?string $eventsSectionTitle,
        public ?string $eventsSectionSubtitle
    ) {}
}