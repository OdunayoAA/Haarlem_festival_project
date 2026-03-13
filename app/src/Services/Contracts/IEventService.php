<?php

namespace App\Services\Contracts;

use App\Enums\SectionType;

interface IEventService
{
    public function getSectionData(SectionType $sectionType, int $eventId): array;
}