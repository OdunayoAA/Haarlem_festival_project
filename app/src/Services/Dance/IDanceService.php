<?php

namespace App\Services\Dance;

use App\Models\Dance\DanceArtistDetailPageData;

interface IDanceService
{
    // Loads the typed public Dance artist detail page data for one artist slug.
    public function getArtistDetailPage(string $slug): DanceArtistDetailPageData;
}
