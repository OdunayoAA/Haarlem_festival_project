<?php

namespace App\Models\Admin\Dance;

final class DanceLandingPassesInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $introText,
        public readonly string $emptyText,
    ) {}
}
