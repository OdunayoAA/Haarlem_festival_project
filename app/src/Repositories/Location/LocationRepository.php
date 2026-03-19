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
        city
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

    public function create(Location $location): int
    {
        $this->exec(
            'INSERT INTO locations (name, address, city) VALUES (?, ?, ?)',
            [
                $location->name,
                $location->address,
                $location->city,
            ]
        );

        return $this->insertId();
    }

    public function update(Location $location): bool
    {
        return $this->exec(
            'UPDATE locations SET name = ?, address = ?, city = ? WHERE id = ?',
            [
                $location->name,
                $location->address,
                $location->city,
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