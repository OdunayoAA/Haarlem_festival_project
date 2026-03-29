<?php

namespace App\Mappers\Page;

use App\Models\Page\EventTypeCard;
use App\Models\Page\EventTypeCardsSectionData;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageEventCardSectionMapper
{
    // This builds the typed event card collection used by the shared public landing-card sections.
    public function build(string $eventType): EventTypeCardsSectionData
    {
        $events = (new EventService())->findByType($eventType);
        $eventIds = array_values(array_filter(array_map(fn($event) => $event->id, $events)));
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds);
        $images = (new ImageService())->findByEventIdsAndTypes($eventIds, ['card_image']);
        $prices = (new TicketService())->findMinPriceByEventIds($eventIds);

        return new EventTypeCardsSectionData(
            events: array_map(
                fn($event): EventTypeCard => new EventTypeCard(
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
