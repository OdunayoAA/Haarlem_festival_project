<?php

namespace App\Models\Admin\Artist;

final class AdminArtistFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $image = '',
    ) {}

    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->name !== ''
            || $this->type !== ''
            || $this->image !== '';
    }
}
