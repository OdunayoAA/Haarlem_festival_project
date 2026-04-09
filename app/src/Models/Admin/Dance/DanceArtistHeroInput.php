<?php

namespace App\Models\Admin\Dance;

final class DanceArtistHeroInput
{
    public function __construct(
        public readonly string $topSongsHeading,
        public readonly string $topAlbumsHeading,
        public readonly string $scheduleButtonLabel,
        public readonly string $introText,
    ) {}
}
