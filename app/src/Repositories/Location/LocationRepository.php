<?php

namespace App\Repositories\Location;

use App\Framework\BaseRepository;
use App\Models\Location;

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

    private function mapRowToLocation(array $row): Location
    {
        return Location::fromRow($row);
    }

    /**
     * @return Location[]
     */
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations ORDER BY id ASC'
        );

        return array_map(
            fn(array $row): Location => $this->mapRowToLocation($row),
            $rows
        );
    }

    public function findById(int $id): ?Location
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM locations WHERE id = ? LIMIT 1',
            [$id]
        );

        return $row ? $this->mapRowToLocation($row) : null;
    }

    /**
     * @param int[] $ids
     * @return array<int, Location>
     */
    public function findByIds(array $ids): array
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
            $location = $this->mapRowToLocation($row);
            $locations[$location->id] = $location;
        }

        return $locations;
    }

    /**
     * Returns all locations with their associated event type names.
     * @return array<int, array{location: Location, tags: string[]}>
     */
    public function findAllWithEventTypes(): array
    {
        $rows = $this->fetchAll(
            'SELECT l.id, l.name, l.address, l.city, l.lat, l.lng, et.name as event_type
             FROM locations l
             JOIN sessions s ON s.location_id = l.id
             JOIN events e ON e.id = s.event_id
             JOIN event_types et ON et.id = e.event_type_id
             GROUP BY l.id, et.name
             ORDER BY l.id'
        );

        $grouped = [];

        foreach ($rows as $row) {
            $id = (int) $row['id'];

            if (!isset($grouped[$id])) {
                $grouped[$id] = [
                    'location' => Location::fromRow($row),
                    'tags' => [],
                ];
            }

            $grouped[$id]['tags'][] = (string) $row['event_type'];
        }

        return $grouped;
    }

    public function create(Location $location): int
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

    public function update(Location $location): bool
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

    public function delete(int $id): bool
    {
        return $this->exec(
            'DELETE FROM locations WHERE id = ?',
            [$id]
        );
    }
}