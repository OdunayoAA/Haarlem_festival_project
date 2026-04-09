<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\AlbumCollectionSectionData;
use App\Models\Public\Page\JazzArtistOverviewSectionData;

interface IJazzSectionDataService
{
    public function buildArtistOverview(?string $eventType): JazzArtistOverviewSectionData;

    public function buildAlbumHighlights(int $eventId): AlbumCollectionSectionData;
}
