<?php

namespace App\Models\AdminDashboard;

final class AdminDashboardState
{
    public function __construct(
        public readonly int $totalPages,
        public readonly int $landingPagesCount,
        public readonly int $eventPagesCount,
        public readonly int $totalSections,
        public readonly int $totalArtists,
    ) {}
}
