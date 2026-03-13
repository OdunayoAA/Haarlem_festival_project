<?php

namespace App\Services\History;

use App\Enums\SectionType;
use App\Services\Contracts\IEventService;

class HistoryService implements IEventService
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