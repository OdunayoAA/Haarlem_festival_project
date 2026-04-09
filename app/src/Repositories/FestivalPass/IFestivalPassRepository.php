<?php

namespace App\Repositories\FestivalPass;

use App\Models\Database\Commerce\FestivalPass;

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

    /**
     * @param int[] $ids
     * @return array<int, FestivalPass>
     */
    public function findByIds(array $ids): array;

    public function create(FestivalPass $festivalPass): int;

    public function update(FestivalPass $festivalPass): bool;

    public function delete(int $id): bool;
}

