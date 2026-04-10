<?php

namespace App\Models\Admin\Cms;

final class CmsLocationFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $name = '',
    ) {}

    // Creates the empty location error bag used by the admin CMS screens. //
    public static function empty(): self
    {
        return new self();
    }

    // Reports whether the location form contains any validation errors. //
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->name !== '';
    }
}
