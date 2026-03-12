<?php

namespace App\Services\Jazz;

interface IJazzService
{
    public function getSectionData(string $sectionType, int $eventId): array;
}