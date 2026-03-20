<?php

namespace App\Models\Homepage;

final class HomepageLocationsContent
{
    /**
     * @param string[] $filterLabels
     */
    public function __construct(
        public string $subtitle = '',
        public string $filterTitle = '',
        public string $filterHelp = '',
        public array $filterLabels = [],
        public string $bodyHtml = '',
        public string $mapImageAlt = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            subtitle: self::stringValue($payload['subtitle'] ?? null),
            filterTitle: self::stringValue($payload['filterTitle'] ?? null),
            filterHelp: self::stringValue($payload['filterHelp'] ?? null),
            filterLabels: array_values(array_filter([
                self::stringValue($payload['filterShowAllLabel'] ?? null),
                self::stringValue($payload['filterFoodLabel'] ?? null),
                self::stringValue($payload['filterMusicLabel'] ?? null),
                self::stringValue($payload['filterJazzLabel'] ?? null),
                self::stringValue($payload['filterStoryLabel'] ?? null),
                self::stringValue($payload['filterHistoryLabel'] ?? null),
                self::stringValue($payload['filterDanceLabel'] ?? null),
            ], static fn(string $label): bool => $label !== '')),
            bodyHtml: self::stringValue($payload['bodyHtml'] ?? null),
            mapImageAlt: self::stringValue($payload['mapImageAlt'] ?? null),
        );
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
