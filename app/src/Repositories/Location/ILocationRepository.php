<?php

namespace App\Repositories\Location;

use App\Models\Database\Venue\Location;

interface ILocationRepository
{
    /**
     * @return Location[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Location;

    /**
     * @param int[] $ids
     * @return array<int, Location>
     */
    public function findByIds(array $ids): array;

    public function create(Location $location): int;

    public function update(Location $location): bool;

    public function delete(int $id): bool;
}