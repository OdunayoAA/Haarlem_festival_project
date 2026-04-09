<?php

namespace App\Repositories\Cuisine;

use App\Models\Database\Venue\Cuisine;

interface ICuisineRepository
{
    /**
     * @return Cuisine[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Cuisine;

    public function create(Cuisine $cuisine): int;

    public function update(Cuisine $cuisine): bool;

    public function delete(int $id): bool;
}
