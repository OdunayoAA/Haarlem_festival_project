<?php

namespace App\Repositories\Artist;

use App\Models\Public\Dance\ArtistMedia;

interface IArtistMediaRepository
{
    /**
     * Loads every stored media row for one artist detail page.
     *
     * @param int $artistId
     * @return ArtistMedia[]
     */
    public function findByArtistId(int $artistId): array;

    /**
     * Replaces the stored media rows for one artist with the submitted detail media slots.
     *
     * @param int $artistId
     * @param ArtistMedia[] $mediaItems
     * @return void
     */
    public function replaceForArtist(int $artistId, array $mediaItems): void;
}
