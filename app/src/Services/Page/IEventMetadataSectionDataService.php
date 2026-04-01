<?php

namespace App\Services\Page;

use App\Models\Page\EventDescriptionSectionData;
use App\Models\Page\EventMetaSectionData;
use App\Models\Page\FestivalPassesSectionData;

interface IEventMetadataSectionDataService
{
    public function buildEventMeta(int $eventId): EventMetaSectionData;

    public function buildEventDescription(int $eventId): EventDescriptionSectionData;

    public function buildFestivalPasses(int $eventId, ?string $eventType): FestivalPassesSectionData;
}
