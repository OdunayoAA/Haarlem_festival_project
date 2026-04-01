<?php

namespace App\Services\Cms\Cuisine;

use App\Models\Cms\CmsCuisineFormErrors;
use App\Models\Cms\CmsCuisineFormInput;
use App\Models\Cuisine;
use App\Repositories\Cuisine\CuisineRepository;
use App\Repositories\Cuisine\ICuisineRepository;
use RuntimeException;
use Throwable;

final class CmsCuisineService implements ICmsCuisineService
{
    public static function createDefault(): self
    {
        return new self(new CuisineRepository());
    }

    public function __construct(private ICuisineRepository $cuisineRepository) {}

    /**
     * @return Cuisine[]
     */
    // Loads every cuisine used by the admin CMS cuisine library.
    public function getCuisines(): array
    {
        try {
            return $this->cuisineRepository->findAll();
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load cuisines.', 0, $throwable);
        }
    }

    // Loads one cuisine by id for the admin edit flow.
    public function getCuisineById(int $id): ?Cuisine
    {
        try {
            return $this->cuisineRepository->findById($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load the requested cuisine.', 0, $throwable);
        }
    }

    // Builds the empty typed cuisine form input for the admin create screen.
    public function buildEmptyCuisineFormInput(): CmsCuisineFormInput
    {
        return CmsCuisineFormInput::empty();
    }

    // Builds typed cuisine form input from the posted admin request body.
    public function buildCuisineFormInputFromRequest(array $request): CmsCuisineFormInput
    {
        return CmsCuisineFormInput::fromRequest($request);
    }

    // Builds typed cuisine form input from the stored cuisine model for editing.
    public function buildCuisineFormInputFromCuisine(Cuisine $cuisine): CmsCuisineFormInput
    {
        return new CmsCuisineFormInput(name: $cuisine->name);
    }

    // Validates the typed cuisine form input before the repository is called.
    public function validateCuisineFormInput(CmsCuisineFormInput $input): CmsCuisineFormErrors
    {
        return new CmsCuisineFormErrors(
            name: trim($input->name) === '' ? 'Cuisine name is required.' : '',
        );
    }

    // Creates one cuisine from the validated admin form input.
    public function createCuisineFromInput(CmsCuisineFormInput $input): int
    {
        $this->assertValidInput($input);

        try {
            return $this->cuisineRepository->create($this->mapCuisine($input));
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to create the cuisine.', 0, $throwable);
        }
    }

    // Updates one existing cuisine from the validated admin form input.
    public function updateCuisineFromInput(int $id, CmsCuisineFormInput $input): bool
    {
        $this->assertValidInput($input);
        $existingCuisine = $this->getCuisineById($id);

        if ($existingCuisine === null) {
            throw new RuntimeException('Cuisine not found.');
        }

        try {
            return $this->cuisineRepository->update($this->mapCuisine($input, $id));
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to update the cuisine.', 0, $throwable);
        }
    }

    // Deletes one existing cuisine while surfacing repository failures as admin-safe errors.
    public function deleteCuisine(int $id): bool
    {
        $existingCuisine = $this->getCuisineById($id);

        if ($existingCuisine === null) {
            throw new RuntimeException('Cuisine not found.');
        }

        try {
            return $this->cuisineRepository->delete($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to delete the cuisine.', 0, $throwable);
        }
    }

    // Throws a business exception when the typed cuisine input is not valid.
    private function assertValidInput(CmsCuisineFormInput $input): void
    {
        $errors = $this->validateCuisineFormInput($input);

        if ($errors->hasAny()) {
            throw new RuntimeException('The submitted cuisine data is invalid.');
        }
    }

    // Maps typed cuisine form input into the shared cuisine model used by the repository.
    private function mapCuisine(CmsCuisineFormInput $input, ?int $id = null): Cuisine
    {
        return new Cuisine(
            id: $id,
            name: $input->name,
        );
    }
}
