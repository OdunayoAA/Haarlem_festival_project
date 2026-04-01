<?php

namespace App\Services\Page;

use App\Models\Page\AlbumCollectionSectionData;
use App\Models\Page\JazzArtistOverviewSectionData;

interface IJazzSectionDataService
{
    public function buildArtistOverview(?string $eventType): JazzArtistOverviewSectionData;

    public function buildAlbumHighlights(int $eventId): AlbumCollectionSectionData;
}
