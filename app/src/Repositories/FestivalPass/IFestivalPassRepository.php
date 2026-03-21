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

    public function create(FestivalPass $festivalPass): int;

    public function update(FestivalPass $festivalPass): bool;

    public function delete(int $id): bool;
}
