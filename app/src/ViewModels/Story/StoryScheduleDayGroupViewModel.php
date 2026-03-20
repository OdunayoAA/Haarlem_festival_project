<?php

namespace App\ViewModels\Story;

final class StoryScheduleDayGroupViewModel
{
    /**
     * @param StoryScheduleRowViewModel[] $rows
     */
    public function __construct(
        public string $dayKey,
        public string $dayLabel,
        public string $anchorId,
        public array $rows,
    ) {}
}
