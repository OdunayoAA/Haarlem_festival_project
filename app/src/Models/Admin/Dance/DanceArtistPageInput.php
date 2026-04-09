<?php

namespace App\Models\Admin\Dance;

final class DanceArtistPageInput
{
    public function __construct(
        public readonly DanceArtistHeroInput $hero,
        public readonly DanceArtistTracksInput $tracks,
        public readonly DanceArtistCareerInput $career,
        public readonly DanceArtistScheduleInput $schedule,
        public readonly DanceArtistGalleryInput $gallery,
        public readonly DanceArtistPlatformsInput $platforms,
    ) {}
}
