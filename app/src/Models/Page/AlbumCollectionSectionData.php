<?php

namespace App\Models\Page;

use App\Models\ArtistAlbum;

final class AlbumCollectionSectionData
{
    /**
     * @param ArtistAlbum[] $albums
     */
    public function __construct(public readonly array $albums) {}
}
