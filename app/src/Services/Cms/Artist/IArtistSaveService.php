<?php

namespace App\Services\Cms\Artist;

use App\Models\Cms\ArtistFormState;

interface IArtistSaveService
{
    public function createArtist(ArtistFormState $state, int $createdBy): int;

    public function updateArtist(ArtistFormState $state): bool;

    public function deleteArtist(int $artistId): bool;
}


