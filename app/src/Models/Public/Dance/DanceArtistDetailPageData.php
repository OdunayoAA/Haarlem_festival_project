<?php

namespace App\Models\Public\Dance;

use App\Models\Database\Artist\Artist;
use App\Models\Database\Artist\ArtistAlbum;
use App\Models\Database\Content\Page;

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
