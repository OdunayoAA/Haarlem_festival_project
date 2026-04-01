<?php

namespace App\Services\Cms\Artist;

use App\Models\Cms\ArtistFormErrors;
use App\Models\Cms\ArtistFormData;

interface IArtistFormValidator
{
    public function validate(ArtistFormData $form, ?int $artistId = null): ArtistFormErrors;
}

