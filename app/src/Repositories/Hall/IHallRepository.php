<?php

namespace App\Repositories\Hall;

use App\Models\Database\Venue\Hall;

interface IHallRepository
{
    /**
     * @return Hall[]
     */
    public function findAllHalls(): array;

    public function findHallById(int $id): ?Hall;

    /**
     * @param int[] $ids
     * @return array<int, Hall>
     */
    public function findHallsByIds(array $ids): array;

    public function createHall(Hall $hall): int;

    public function updateHall(Hall $hall): bool;

    public function deleteHallById(int $id): bool;
}

