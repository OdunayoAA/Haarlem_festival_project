<?php

namespace App\Repositories\Hall;

use App\Models\Hall;

interface IHallRepository
{
    public function findById(int $id): ?Hall;

    /**
     * @param int[] $ids
     * @return array<int, Hall>
     */
    public function findByIds(array $ids): array;
}
