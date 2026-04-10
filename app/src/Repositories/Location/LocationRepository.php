<?php

namespace App\Repositories\Location;

use App\Framework\BaseRepository;
use App\Models\Database\Venue\Location;

class LocationRepository extends BaseRepository implements ILocationRepository
{
    private const SELECT_FIELDS = '
        id,
        name,
        address,
        city,
        lat,
        lng
    ';

    private function hydrateLocationFromRow(array $locationRow): Location
    {
        return Location::fromRow($locationRow);
    }

    /** @return Location[] */
    public function findAllLocations(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations ORDER BY id ASC'
        );

        return array_map(
            fn(array $row): Location => $this->hydrateLocationFromRow($row),
            $rows
        );
    }

    public function findLocationById(int $locationId): ?Location
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations WHERE id = ? LIMIT 1',
            [$locationId]
        );

        return $row ? $this->hydrateLocationFromRow($row) : null;
    }

    /**
     * @param int[] $ids
     * @return array<int, Location>
     */
    public function findLocationsByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($ids);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations WHERE id IN (' . $placeholders . ')',
            $ids
        );

        $locations = [];

        foreach ($rows as $row) {
            $location = $this->hydrateLocationFromRow($row);
            $locations[$location->id] = $location;
        }

        return $locations;
    }

    public function createLocation(Location $location): int
    {
        $this->exec(
            'INSERT INTO locations (name, address, city, lat, lng) VALUES (?, ?, ?, ?, ?)',
            [
                $location->name,
                $location->address,
                $location->city,
                $location->lat,
                $location->lng,
            ]
        );

        return $this->insertId();
    }

    public function updateLocation(Location $location): bool
    {
        return $this->exec(
            'UPDATE locations SET name = ?, address = ?, city = ?, lat = ?, lng = ? WHERE id = ?',
            [
                $location->name,
                $location->address,
                $location->city,
                $location->lat,
                $location->lng,
                $location->id,
            ]
        );
    }

    public function deleteLocationById(int $locationId): bool
    {
        return $this->exec(
            'DELETE FROM locations WHERE id = ?',
            [$locationId]
        );
    }
}
