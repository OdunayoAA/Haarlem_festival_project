<?php

namespace App\ViewModels\Admin;

use App\Models\Admin\Dashboard\AdminDashboardState;

final class CmsDashboardViewModel
{
    public function __construct(
        public readonly int $totalPages,
        public readonly int $landingPagesCount,
        public readonly int $eventPagesCount,
        public readonly int $totalSections,
        public readonly int $totalArtists,
        public readonly string $title = 'CMS Dashboard - Haarlem Festival',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    // Builds the dashboard viewmodel from the new DB-backed dashboard state. //
    public static function fromState(AdminDashboardState $state): self
    {
        return new self(
            totalPages: $state->totalPages,
            landingPagesCount: $state->landingPagesCount,
            eventPagesCount: $state->eventPagesCount,
            totalSections: $state->totalSections,
            totalArtists: $state->totalArtists,
        );
    }
}
