<?php

namespace App\Models\Public\Page;

/**
 * One History venue card rendered on the landing stroll section and shown as a marker on the locations map.
 */
final class HistoryLocationCard
{
    public function __construct(
        public readonly string $title,
        public readonly string $slug,
        public readonly string $subtitle,
        public readonly string $address,
        public readonly string $displayAddress,
        public readonly string $viewUrl,
        public readonly string $imageUrl,
        public readonly float  $lat,
        public readonly float  $lng,
        public readonly int    $zoom,
        public readonly bool   $hasMap,
    ) {}
}
