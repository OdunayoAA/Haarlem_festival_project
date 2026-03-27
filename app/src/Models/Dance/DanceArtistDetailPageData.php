<?php

namespace App\Models\Dance;

use App\Models\Artist;
use App\Models\ArtistAlbum;
use App\Models\Page;

final class DanceArtistDetailPageData
{
    /**
     * @param ArtistAlbum[] $albums
     * @param ArtistMedia[] $media
     * @param DanceArtistScheduleItem[] $schedule
     * @param ArtistStat[] $stats
     */
    public function __construct(
        public readonly Artist $artist,
        public readonly Page $page,
        public readonly array $albums,
        public readonly array $media,
        public readonly array $schedule,
        public readonly array $stats,
    ) {}
}
