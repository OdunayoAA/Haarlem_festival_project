<?php

namespace App\Models\Admin\Cms;

final class CmsHallFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $locationId = '',
        public readonly string $name = '',
        public readonly string $capacity = '',
    ) {}

    // Creates the empty hall error bag used by the admin CMS screens. //
    public static function empty(): self
    {
        return new self();
    }

    // Reports whether the hall form contains any validation errors. //
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->locationId !== ''
            || $this->name !== ''
            || $this->capacity !== '';
    }
}
