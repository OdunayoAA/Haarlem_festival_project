<?php

namespace App\Models\Page;

final class ArtistCollectionSectionData
{
    /**
     * @param array<int, mixed> $artists
     */
    public function __construct(public readonly array $artists) {}
}
