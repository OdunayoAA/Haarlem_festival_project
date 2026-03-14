<?php

namespace App\ViewModels\Story;

final class StoryLandingPageViewModel
{
    /**
     * @param StoryCardViewModel[] $cards
     * @param string[] $filters
     */
    public function __construct(
        public string $heroEyebrow,
        public string $heroTitle,
        public string $heroSubline,
        public string $heroSubtitle,
        public string $heroImage,
        public string $heroImageAlt,

        public string $aboutChipLabel,
        public string $aboutTitle,
        public string $aboutBody,
        public string $aboutParagraphOne,
        public string $aboutParagraphTwo,
        public string $aboutImage,
        public string $aboutImageAlt,
        public string $aboutMainImageCaption,
        public string $aboutButtonLabel,
        public string $aboutButtonHref,
        public string $aboutSecondaryButtonLabel,
        public string $aboutSecondaryButtonHref,

        public string $aboutGalleryImage1,
        public string $aboutGalleryImage1Alt,
        public string $aboutGalleryImage2,
        public string $aboutGalleryImage2Alt,
        public string $aboutGalleryImage3,
        public string $aboutGalleryImage3Alt,
        public string $aboutGalleryImage4,
        public string $aboutGalleryImage4Alt,

        public string $aboutExpectTitle,
        public string $aboutExpectBody,
        public string $aboutBudgetTitle,
        public string $aboutBudgetBody,

        public string $cardsIntroTitle,
        public string $cardsIntroBody,
        public string $filtersLabel,
        public array $filters,
        public string $promoTitle,
        public string $promoBody,
        public string $promoButtonLabel,
        public string $promoButtonHref,
        public array $cards,

        public string $title = 'Stories - Haarlem Festival',
        public string $css = '/css/story/homePage.css',
    ) {}
}