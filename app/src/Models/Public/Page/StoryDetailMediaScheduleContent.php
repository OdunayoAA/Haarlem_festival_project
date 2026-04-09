<?php

namespace App\Models\Public\Page;

final class StoryDetailMediaScheduleContent
{
    public function __construct(
        public string $mediaLeftTitle = '',
        public string $mediaLeftImage = '',
        public string $mediaLeftImageAlt = '',
        public string $previewVideo = '',
        public string $previewTitle = '',
        public string $previewMeta = '',
        public string $previewTipPrimary = '',
        public string $previewTipSecondary = '',
        public string $mediaRightTitle = '',
        public string $scheduleIntro = '',
        public string $scheduleNote = '',
        public string $scheduleDayLabel = '',
        public string $scheduleTimeLabel = '',
        public string $scheduleShowLabel = '',
        public string $scheduleLanguageLabel = '',
        public string $schedulePriceLabel = '',
        public string $scheduleActionLabel = '',
        public string $scheduleActionHref = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    // Maps the stored Story media-and-schedule payload into the typed detail content model.
    public static function fromPayload(array $payload): self
    {
        return new self(
            mediaLeftTitle: self::stringValue($payload['mediaLeftTitle'] ?? null),
            mediaLeftImage: self::stringValue($payload['mediaLeftImage'] ?? null),
            mediaLeftImageAlt: self::stringValue($payload['mediaLeftImageAlt'] ?? null),
            previewVideo: self::stringValue($payload['previewVideo'] ?? null),
            previewTitle: self::stringValue($payload['previewTitle'] ?? null),
            previewMeta: self::stringValue($payload['previewMeta'] ?? null),
            previewTipPrimary: self::stringValue($payload['previewTipPrimary'] ?? null),
            previewTipSecondary: self::stringValue($payload['previewTipSecondary'] ?? null),
            mediaRightTitle: self::stringValue($payload['mediaRightTitle'] ?? null),
            scheduleIntro: self::stringValue($payload['scheduleIntro'] ?? null),
            scheduleNote: self::stringValue($payload['scheduleNote'] ?? null),
            scheduleDayLabel: self::stringValue($payload['scheduleDayLabel'] ?? null),
            scheduleTimeLabel: self::stringValue($payload['scheduleTimeLabel'] ?? null),
            scheduleShowLabel: self::stringValue($payload['scheduleShowLabel'] ?? null),
            scheduleLanguageLabel: self::stringValue($payload['scheduleLanguageLabel'] ?? null),
            schedulePriceLabel: self::stringValue($payload['schedulePriceLabel'] ?? null),
            scheduleActionLabel: self::stringValue($payload['scheduleActionLabel'] ?? null),
            scheduleActionHref: self::stringValue($payload['scheduleActionHref'] ?? null),
        );
    }

    // Normalizes one stored Story media-and-schedule payload value into a safe string.
    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
