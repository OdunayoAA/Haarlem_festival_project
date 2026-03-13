<?php

namespace App\Services\Stories;

use App\Enums\SectionType;
use App\Services\Contracts\IEventService;

class StoriesService implements IEventService
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function getSectionData(SectionType $sectionType, int $eventId): array
    {
        return [];
    }
}