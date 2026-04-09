<?php

namespace App\Services\Admin\Cms\Hall;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Admin\Cms\CmsHallFormErrors;
use App\Models\Admin\Cms\CmsHallFormInput;
use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use Throwable;

final class CmsHallService implements ICmsHallService
{
    public static function createDefault(): self
    {
        return new self(new HallRepository(), new LocationRepository());
    }

    public function __construct(
        private IHallRepository $hallRepository,
        private ILocationRepository $locationRepository,
    ) {}

    /**
     * @return Hall[]
     */
    // Loads every hall used by the admin CMS hall library. //
    public function getHalls(): array
    {
        try {
            return $this->hallRepository->findAllHalls();
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load halls.', 0, $throwable);
        }
    }

    /**
     * @return Location[]
     */
    // Loads every location so the hall editor can present DB-backed location choices. //
    public function getLocations(): array
    {
        try {
            return $this->locationRepository->findAllLocations();
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load location options.', 0, $throwable);
        }
    }

    // Loads one hall by id for the admin edit flow. //
    public function getHallById(int $id): Hall
    {
        try {
            $hall = $id > 0 ? $this->hallRepository->findHallById($id) : null;
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load the requested hall.', 0, $throwable);
        }

        if ($hall === null) {
            throw new NotFoundException('Hall not found.');
        }

        return $hall;
    }

    // Builds the empty typed hall form input for the admin create screen. //
    public function buildEmptyHallFormInput(): CmsHallFormInput
    {
        return CmsHallFormInput::empty();
    }

    // Builds typed hall form input from the posted admin request body. //
    public function buildHallFormInputFromRequest(array $request): CmsHallFormInput
    {
        return CmsHallFormInput::fromRequest($request);
    }

    // Builds typed hall form input from the stored hall model for editing. //
    public function buildHallFormInputFromHall(Hall $hall): CmsHallFormInput
    {
        return new CmsHallFormInput(
            locationId: $hall->location_id,
            name: $hall->name,
            capacity: (string) $hall->capacity,
        );
    }

    // Validates the typed hall form input before the repository is called. //
    public function validateHallFormInput(CmsHallFormInput $input): CmsHallFormErrors
    {
        $locationError = '';

        try {
            if ($input->locationId === null) {
                $locationError = 'Choose a location.';
            } elseif ($this->locationRepository->findLocationById($input->locationId) === null) {
                $locationError = 'The selected location does not exist.';
            }
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to validate the selected location.', 0, $throwable);
        }

        $capacityError = '';
        if ($input->capacity === '') {
            $capacityError = 'Capacity is required.';
        } elseif (!ctype_digit($input->capacity)) {
            $capacityError = 'Capacity must be a whole number.';
        }

        return new CmsHallFormErrors(
            locationId: $locationError,
            name: trim($input->name) === '' ? 'Hall name is required.' : '',
            capacity: $capacityError,
        );
    }

    // Creates one hall from the validated admin form input. //
    public function createHallFromInput(CmsHallFormInput $input): int
    {
        $this->assertValidInput($input);

        try {
            return $this->hallRepository->createHall($this->mapHall($input));
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to create the hall.', 0, $throwable);
        }
    }

    // Updates one existing hall from the validated admin form input. //
    public function updateHallFromInput(int $id, CmsHallFormInput $input): bool
    {
        $this->assertValidInput($input);
        $this->getHallById($id);

        try {
            return $this->hallRepository->updateHall($this->mapHall($input, $id));
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to update the hall.', 0, $throwable);
        }
    }

    // Deletes one existing hall while surfacing repository failures as admin-safe errors. //
    public function deleteHall(int $id): bool
    {
        $this->getHallById($id);

        try {
            return $this->hallRepository->deleteHallById($id);
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to delete the hall. It may still be used by festival sessions.', 0, $throwable);
        }
    }

    // Throws a business exception when the typed hall input is not valid. //
    private function assertValidInput(CmsHallFormInput $input): void
    {
        $errors = $this->validateHallFormInput($input);

        if ($errors->hasAny()) {
            throw new ValidationException('The submitted hall data is invalid.');
        }
    }

    // Maps typed hall form input into the shared hall model used by the repository. //
    private function mapHall(CmsHallFormInput $input, ?int $id = null): Hall
    {
        return new Hall(
            id: $id,
            location_id: $input->locationId ?? 0,
            name: $input->name,
            capacity: (int) $input->capacity,
        );
    }
}


