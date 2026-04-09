<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\EventTypeCardsSectionData;

interface IEventCardSectionDataService
{
    public function build(string $eventType): EventTypeCardsSectionData;
}
