<?php

namespace App\Models\Admin\Dance;

final class DanceLandingPassesInput
{
    /**
     * @param DanceFestivalPassInput[] $items
     */
    public function __construct(
        public readonly string $title,
        public readonly string $introText,
        public readonly string $emptyText,
        public readonly array $items,
    ) {}
}
