<?php

namespace App\Models\Admin\History;

final class HistoryLandingStrollInput
{
    public function __construct(
        public readonly string $heading,
        public readonly string $subtitle,
    ) {}
}
