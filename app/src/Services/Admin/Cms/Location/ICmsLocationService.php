<?php

namespace App\Services\Admin\Cms\Location;

use App\Models\Admin\Cms\CmsLocationFormErrors;
use App\Models\Admin\Cms\CmsLocationFormInput;
use App\Models\Database\Venue\Location;

interface ICmsLocationService
{
    /**
     * @return Location[]
     */
    public function getLocations(): array;

    public function getLocationById(int $id): Location;

    public function buildEmptyLocationFormInput(): CmsLocationFormInput;

    public function buildLocationFormInputFromRequest(array $request): CmsLocationFormInput;

    public function buildLocationFormInputFromLocation(Location $location): CmsLocationFormInput;

    public function validateLocationFormInput(CmsLocationFormInput $input): CmsLocationFormErrors;

    public function createLocationFromInput(CmsLocationFormInput $input): int;

    public function updateLocationFromInput(int $id, CmsLocationFormInput $input): bool;

    public function deleteLocation(int $id): bool;
}
