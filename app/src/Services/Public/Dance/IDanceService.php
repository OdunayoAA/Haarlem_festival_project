<?php

namespace App\Services\Public\Dance;

use App\Models\Public\Dance\DanceArtistDetailPageData;

interface IDanceService
{
    // Loads the typed public Dance artist detail page data for one artist slug. //
    public function getArtistDetailPage(string $slug): DanceArtistDetailPageData;
}
