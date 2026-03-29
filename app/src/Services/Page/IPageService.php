<?php

namespace App\Services\Page;

use App\Models\Page;
use App\Models\Story\StorySchedulePageData;

interface IPageService
{
    // This loads one public page from the shared page tables.
    public function getPage(string $slug): Page;

    // This loads the Story schedule page data through the shared page service.
    public function getStorySchedulePageData(): StorySchedulePageData;
}
