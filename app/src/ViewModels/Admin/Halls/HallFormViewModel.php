<?php

namespace App\ViewModels\Admin\Halls;

use App\Models\Admin\Cms\CmsHallFormErrors;
use App\Models\Admin\Cms\CmsHallFormInput;
use App\Models\Database\Venue\Location;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class HallFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $locationOptions
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly ?int $locationId,
        public readonly string $name,
        public readonly string $capacity,
        public readonly string $formError,
        public readonly string $locationError,
        public readonly string $nameError,
        public readonly string $capacityError,
        public readonly array $locationOptions,
    ) {}

    /**
     * @param Location[] $locations
     */
    // Builds the create-hall viewmodel from the typed CMS hall form state.
    public static function forCreate(CmsHallFormInput $input, array $locations, CmsHallFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Hall',
            formAction: '/admin/halls/store',
            input: $input,
            locations: $locations,
            errors: $errors,
        );
    }

    /**
     * @param Location[] $locations
     */
    // Builds the edit-hall viewmodel from the typed CMS hall form state.
    public static function forEdit(int $id, CmsHallFormInput $input, array $locations, CmsHallFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Hall ' . $id,
            formAction: '/admin/halls/' . $id . '/update',
            input: $input,
            locations: $locations,
            errors: $errors,
        );
    }

    /**
     * @param Location[] $locations
     */
    // Builds the shared hall form payload used by create and edit.
    private static function build(?int $id, string $heading, string $formAction, CmsHallFormInput $input, array $locations, CmsHallFormErrors $errors): self
    {
        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            locationId: $input->locationId,
            name: $input->name,
            capacity: $input->capacity,
            formError: $errors->form,
            locationError: $errors->locationId,
            nameError: $errors->name,
            capacityError: $errors->capacity,
            locationOptions: self::buildLocationOptions($locations, $input->locationId),
        );
    }

    /**
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed location choices used by the hall editor.
    private static function buildLocationOptions(array $locations, ?int $selectedLocationId): array
    {
        $options = [new AdminSelectOptionViewModel('', 'Choose location', $selectedLocationId === null)];

        foreach ($locations as $location) {
            $options[] = new AdminSelectOptionViewModel(
                value: (string) $location->id,
                label: $location->name,
                selected: $selectedLocationId === $location->id,
            );
        }

        return $options;
    }
}
