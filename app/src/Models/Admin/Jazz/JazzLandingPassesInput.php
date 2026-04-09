<?php

namespace App\Models\Admin\Jazz;

final class JazzLandingPassesInput
{
    /**
     * @param JazzFestivalPassInput[] $items
     */
    public function __construct(
        public readonly string $title,
        public readonly string $introText,
        public readonly string $emptyText,
        public readonly array $items,
    ) {}
}
