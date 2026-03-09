<?php

namespace App\Services\Cms;

use App\Dto\Story\StoryDetailData;
use App\Dto\Story\StoryHomepageData;

interface IStoryCmsService
{
    // Update Stories landing page.
    public function updateHomepage(StoryHomepageData $data): void;

    // Update one Story detail page for one event.
    public function updateDetail(int $eventId, StoryDetailData $data): void;
}
