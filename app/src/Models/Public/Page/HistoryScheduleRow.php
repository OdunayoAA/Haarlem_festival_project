<?php

namespace App\Models\Public\Page;

final class HistoryScheduleRow
{
    public function __construct(
        public readonly int $id,
        public readonly string $dayLabel,
        public readonly string $dateLabel,
        public readonly string $timeLabel,
        public readonly string $language,
        public readonly int $availableSeats,
        public readonly int $totalSeats,
    ) {}
}
