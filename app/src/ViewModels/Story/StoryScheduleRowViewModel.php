<?php

namespace App\ViewModels\Story;

final class StoryScheduleRowViewModel
{
    public function __construct(
        public string $eventTitle,
        public string $eventSummary,
        public string $dayShortLabel,
        public string $timeLabel,
        public string $venueName,
        public string $venueAddress,
        public string $ageLabel,
        public string $languageLabel,
        public string $priceLabel,
        public string $detailHref,
        public string $detailLabel,
        public string $imagePath,
        public string $imageAlt,
    ) {}
}
