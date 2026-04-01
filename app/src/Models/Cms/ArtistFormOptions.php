<?php

namespace App\Models\Cms;

final class ArtistFormOptions
{
    /**
     * @param string[] $artistTypes
     */
    public function __construct(public readonly array $artistTypes) {}
}
