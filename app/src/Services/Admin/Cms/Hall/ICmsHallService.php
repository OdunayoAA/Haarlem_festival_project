<?php

namespace App\Services\Admin\Cms\Hall;

use App\Models\Admin\Cms\CmsHallFormErrors;
use App\Models\Admin\Cms\CmsHallFormInput;
use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;

interface ICmsHallService
{
    /**
     * @return Hall[]
     */
    public function getHalls(): array;

    /**
     * @return Location[]
     */
    public function getLocations(): array;

    public function getHallById(int $id): Hall;

    public function buildEmptyHallFormInput(): CmsHallFormInput;

    public function buildHallFormInputFromRequest(array $request): CmsHallFormInput;

    public function buildHallFormInputFromHall(Hall $hall): CmsHallFormInput;

    public function validateHallFormInput(CmsHallFormInput $input): CmsHallFormErrors;

    public function createHallFromInput(CmsHallFormInput $input): int;

    public function updateHallFromInput(int $id, CmsHallFormInput $input): bool;

    public function deleteHall(int $id): bool;
}
