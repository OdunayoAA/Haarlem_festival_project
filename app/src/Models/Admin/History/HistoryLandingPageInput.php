<?php

namespace App\Models\Admin\History;

final class HistoryLandingPageInput
{
    public function __construct(
        public readonly HistoryLandingHeroInput $hero,
        public readonly HistoryLandingAboutInput $about,
        public readonly HistoryLandingExploreInput $explore,
        public readonly HistoryLandingStrollInput $stroll,
        public readonly HistoryLandingLocationsInput $locations,
        public readonly HistoryLandingTicketsInput $tickets,
    ) {}
}
