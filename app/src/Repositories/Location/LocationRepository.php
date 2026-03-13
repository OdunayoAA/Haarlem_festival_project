<?php

namespace App\Repositories\Location;

use App\Framework\BaseRepository;
use App\Models\Location;

class LocationRepository extends BaseRepository implements ILocationRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function findById(int $id): ?Location
    {
        $row = $this->fetchOne("
            SELECT id, name, address, city
            FROM locations
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        return $row ? Location::fromRow($row) : null;
    }

    /**
     * @param  int[] $ids
     * @return array<int, Location>  keyed by location id
     */
    public function findByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $rows = $this->fetchAll("
            SELECT id, name, address, city
            FROM locations
            WHERE id IN ($placeholders)
        ", $ids);

        $result = [];

        foreach ($rows as $row) {
            $location                = Location::fromRow($row);
            $result[$location->id]   = $location;
        }

        return $result;
    }
}