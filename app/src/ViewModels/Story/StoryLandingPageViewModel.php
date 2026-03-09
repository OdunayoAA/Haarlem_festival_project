<?php

namespace App\ViewModels\Story;

use App\ViewModels\Admin\StoryAdminCardViewModel;
use App\Models\Event;
use App\Models\Page;

final class StoryLandingPageViewModel
{
    /**
     * @param Event[] $events
     * @param StoryAdminCardViewModel[] $storyCards
     */
    // Build typed Story landing page view data.
    public function __construct(
        public ?Page $page,
        public string $heroEyebrow,
        public string $heroTitle,
        public string $heroSubline,
        public string $heroSubtitle,
        public ?string $heroImage,
        public string $aboutChipLabel,
        public string $aboutTitle,
        public string $aboutBody,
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
        public array $events,
        public array $storyCards,
        public string $title = 'Story - Haarlem Festival',
        public string $css = '/css/story/homePage.css',
    ) {}
}
