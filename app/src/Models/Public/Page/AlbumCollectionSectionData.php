<?php

namespace App\Models\Public\Page;

use App\Models\Database\Artist\ArtistAlbum;

final class AlbumCollectionSectionData
{
    /**
     * @param ArtistAlbum[] $albums
     */
    public function __construct(public readonly array $albums) {}
}
