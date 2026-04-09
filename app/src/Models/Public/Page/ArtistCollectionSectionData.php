<?php

namespace App\Models\Public\Page;

final class ArtistCollectionSectionData
{
    /**
     * @param array<int, mixed> $artists
     */
    public function __construct(public readonly array $artists) {}
}
