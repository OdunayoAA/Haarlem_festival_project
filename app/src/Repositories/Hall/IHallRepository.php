<?php

namespace App\Repositories\Hall;

use App\Models\Database\Venue\Hall;

interface IHallRepository
{
    /**
     * @return Hall[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Hall;

    /**
     * @param int[] $ids
     * @return array<int, Hall>
     */
    public function findByIds(array $ids): array;

    public function create(Hall $hall): int;

    public function update(Hall $hall): bool;

    public function delete(int $id): bool;
}
