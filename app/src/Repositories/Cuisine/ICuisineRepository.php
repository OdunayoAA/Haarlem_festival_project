<?php

namespace App\Repositories\Cuisine;

use App\Models\Database\Venue\Cuisine;

interface ICuisineRepository
{
    /** @return Cuisine[] */
    public function findAllCuisines(): array;

    public function findCuisineById(int $cuisineId): ?Cuisine;

    public function createCuisine(Cuisine $cuisine): int;

    public function updateCuisine(Cuisine $cuisine): bool;

    public function deleteCuisineById(int $cuisineId): bool;
}

