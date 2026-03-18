<?php

namespace App\Repositories\Hall;

use App\Framework\BaseRepository;
use App\Models\Hall;

class HallRepository extends BaseRepository implements IHallRepository
{
    private const SELECT_FIELDS = '
        id,
        location_id,
        name,
        capacity
    ';

    private function mapRowToHall(array $row): Hall
    {
        return new Hall(
            id: (int) $row['id'],
            location_id: (int) $row['location_id'],
            name: (string) $row['name'],
            capacity: (int) $row['capacity'],
        );
    }

    public function findById(int $id): ?Hall
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM halls WHERE id = ? LIMIT 1',
            [$id]
        );

        return $row ? $this->mapRowToHall($row) : null;
    }

    /**
     * @param int[] $ids
     * @return array<int, Hall>
     */
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($ids);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM halls WHERE id IN (' . $placeholders . ')',
            $ids
        );

        $halls = [];

        foreach ($rows as $row) {
            $hall = $this->mapRowToHall($row);
            $halls[$hall->id] = $hall;
        }

        return $halls;
    }
}
