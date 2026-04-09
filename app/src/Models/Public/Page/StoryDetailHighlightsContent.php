<?php

namespace App\Models\Public\Page;

final class StoryDetailHighlightsContent
{
    public function __construct(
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
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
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
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
