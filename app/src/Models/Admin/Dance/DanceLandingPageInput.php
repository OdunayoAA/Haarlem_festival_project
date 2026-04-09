<?php

namespace App\Models\Admin\Dance;

final class DanceLandingPageInput
{
    public function __construct(
        public readonly DanceLandingHeroInput $hero,
        public readonly DanceLandingAboutInput $about,
        public readonly DanceLandingArtistsInput $artists,
        public readonly DanceLandingProgramInput $program,
        public readonly DanceLandingPassesInput $passes,
    ) {}
}
