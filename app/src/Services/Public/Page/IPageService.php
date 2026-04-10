<?php

namespace App\Services\Public\Page;

use App\Models\Database\Content\Page;
use App\Models\Public\Page\StorySchedulePageData;

interface IPageService
{
    // This loads one public page from the shared page tables. //
    public function getPage(string $slug): Page;

    // This loads one public event detail page from the event source of truth. //
    public function getEventDetailPage(string $slug): Page;

    // This loads one public Dance artist page from the Dance page source of truth. //
    public function getDanceArtistDetailPage(string $slug): Page;

    // This loads the Story schedule page data through the shared page service. //
    public function getStorySchedulePageData(): StorySchedulePageData;
}
