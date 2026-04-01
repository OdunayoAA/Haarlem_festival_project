<?php

namespace App\Services\Page;

use App\Models\Page\EventTypeCardsSectionData;

interface IEventCardSectionDataService
{
    public function build(string $eventType): EventTypeCardsSectionData;
}
