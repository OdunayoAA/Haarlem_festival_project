<?php

namespace App\Models\Page;

final class HistoryLocationCard
{
    public function __construct(
        public readonly string $title,
        public readonly string $slug,
        public readonly string $subtitle,
        public readonly string $address,
        public readonly string $imageUrl,
        public readonly float $lat,
        public readonly float $lng,
        public readonly int $zoom,
        public readonly bool $hasMap,
    ) {}
}
