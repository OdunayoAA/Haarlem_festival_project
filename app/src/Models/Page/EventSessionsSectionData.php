<?php

namespace App\Models\Page;

use App\Models\Image;
use App\Models\SessionWithLocation;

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
