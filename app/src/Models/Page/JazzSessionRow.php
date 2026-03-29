<?php

namespace App\Models\Page;

final class JazzSessionRow
{
    public function __construct(
        public readonly string $dateLabel,
        public readonly string $timeLabel,
    ) {}
}
