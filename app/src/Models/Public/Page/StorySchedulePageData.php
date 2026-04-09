<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Page;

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
