<?php

namespace App\Models\Story;

final class StoryDetailContent
{
    public function __construct(
        public string $cardMeta = '',
        public string $backLabel = '',
        public string $backHref = '',
        public string $paragraphOne = '',
        public string $paragraphTwo = '',
        public string $paragraphThree = '',
        public string $imageCaption = '',
        public string $reserveLabel = '',
        public string $reserveHref = '',
        public string $leftInfoTitle = '',
        public string $leftInfoBody = '',
        public string $leftInfoNote = '',
        public string $rightInfoTitle = '',
        public string $rightInfoBody = '',
        public string $highlightsTitle = '',
        public string $highlight1Title = '',
        public string $highlight1Body = '',
        public string $highlight1Image = '',
        public string $highlight2Title = '',
        public string $highlight2Body = '',
        public string $highlight2Image = '',
        public string $highlight3Title = '',
        public string $highlight3Body = '',
        public string $highlight3Image = '',
        public string $mediaLeftTitle = '',
        public string $mediaLeftImage = '',
        public string $mediaLeftImageAlt = '',
        public string $previewTitle = '',
        public string $previewMeta = '',
        public string $previewTipPrimary = '',
        public string $previewTipSecondary = '',
        public string $previewPlayLabel = '',
        public string $mediaRightTitle = '',
        public string $mediaRightImage = '',
        public string $mediaRightImageAlt = '',
        public string $scheduleIntro = '',
        public string $scheduleNote = '',
        public string $scheduleDayLabel = '',
        public string $scheduleTimeLabel = '',
        public string $scheduleShowLabel = '',
        public string $scheduleLanguageLabel = '',
        public string $scheduleLocationLabel = '',
        public string $schedulePriceLabel = '',
        public string $scheduleActionLabel = '',
        public string $galleryTitle = '',
        public string $imageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            cardMeta: self::stringValue($payload['cardMeta'] ?? null),
            backLabel: self::stringValue($payload['backLabel'] ?? null),
            backHref: self::stringValue($payload['backHref'] ?? null),
            paragraphOne: self::stringValue($payload['paragraphOne'] ?? null),
            paragraphTwo: self::stringValue($payload['paragraphTwo'] ?? null),
            paragraphThree: self::stringValue($payload['paragraphThree'] ?? null),
            imageCaption: self::stringValue($payload['imageCaption'] ?? null),
            reserveLabel: self::stringValue($payload['reserveLabel'] ?? null),
            reserveHref: self::stringValue($payload['reserveHref'] ?? null),
            leftInfoTitle: self::stringValue($payload['leftInfoTitle'] ?? null),
            leftInfoBody: self::stringValue($payload['leftInfoBody'] ?? null),
            leftInfoNote: self::stringValue($payload['leftInfoNote'] ?? null),
            rightInfoTitle: self::stringValue($payload['rightInfoTitle'] ?? null),
            rightInfoBody: self::stringValue($payload['rightInfoBody'] ?? null),
            highlightsTitle: self::stringValue($payload['highlightsTitle'] ?? null),
            highlight1Title: self::stringValue($payload['highlight1Title'] ?? null),
            highlight1Body: self::stringValue($payload['highlight1Body'] ?? null),
            highlight1Image: self::stringValue($payload['highlight1Image'] ?? null),
            highlight2Title: self::stringValue($payload['highlight2Title'] ?? null),
            highlight2Body: self::stringValue($payload['highlight2Body'] ?? null),
            highlight2Image: self::stringValue($payload['highlight2Image'] ?? null),
            highlight3Title: self::stringValue($payload['highlight3Title'] ?? null),
            highlight3Body: self::stringValue($payload['highlight3Body'] ?? null),
            highlight3Image: self::stringValue($payload['highlight3Image'] ?? null),
            mediaLeftTitle: self::stringValue($payload['mediaLeftTitle'] ?? null),
            mediaLeftImage: self::stringValue($payload['mediaLeftImage'] ?? null),
            mediaLeftImageAlt: self::stringValue($payload['mediaLeftImageAlt'] ?? null),
            previewTitle: self::stringValue($payload['previewTitle'] ?? null),
            previewMeta: self::stringValue($payload['previewMeta'] ?? null),
            previewTipPrimary: self::stringValue($payload['previewTipPrimary'] ?? null),
            previewTipSecondary: self::stringValue($payload['previewTipSecondary'] ?? null),
            previewPlayLabel: self::stringValue($payload['previewPlayLabel'] ?? null),
            mediaRightTitle: self::stringValue($payload['mediaRightTitle'] ?? null),
            mediaRightImage: self::stringValue($payload['mediaRightImage'] ?? null),
            mediaRightImageAlt: self::stringValue($payload['mediaRightImageAlt'] ?? null),
            scheduleIntro: self::stringValue($payload['scheduleIntro'] ?? null),
            scheduleNote: self::stringValue($payload['scheduleNote'] ?? null),
            scheduleDayLabel: self::stringValue($payload['scheduleDayLabel'] ?? null),
            scheduleTimeLabel: self::stringValue($payload['scheduleTimeLabel'] ?? null),
            scheduleShowLabel: self::stringValue($payload['scheduleShowLabel'] ?? null),
            scheduleLanguageLabel: self::stringValue($payload['scheduleLanguageLabel'] ?? null),
            scheduleLocationLabel: self::stringValue($payload['scheduleLocationLabel'] ?? null),
            schedulePriceLabel: self::stringValue($payload['schedulePriceLabel'] ?? null),
            scheduleActionLabel: self::stringValue($payload['scheduleActionLabel'] ?? null),
            galleryTitle: self::stringValue($payload['galleryTitle'] ?? null),
            imageAlt: self::stringValue($payload['imageAlt'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
