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

    private function hydrateLocationFromRow(array $row): Location
    {
        return Location::fromRow($row);
    }

    /**
     * @return Location[]
     */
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

    public function findLocationById(int $id): ?Location
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations WHERE id = ? LIMIT 1',
            [$id]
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

    public function deleteLocationById(int $id): bool
    {
        return $this->exec(
            'DELETE FROM locations WHERE id = ?',
            [$id]
        );
    }

    /**
     * Returns all locations with their associated event type names, deduped.
     * @return array<int, array{location: Location, tags: string[]}>
     */
    public function findLocationsWithEventTypeLabels(): array
    {
        $rows = $this->fetchAll(
            'SELECT l.id, l.name, l.address, l.city, l.lat, l.lng, et.name AS event_type_name
             FROM locations l
             LEFT JOIN sessions s  ON s.location_id  = l.id
             LEFT JOIN events   e  ON e.id            = s.event_id
             LEFT JOIN event_types et ON et.id        = e.event_type_id
             ORDER BY l.id ASC, et.name ASC'
        );

        $grouped = [];
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            if (!isset($grouped[$id])) {
                $grouped[$id] = [
                    'location' => $this->hydrateLocationFromRow($row),
                    'tags'     => [],
                ];
            }
            $tag = $row['event_type_name'] ?? null;
            if ($tag !== null && !in_array($tag, $grouped[$id]['tags'], true)) {
                $grouped[$id]['tags'][] = $tag;
            }
        }

        return array_values($grouped);
    }
}
