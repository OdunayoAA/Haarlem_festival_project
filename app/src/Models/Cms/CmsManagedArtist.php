<?php

namespace App\Models\Cms;

use App\Models\Artist;

final class CmsManagedArtist
{
    /**
     * @param string[] $eventTypeNames
     */
    public function __construct(
        public readonly Artist $artist,
        public readonly int $sessionsCount,
        public readonly array $eventTypeNames,
    ) {}
}