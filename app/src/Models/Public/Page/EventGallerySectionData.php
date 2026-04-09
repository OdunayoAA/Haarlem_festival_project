<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Image;

final class EventGallerySectionData
{
    /**
     * @param Image[] $images
     */
    public function __construct(public readonly array $images) {}
}
