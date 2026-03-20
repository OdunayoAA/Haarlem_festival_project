<?php

namespace App\Models\Cms;

final class CmsArtistFormOptions
{
    /**
     * @param string[] $artistTypes
     * @param CmsArtistSessionOption[] $sessionOptions
     */
    public function __construct(
        public readonly array $artistTypes,
        public readonly array $sessionOptions,
    ) {}
}