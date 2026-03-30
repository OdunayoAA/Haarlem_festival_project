<?php

namespace App\Models\Page;

use App\Models\Image;

final class EventGallerySectionData
{
    /**
     * @param Image[] $images
     */
    public function __construct(public readonly array $images) {}
}
