<?php

namespace App\ViewModels\Admin\Artists;

final class ArtistSessionOptionViewModel
{
    public function __construct(
        public readonly string $value,
        public readonly string $eventTitle,
        public readonly string $sessionLabel,
        public readonly bool $selected,
    ) {}
}