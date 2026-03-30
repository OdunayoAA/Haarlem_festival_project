<?php

namespace App\Models\Page;

use App\Models\Page;

final class StorySchedulePageData
{
    /**
     * @param StoryScheduleDayGroup[] $groups
     */
    public function __construct(
        public readonly Page $page,
        public readonly array $groups,
    ) {}
}
