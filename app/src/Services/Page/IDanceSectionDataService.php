<?php

namespace App\Services\Page;

use App\Models\Page\ArtistCollectionSectionData;
use App\Models\Page\DanceProgramSectionData;

interface IDanceSectionDataService
{
    public function buildArtists(): ArtistCollectionSectionData;

    public function buildProgram(): DanceProgramSectionData;
}
