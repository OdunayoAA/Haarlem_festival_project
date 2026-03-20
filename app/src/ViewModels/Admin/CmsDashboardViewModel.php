<?php

namespace App\ViewModels\Admin;

final class CmsDashboardViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param AdminSelectOptionViewModel[] $sectionTypeOptions
     * @param CmsDashboardPageCardViewModel[] $landingPages
     * @param CmsDashboardPageCardViewModel[] $eventPages
     */
    public function __construct(
        public readonly array $eventTypeOptions,
        public readonly array $sectionTypeOptions,
        public readonly array $landingPages,
        public readonly array $eventPages,
        public readonly int $totalPages,
        public readonly int $landingPagesCount,
        public readonly int $eventPagesCount,
        public readonly int $totalSections,
        public readonly int $totalArtists,
        public readonly string $selectedEventType,
        public readonly string $selectedSectionType,
        public readonly string $title = 'CMS Dashboard - Haarlem Festival',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}
}
