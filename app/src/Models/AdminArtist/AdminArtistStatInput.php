<?php

namespace App\Models\AdminArtist;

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
