<?php

namespace App\Repositories\FestivalPass;

use App\Models\FestivalPass;

interface IFestivalPassRepository
{
    /**
     * @return FestivalPass[]
     */
    public function findByEventTypeId(int $eventTypeId): array;

    /**
     * @return FestivalPass[]
     */
    public function findVisibleByEventTypeId(int $eventTypeId): array;
}