<?php

namespace App\Services\Cms;

use App\Dto\Story\StoryDetailData;
use App\Dto\Story\StoryHomepageData;

interface IStoryCmsService
{
    public function updateHomepage(StoryHomepageData $data): void;

    public function updateDetail(int $eventId, StoryDetailData $data): void;
}
