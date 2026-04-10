<?php

namespace App\Repositories\Artist;

use App\Models\Public\Dance\ArtistMedia;

interface IArtistMediaRepository
{
    /**
     * @param int $artistId
     * @return ArtistMedia[]
     */
    // Loads every stored media row for one artist detail page. //
    public function findByArtistId(int $artistId): array;

    /**
     * @param int $artistId
     * @param ArtistMedia[] $mediaItems
     * @return void
     */
    // Replaces the stored media rows for one artist with the submitted detail media slots. //
    public function replaceForArtist(int $artistId, array $mediaItems): void;
}
