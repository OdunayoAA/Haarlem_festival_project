<?php

namespace App\Services\Admin\Cms\Location;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Admin\Cms\CmsLocationFormErrors;
use App\Models\Admin\Cms\CmsLocationFormInput;
use App\Models\Database\Venue\Location;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use Throwable;

final class CmsLocationService implements ICmsLocationService
{
    public static function createDefault(): self
    {
        return new self(new LocationRepository());
    }

    public function __construct(private ILocationRepository $locationRepository) {}

    /**
     * @return Location[]
     */
    // Loads every location used by the admin CMS location library. //
    public function getLocations(): array
    {
        try {
            return $this->locationRepository->findAllLocations();
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load locations.', 0, $throwable);
        }
    }

    // Loads one location by id for the admin edit flow. //
    public function getLocationById(int $id): Location
    {
        try {
            $location = $id > 0 ? $this->locationRepository->findLocationById($id) : null;
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load the requested location.', 0, $throwable);
        }

        if ($location === null) {
            throw new NotFoundException('Location not found.');
        }

        return $location;
    }

    // Builds the empty typed location form input for the admin create screen. //
    public function buildEmptyLocationFormInput(): CmsLocationFormInput
    {
        return CmsLocationFormInput::empty();
    }

    // Builds typed location form input from the posted admin request body. //
    public function buildLocationFormInputFromRequest(array $request): CmsLocationFormInput
    {
        return CmsLocationFormInput::fromRequest($request);
    }

    // Builds typed location form input from the stored location model for editing. //
    public function buildLocationFormInputFromLocation(Location $location): CmsLocationFormInput
    {
        return new CmsLocationFormInput(
            name:    $location->name,
            address: trim((string) ($location->address ?? '')),
            city:    trim((string) ($location->city    ?? '')),
            lat:     $location->lat !== null ? (string) $location->lat : null,
            lng:     $location->lng !== null ? (string) $location->lng : null,
        );
    }

    // Validates the typed location form input before the repository is called. //
    public function validateLocationFormInput(CmsLocationFormInput $input): CmsLocationFormErrors
    {
        return new CmsLocationFormErrors(
            name: trim($input->name) === '' ? 'Location name is required.' : '',
        );
    }

    // Creates one location from the validated admin form input. //
    public function createLocationFromInput(CmsLocationFormInput $input): int
    {
        $this->assertValidInput($input);

        try {
            return $this->locationRepository->createLocation($this->mapLocation($input));
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to create the location.', 0, $throwable);
        }
    }

    // Updates one existing location from the validated admin form input. //
    public function updateLocationFromInput(int $id, CmsLocationFormInput $input): bool
    {
        $this->assertValidInput($input);
        $this->getLocationById($id);

        try {
            return $this->locationRepository->updateLocation($this->mapLocation($input, $id));
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to update the location.', 0, $throwable);
        }
    }

    // Deletes one existing location while surfacing repository failures as admin-safe errors. //
    public function deleteLocation(int $id): bool
    {
        $this->getLocationById($id);

        try {
            return $this->locationRepository->deleteLocationById($id);
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to delete the location. It may still be used by festival sessions.', 0, $throwable);
        }
    }

    // Throws a business exception when the typed location input is not valid. //
    private function assertValidInput(CmsLocationFormInput $input): void
    {
        $errors = $this->validateLocationFormInput($input);

        if ($errors->hasAny()) {
            throw new ValidationException('The submitted location data is invalid.');
        }
    }

    // Maps typed location form input into the shared location model used by the repository. //
    private function mapLocation(CmsLocationFormInput $input, ?int $id = null): Location
    {
        return new Location(
            id:      $id ?? 0,
            name:    $input->name,
            address: $this->nullable($input->address),
            city:    $this->nullable($input->city),
            lat:     $input->lat !== null ? (float) $input->lat : null,
            lng:     $input->lng !== null ? (float) $input->lng : null,
        );
    }

    // Converts an empty admin string into the nullable database representation. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}

