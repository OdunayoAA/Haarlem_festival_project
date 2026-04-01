<?php

namespace App\Services\Page;

use App\Enum\SectionType;

interface IEventDetailSectionDataService
{
    public function build(SectionType $type, int $eventId): ?object;
}
