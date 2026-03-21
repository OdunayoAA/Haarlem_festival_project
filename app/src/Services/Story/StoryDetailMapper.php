<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\SessionWithLocation;
use App\Models\Story\StoryDetailPageData;
use App\Models\TicketPrice;

final class StoryDetailMapper
{
    /**
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    // Builds the typed Story detail page data from the shared Story event, page, session, price, and image records.
    public function mapPageData(Event $event, Page $page, array $sessions, array $prices, array $images): StoryDetailPageData
    {
        return new StoryDetailPageData(
            event: $event,
            page: $page,
            sessions: $sessions,
            prices: $prices,
            images: $images,
        );
    }
}
