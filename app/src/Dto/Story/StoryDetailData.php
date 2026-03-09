<?php

namespace App\Dto\Story;

final class StoryDetailData
{
    // Build typed Story detail payload from CMS form data.
    public function __construct(
        public string $backLabel,
        public string $backHref,
        public string $eventTitle,
        public string $heroParagraphOne,
        public string $heroParagraphTwo,
        public string $heroParagraphThree,
        public ?string $heroImage,
        public string $heroImageCaption,
        public string $reserveLabel,
        public string $reserveHref,
        public string $leftInfoTitle,
        public string $leftInfoBody,
        public string $leftInfoNote,
        public string $rightInfoTitle,
        public string $rightInfoBody,
        public string $highlightsTitle,
        public string $highlightCard1Title,
        public string $highlightCard1Body,
        public ?string $highlightCard1Image,
        public string $highlightCard2Title,
        public string $highlightCard2Body,
        public ?string $highlightCard2Image,
        public string $highlightCard3Title,
        public string $highlightCard3Body,
        public ?string $highlightCard3Image,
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
        public string $galleryImage1Caption,
        public string $galleryImage2Caption,
        public string $galleryImage3Caption,
    ) {}
}
