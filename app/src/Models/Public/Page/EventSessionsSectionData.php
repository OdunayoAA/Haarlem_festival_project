<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Image;
use App\Models\Database\Event\SessionWithLocation;

final class EventSessionsSectionData
{
    /**
     * @param SessionWithLocation[] $sessions
     */
    public function __construct(
        public readonly array $sessions,
        public readonly ?Image $image,
    ) {}
}
