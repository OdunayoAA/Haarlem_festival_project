<?php

namespace App\Models\Admin\Artist;

use App\Models\Database\Artist\Artist;

final class AdminArtistSummary
{
    public function __construct(
        public readonly Artist $artist,
        public readonly int $sessionsCount,
        public readonly ?int $pageId,
        public readonly int $sectionsCount,
    ) {}
}
