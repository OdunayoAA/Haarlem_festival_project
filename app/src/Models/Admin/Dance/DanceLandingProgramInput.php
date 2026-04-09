<?php

namespace App\Models\Admin\Dance;

final class DanceLandingProgramInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $allDaysLabel,
        public readonly string $fridayLabel,
        public readonly string $saturdayLabel,
        public readonly string $sundayLabel,
        public readonly string $viewArtistLabel,
        public readonly string $addToCartLabel,
        public readonly string $artistPopupTitle,
    ) {}
}
