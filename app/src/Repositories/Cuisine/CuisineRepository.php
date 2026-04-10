<?php

namespace App\Repositories\Cuisine;

use App\Framework\BaseRepository;
use App\Models\Database\Venue\Cuisine;

final class CuisineRepository extends BaseRepository implements ICuisineRepository
{
    // Maps one cuisine row from the shared table into the typed cuisine model. //
    private function hydrateCuisineFromRow(array $cuisineRow): Cuisine
    {
        return Cuisine::fromRow($cuisineRow);
    }

    /** @return Cuisine[] */
    // Loads every cuisine so the admin CMS stays DB-driven. //
    public function findAllCuisines(): array
    {
        $rows = $this->fetchAll(
            'SELECT id, name
             FROM cuisines
             ORDER BY name ASC'
        );

        return array_map(
            fn(array $row): Cuisine => $this->hydrateCuisineFromRow($row),
            $rows
        );
    }

    // Loads one cuisine by id for the admin edit flow. //
    public function findCuisineById(int $cuisineId): ?Cuisine
    {
        $row = $this->fetch(
            'SELECT id, name
             FROM cuisines
             WHERE id = ?
             LIMIT 1',
            [$cuisineId]
        );

        return $row !== null ? $this->hydrateCuisineFromRow($row) : null;
    }

    // Creates one cuisine row from the typed admin form data. //
    public function createCuisine(Cuisine $cuisine): int
    {
        $this->exec(
            'INSERT INTO cuisines (name) VALUES (?)',
            [$cuisine->name]
        );

        return $this->insertId();
    }

    // Updates one cuisine row from the typed admin form data. //
    public function updateCuisine(Cuisine $cuisine): bool
    {
        return $this->exec(
            'UPDATE cuisines
             SET name = ?
             WHERE id = ?',
            [
                $cuisine->name,
                $cuisine->id,
            ]
        );
    }

    // Deletes one cuisine row by id. //
    public function deleteCuisineById(int $cuisineId): bool
    {
        return $this->exec(
            'DELETE FROM cuisines WHERE id = ?',
            [$cuisineId]
        );
    }
}

