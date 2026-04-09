<?php

namespace App\Services\Public\Page;

use App\Models\Database\Content\PageSection;
use App\Models\Public\Page\HistoryLocationsSectionData;
use App\Models\Public\Page\HistoryTicketsSectionData;

interface IHistorySectionDataService
{
    public function buildLocations(): HistoryLocationsSectionData;

    public function buildTickets(PageSection $section): HistoryTicketsSectionData;
}
