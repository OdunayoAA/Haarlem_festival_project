<?php

namespace App\Services\History;

interface IHistoryService
{
    public function getSectionData(string $sectionType, int $eventId): array;
}