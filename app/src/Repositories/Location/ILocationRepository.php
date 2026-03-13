<?php

namespace App\Repositories\Location;

use App\Models\Location;

interface ILocationRepository
{
    public function findById(int $id): ?Location;

    /**
     * @param  int[] $ids
     * @return array<int, Location>  keyed by location id
     */
    public function findByIds(array $ids): array;
}