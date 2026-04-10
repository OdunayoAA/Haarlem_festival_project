<?php

namespace App\Services\Public\Page;

use App\Mappers\Page\PageEventCardSectionMapper;
use App\Models\Database\Event\Event;
use App\Models\Public\Page\EventTypeCardsSectionData;
use App\Services\Public\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Session\ISessionService;
use App\Services\Commerce\Ticket\ITicketService;

final class EventCardSectionDataService implements IEventCardSectionDataService
{
    public function __construct(
        private IEventService $eventService,
        private ISessionService $sessionService,
        private IImageService $imageService,
        private ITicketService $ticketService,
        private PageEventCardSectionMapper $eventCardSectionMapper,
    ) {}

    // Loads one public event-card section. //
    public function build(string $eventType): EventTypeCardsSectionData
    {
        $events = $this->eventService->findByType($eventType);
        $eventIds = $this->eventIds($events);

        return $this->eventCardSectionMapper->build(
            $events,
            $this->sessionService->findGroupedByEventIds($eventIds),
            $this->imageService->findByEventIdsAndTypes($eventIds, ['card_image']),
            $this->ticketService->findMinPriceByEventIds($eventIds),
        );
    }

    // Collects the live event-card event ids. //
    private function eventIds(array $events): array
    {
        return array_values(array_filter(array_map(
            static fn(Event $event): ?int => $event->id,
            $events,
        )));
    }
}
