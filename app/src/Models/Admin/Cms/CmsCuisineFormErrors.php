<?php

namespace App\Models\Admin\Cms;

final class CmsCuisineFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $name = '',
    ) {}

    // Creates the empty cuisine error bag used by the admin CMS screens. //
    public static function empty(): self
    {
        return new self();
    }

    // Reports whether the cuisine form contains any validation errors. //
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->name !== '';
    }
}
