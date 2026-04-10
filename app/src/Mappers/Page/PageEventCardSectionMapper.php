<?php

namespace App\Mappers\Page;

use App\Models\Database\Event\Event;
use App\Models\Public\Page\EventTypeCard;
use App\Models\Public\Page\EventTypeCardsSectionData;

final class PageEventCardSectionMapper
{
    // Builds the public event-card section. //
    public function build(array $events, array $sessions, array $images, array $prices): EventTypeCardsSectionData
    {
        return new EventTypeCardsSectionData(
            events: array_map(
                fn(Event $event): EventTypeCard => new EventTypeCard(
                    id: (int) $event->id,
                    title: trim((string) $event->title),
                    slug: trim((string) $event->slug),
                    card_image: ($images[$event->id] ?? [])[0] ?? null,
                    sessions: $sessions[$event->id] ?? [],
                    min_price: $prices[$event->id] ?? null,
                ),
                $events,
            ),
        );
    }
}
