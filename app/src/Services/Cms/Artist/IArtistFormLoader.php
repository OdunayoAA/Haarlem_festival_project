<?php

namespace App\Services\Cms\Artist;

use App\Models\Cms\ArtistFormState;
use App\Models\Cms\ArtistFormOptions;
use App\Models\Cms\ManagedArtist;

interface IArtistFormLoader
{
    /**
     * @return ManagedArtist[]
     */
    public function getManagedArtists(): array;

    public function getArtistFormOptions(): ArtistFormOptions;

    public function getCreateFormState(): ArtistFormState;

    public function getEditFormState(int $artistId): ArtistFormState;

    public function getSubmittedCreateFormState(array $request, array $files): ArtistFormState;

    public function getSubmittedEditFormState(int $artistId, array $request, array $files): ArtistFormState;
}


