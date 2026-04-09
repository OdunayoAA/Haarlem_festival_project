<?php

namespace App\Services\Public\Page;

use App\Enum\SectionType;

interface IEventDetailSectionDataService
{
    public function build(SectionType $type, int $eventId): ?object;
}
