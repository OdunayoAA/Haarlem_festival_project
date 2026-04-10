<?php

namespace App\Models\Public\Dance;

final class DanceArtistScheduleItem
{
    public function __construct(
        public readonly int $sessionId,
        public readonly int $eventId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $eventTitle,
        public readonly string $eventSlug,
        public readonly string $heroImage,
        public readonly string $locationName,
        public readonly string $locationAddress,
        public readonly ?float $minPrice,
    ) {}

    // Maps one schedule query row into the typed Dance artist schedule item. //
    public static function fromRow(array $row): self
    {
        return new self(
            sessionId: (int) ($row['session_id'] ?? 0),
            eventId: (int) ($row['event_id'] ?? 0),
            sessionDate: trim((string) ($row['session_date'] ?? '')),
            startTime: trim((string) ($row['start_time'] ?? '')),
            endTime: trim((string) ($row['end_time'] ?? '')),
            eventTitle: trim((string) ($row['event_title'] ?? '')),
            eventSlug: trim((string) ($row['event_slug'] ?? '')),
            heroImage: trim((string) ($row['hero_image'] ?? '')),
            locationName: trim((string) ($row['location_name'] ?? '')),
            locationAddress: trim((string) ($row['location_address'] ?? '')),
            minPrice: isset($row['min_price']) ? (float) $row['min_price'] : null,
        );
    }
}
