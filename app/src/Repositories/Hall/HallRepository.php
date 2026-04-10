<?php

namespace App\Repositories\Hall;

use App\Framework\BaseRepository;
use App\Models\Database\Venue\Hall;

class HallRepository extends BaseRepository implements IHallRepository
{
    private const SELECT_FIELDS = '
        id,
        location_id,
        name,
        capacity
    ';

    // Maps one hall row from the shared table into the typed hall model. //
    private function hydrateHallFromRow(array $hallRow): Hall
    {
        return Hall::fromRow($hallRow);
    }

    /** @return Hall[] */
    // Loads every hall so the generic CMS session editor can stay DB-driven. //
    public function findAllHalls(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM halls
             ORDER BY location_id ASC, name ASC'
        );

        return array_map(
            fn(array $row): Hall => $this->hydrateHallFromRow($row),
            $rows
        );
    }

    // Loads one hall by id for the admin edit flow and session editor. //
    public function findHallById(int $hallId): ?Hall
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM halls WHERE id = ? LIMIT 1',
            [$hallId]
        );

        return $row ? $this->hydrateHallFromRow($row) : null;
    }

    /**
     * @param int[] $ids
     * @return array<int, Hall>
     */
    // Loads a hall map keyed by hall id for cross-service lookups. //
    public function findHallsByIds(array $ids): array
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
            $hall = $this->hydrateHallFromRow($row);
            $halls[$hall->id] = $hall;
        }

        return $halls;
    }

    // Creates one hall row from the typed admin form data. //
    public function createHall(Hall $hall): int
    {
        $this->exec(
            'INSERT INTO halls (location_id, name, capacity) VALUES (?, ?, ?)',
            [
                $hall->location_id,
                $hall->name,
                $hall->capacity,
            ]
        );

        return $this->insertId();
    }

    // Updates one hall row from the typed admin form data. //
    public function updateHall(Hall $hall): bool
    {
        return $this->exec(
            'UPDATE halls
             SET location_id = ?, name = ?, capacity = ?
             WHERE id = ?',
            [
                $hall->location_id,
                $hall->name,
                $hall->capacity,
                $hall->id,
            ]
        );
    }

    // Deletes one hall row by id. //
    public function deleteHallById(int $hallId): bool
    {
        return $this->exec(
            'DELETE FROM halls WHERE id = ?',
            [$hallId]
        );
    }
}

