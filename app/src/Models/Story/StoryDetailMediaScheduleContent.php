<?php

namespace App\Models\Story;

final class StoryDetailMediaScheduleContent
{
    public function __construct(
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
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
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
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}