<?php

namespace App\Repositories\Location;

use App\Models\Database\Venue\Location;

interface ILocationRepository
{
    /** @return Location[] */
    public function findAllLocations(): array;

    public function findLocationById(int $locationId): ?Location;

    /**
     * @param int[] $ids
     * @return array<int, Location>
     */
    public function findLocationsByIds(array $ids): array;

    public function createLocation(Location $location): int;

    public function updateLocation(Location $location): bool;

    public function deleteLocationById(int $locationId): bool;
}
