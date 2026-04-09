<?php

namespace App\Models\Public\Page;

final class StoryScheduleDayGroup
{
    /**
     * @param StoryScheduleEntry[] $entries
     */
    public function __construct(
        public readonly string $dayKey,
        public readonly string $dayLabel,
        public readonly string $anchorId,
        public readonly array $entries,
    ) {}
}
