<?php

namespace App\Models\Admin\Jazz;

final class JazzLandingArtistOverviewInput
{
    public function __construct(
        public readonly string $introText,
        public readonly string $allFilterLabel,
        public readonly string $thursdayFilterLabel,
        public readonly string $fridayFilterLabel,
        public readonly string $saturdayFilterLabel,
        public readonly string $sundayFilterLabel,
        public readonly string $cardButtonLabel,
    ) {}
}
