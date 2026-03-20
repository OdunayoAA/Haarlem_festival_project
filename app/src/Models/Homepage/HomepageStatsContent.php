<?php

namespace App\Models\Homepage;

final class HomepageStatsContent
{
    public function __construct(
        public int $days = 0,
        public int $eventCount = 0,
        public string $venueCountSubLabel = '',
        public string $imageLeftPath = '',
        public string $imageLeftAlt = '',
        public string $imageRightPath = '',
        public string $imageRightAlt = '',
        public string $daysLabel = '',
        public string $eventsLabel = '',
        public string $venuesLabel = '',
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self(
            days: self::intValue($payload['days'] ?? null),
            eventCount: self::intValue($payload['eventCount'] ?? null),
            venueCountSubLabel: self::stringValue($payload['venueCountSubLabel'] ?? null),
            imageLeftPath: self::stringValue($payload['imageLeftPath'] ?? null),
            imageLeftAlt: self::stringValue($payload['imageLeftAlt'] ?? null),
            imageRightPath: self::stringValue($payload['imageRightPath'] ?? null),
            imageRightAlt: self::stringValue($payload['imageRightAlt'] ?? null),
            daysLabel: self::stringValue($payload['daysLabel'] ?? null),
            eventsLabel: self::stringValue($payload['eventsLabel'] ?? null),
            venuesLabel: self::stringValue($payload['venuesLabel'] ?? null),
        );
    }

    private static function intValue(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
