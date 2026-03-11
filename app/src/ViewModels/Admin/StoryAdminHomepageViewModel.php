<?php

namespace App\ViewModels\Admin;

final class StoryAdminHomepageViewModel
{
    /** @param StoryAdminCardViewModel[] $storyCards */
    // Build typed Story admin homepage editor view data.
    public function __construct(
        public string $title,
        public string $css,
        public string $csrf,
        public int $firstEventId,
        public string $heroEyebrow,
        public string $heroTitle,
        public string $heroSubline,
        public string $heroBackgroundImage,
        public string $heroSubtitle,
        public string $aboutChipLabel,
        public string $aboutTitle,
        public string $aboutMainImage,
        public string $aboutParagraphOne,
        public string $aboutParagraphTwo,
        public string $aboutMainImageCaption,
        public string $aboutButtonLabel,
        public string $aboutButtonHref,
        public string $aboutSecondaryButtonLabel,
        public string $aboutSecondaryButtonHref,
        public string $aboutGalleryImage1,
        public string $aboutGalleryImage2,
        public string $aboutGalleryImage3,
        public string $aboutGalleryImage4,
        public string $aboutExpectTitle,
        public string $aboutExpectBody,
        public string $aboutBudgetTitle,
        public string $aboutBudgetBody,
        public string $highlightsTitle,
        public string $highlightsIntroBody,
        public string $highlightsFiltersLabel,
        public string $highlightsFiltersCsv,
        public string $promoTitle,
        public string $promoButtonLabel,
        public string $promoButtonHref,
        public string $promoBody,
        public array $storyCards,
    ) {}
}
