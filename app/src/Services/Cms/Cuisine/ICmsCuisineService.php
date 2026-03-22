<?php

namespace App\Services\Cms\Cuisine;

use App\Models\Cms\CmsCuisineFormErrors;
use App\Models\Cms\CmsCuisineFormInput;
use App\Models\Cuisine;

interface ICmsCuisineService
{
    /**
     * @return Cuisine[]
     */
    public function getCuisines(): array;

    public function getCuisineById(int $id): ?Cuisine;

    public function buildEmptyCuisineFormInput(): CmsCuisineFormInput;

    public function buildCuisineFormInputFromRequest(array $request): CmsCuisineFormInput;

    public function buildCuisineFormInputFromCuisine(Cuisine $cuisine): CmsCuisineFormInput;

    public function validateCuisineFormInput(CmsCuisineFormInput $input): CmsCuisineFormErrors;

    public function createCuisineFromInput(CmsCuisineFormInput $input): int;

    public function updateCuisineFromInput(int $id, CmsCuisineFormInput $input): bool;

    public function deleteCuisine(int $id): bool;
}
