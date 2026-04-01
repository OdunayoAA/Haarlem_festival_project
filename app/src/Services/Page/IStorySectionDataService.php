<?php

namespace App\Services\Page;

use App\Models\Page\StoryEventDetailSectionData;

interface IStorySectionDataService
{
    public function buildLandingCards(): array;

    public function buildScheduleGroups(): array;

    public function buildDetailSectionData(int $eventId): StoryEventDetailSectionData;
}
