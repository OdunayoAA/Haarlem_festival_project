<?php

namespace App\Models\Admin\Artist;

final class AdminArtistStatInput
{
    public function __construct(
        public readonly int $id,
        public readonly string $statKey,
        public readonly string $statValue,
        public readonly string $statLabel,
        public readonly int $sortOrder,
    ) {}
}
