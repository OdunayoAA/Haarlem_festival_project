<?php

namespace App\Services\Page;

use App\Models\PageSection;
use App\Models\Page\HistoryLocationsSectionData;
use App\Models\Page\HistoryTicketsSectionData;

interface IHistorySectionDataService
{
    public function buildLocations(): HistoryLocationsSectionData;

    public function buildTickets(PageSection $section): HistoryTicketsSectionData;
}
