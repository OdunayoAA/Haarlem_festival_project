<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\StoryEventDetailSectionData;

interface IStorySectionDataService
{
    public function buildLandingCards(): array;

    public function buildScheduleGroups(): array;

    public function buildDetailSectionData(int $eventId): StoryEventDetailSectionData;
}
