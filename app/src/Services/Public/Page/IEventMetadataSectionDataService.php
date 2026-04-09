<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\EventDescriptionSectionData;
use App\Models\Public\Page\EventMetaSectionData;
use App\Models\Public\Page\FestivalPassesSectionData;

interface IEventMetadataSectionDataService
{
    public function buildEventMeta(int $eventId): EventMetaSectionData;

    public function buildEventDescription(int $eventId): EventDescriptionSectionData;

    public function buildFestivalPasses(int $eventId, ?string $eventType): FestivalPassesSectionData;
}
