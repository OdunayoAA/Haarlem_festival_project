<?php

namespace App\ViewModels\Admin\Locations;

use App\Models\Admin\Cms\CmsLocationFormErrors;
use App\Models\Admin\Cms\CmsLocationFormInput;

final class LocationFormViewModel
{
    public function __construct(
        public readonly ?int    $id,
        public readonly string  $heading,
        public readonly string  $formAction,
        public readonly string  $name,
        public readonly string  $address,
        public readonly string  $city,
        public readonly string  $lat,
        public readonly string  $lng,
        public readonly string  $formError,
        public readonly string  $nameError,
    ) {}

    // Builds the create-location viewmodel from the typed CMS location form state. //
    public static function forCreate(CmsLocationFormInput $input, CmsLocationFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Location',
            formAction: '/admin/locations/store',
            input: $input,
            errors: $errors,
        );
    }

    // Builds the edit-location viewmodel from the typed CMS location form state. //
    public static function forEdit(int $id, CmsLocationFormInput $input, CmsLocationFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Location ' . $id,
            formAction: '/admin/locations/' . $id . '/update',
            input: $input,
            errors: $errors,
        );
    }

    // Builds the shared location form payload used by create and edit. //
    private static function build(?int $id, string $heading, string $formAction, CmsLocationFormInput $input, CmsLocationFormErrors $errors): self
    {
        return new self(
            id:         $id,
            heading:    $heading,
            formAction: $formAction,
            name:       $input->name,
            address:    $input->address,
            city:       $input->city,
            lat:        $input->lat  ?? '',
            lng:        $input->lng  ?? '',
            formError:  $errors->form,
            nameError:  $errors->name,
        );
    }
}
