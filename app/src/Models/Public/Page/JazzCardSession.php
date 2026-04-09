<?php

namespace App\Models\Public\Page;

final class JazzCardSession
{
    public function __construct(
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
    ) {}
}
