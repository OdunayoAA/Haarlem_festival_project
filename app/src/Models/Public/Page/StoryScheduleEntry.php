<?php

namespace App\Models\Public\Page;

final class StoryScheduleEntry
{
    public function __construct(
        public readonly string $dayKey,
        public readonly string $dayLabel,
        public readonly string $dayShortLabel,
        public readonly string $eventTitle,
        public readonly string $eventSummary,
        public readonly string $timeLabel,
        public readonly string $venueName,
        public readonly string $venueAddress,
        public readonly string $ageLabel,
        public readonly string $languageLabel,
        public readonly string $priceLabel,
        public readonly string $detailHref,
        public readonly string $detailLabel,
        public readonly string $imagePath,
        public readonly string $imageAlt,
    ) {}
}
