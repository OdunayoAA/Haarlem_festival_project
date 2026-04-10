<?php

namespace App\ViewModels\Admin\Cuisines;

use App\Models\Admin\Cms\CmsCuisineFormErrors;
use App\Models\Admin\Cms\CmsCuisineFormInput;

final class CuisineFormViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $name,
        public readonly string $formError,
        public readonly string $nameError,
    ) {}

    // Builds the create-cuisine viewmodel from the typed CMS cuisine form state. //
    public static function forCreate(CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Cuisine',
            formAction: '/admin/cuisines/store',
            input: $input,
            errors: $errors,
        );
    }

    // Builds the edit-cuisine viewmodel from the typed CMS cuisine form state. //
    public static function forEdit(int $id, CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Cuisine ' . $id,
            formAction: '/admin/cuisines/' . $id . '/update',
            input: $input,
            errors: $errors,
        );
    }

    // Builds the shared cuisine form payload used by create and edit. //
    private static function build(?int $id, string $heading, string $formAction, CmsCuisineFormInput $input, CmsCuisineFormErrors $errors): self
    {
        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            name: $input->name,
            formError: $errors->form,
            nameError: $errors->name,
        );
    }
}
