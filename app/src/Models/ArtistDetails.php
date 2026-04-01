<?php

namespace App\Models;

use App\Models\Dance\ArtistMedia;
use App\Models\Dance\ArtistStat;
use App\Models\Dance\DanceArtistScheduleItem;

final class ArtistDetails
{
    /**
     * @param ArtistAlbum[] $albums
     * @param ArtistMedia[] $media
     * @param DanceArtistScheduleItem[] $schedule
     * @param ArtistStat[] $stats
     */
    public function __construct(
        public readonly Artist $artist,
        public readonly array $albums,
        public readonly array $media,
        public readonly array $schedule,
        public readonly array $stats,
    ) {}
}
