<?php

namespace App\ViewModels\Story;

use App\Models\Event;

final class StoryDetailPageViewModel
{
    /**
     * @param StoryHighlightCardViewModel[] $highlightCards
     * @param StorySessionViewModel[] $sessions
     * @param StoryGalleryImageViewModel[] $galleryImages
     */
    public function __construct(
        public Event $event,
        public string $heroImageAlt,

        public string $backLabel,
        public string $backHref,

        public string $heroParagraphOne,
        public string $heroParagraphTwo,
        public string $heroParagraphThree,
        public string $heroImageCaption,
        public string $reserveLabel,
        public string $reserveHref,

        public string $leftInfoTitle,
        public string $leftInfoBody,
        public string $leftInfoNote,

        public string $rightInfoTitle,
        public string $rightInfoBody,

        public string $highlightsTitle,
        public array $highlightCards,

        public string $mediaLeftTitle,
        public string $mediaLeftImage,
        public string $mediaLeftImageAlt,
        public string $previewTitle,
        public string $previewMeta,
        public string $previewTipPrimary,
        public string $previewTipSecondary,
        public string $previewPlayLabel,

        public string $mediaRightTitle,
        public string $mediaRightImage,
        public string $mediaRightImageAlt,
        public string $scheduleIntro,
        public string $scheduleNote,

        public string $scheduleDayLabel,
        public string $scheduleTimeLabel,
        public string $scheduleShowLabel,
        public string $scheduleLanguageLabel,
        public string $scheduleLocationLabel,
        public string $schedulePriceLabel,
        public string $scheduleActionLabel,

        public array $sessions,

        public string $galleryTitle,
        public array $galleryImages,

        public string $title = 'Story Detail - Haarlem Festival',
        public string $css = '/css/story/detailPage.css',
    ) {}
}
