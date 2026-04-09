<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\ArtistCollectionSectionData;
use App\Models\Public\Page\DanceProgramSectionData;

interface IDanceSectionDataService
{
    public function buildArtists(): ArtistCollectionSectionData;

    public function buildProgram(): DanceProgramSectionData;
}
