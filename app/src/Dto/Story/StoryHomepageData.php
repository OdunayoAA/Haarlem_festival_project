<?php

namespace App\Dto\Story;

final class StoryHomepageData
{
    // Build typed Story homepage payload from CMS form data.
    public function __construct(
        public string $heroEyebrow,
        public string $heroTitle,
        public string $heroSubline,
        public string $heroSubtitle,
        public ?string $heroImage,
        public string $aboutChipLabel,
        public string $aboutTitle,
        public string $aboutParagraphOne,
        public string $aboutParagraphTwo,
        public ?string $aboutImage,
        public string $aboutMainImageCaption,
        public string $aboutButtonLabel,
        public string $aboutButtonHref,
        public string $aboutSecondaryButtonLabel,
        public string $aboutSecondaryButtonHref,
        public ?string $aboutGalleryImage1,
        public ?string $aboutGalleryImage2,
        public ?string $aboutGalleryImage3,
        public ?string $aboutGalleryImage4,
        public string $aboutExpectTitle,
        public string $aboutExpectBody,
        public string $aboutBudgetTitle,
        public string $aboutBudgetBody,
        public string $cardsIntroTitle,
        public string $cardsIntroBody,
        public string $highlightsFiltersLabel,
        public string $highlightsFiltersCsv,
        public string $promoTitle,
        public string $promoButtonLabel,
        public string $promoButtonHref,
        public string $promoBody,
    ) {}
}
