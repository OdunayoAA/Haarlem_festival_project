<?php

namespace App\Models\Cms;

final class CmsArtistFormOptions
{
    /**
     * @param string[] $artistTypes
     */
    public function __construct(
        public readonly array $artistTypes,
    ) {}
}
