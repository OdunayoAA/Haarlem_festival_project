<?php

namespace App\Models\Admin\Jazz;

final class JazzLandingPageInput
{
    public function __construct(
        public readonly JazzLandingHeroInput $hero,
        public readonly JazzLandingAboutInput $about,
        public readonly JazzLandingArtistOverviewInput $artistOverview,
        public readonly JazzLandingPassesInput $passes,
    ) {}
}
