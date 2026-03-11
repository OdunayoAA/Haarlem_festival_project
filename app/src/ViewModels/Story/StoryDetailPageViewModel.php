<?php

namespace App\ViewModels\Story;

use App\Models\Event;
use App\Models\Page;

final class StoryDetailPageViewModel
{
    /**
     * @param array<int, array{image: string, title: string, body: string}> $highlightCards
     * @param array<int, array{image: string, caption: string}> $galleryImages
     */
    // Build typed Story detail page view data.
    public function __construct(
        public ?Page $page,
        public Event $event,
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
        public string $previewTitle,
        public string $previewMeta,
        public string $previewTipPrimary,
        public string $previewTipSecondary,
        public string $mediaRightTitle,
        public string $mediaRightImage,
        public string $scheduleIntro,
        public string $scheduleDay,
        public string $scheduleTime,
        public string $scheduleShow,
        public string $scheduleLang,
        public string $schedulePrice,
        public string $scheduleNote,
        public string $galleryTitle,
        public array $galleryImages,
        public string $title = 'Story Detail - Haarlem Festival',
        public string $css = '/css/story/detailPage.css',
    ) {}
}
