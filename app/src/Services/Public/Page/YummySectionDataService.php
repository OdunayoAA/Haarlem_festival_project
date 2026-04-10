<?php

namespace App\Services\Public\Page;

use App\Mappers\Page\PageYummySectionMapper;
use App\Models\Database\Event\Event;
use App\Models\Public\Page\YummyRestaurantCardsSectionData;
use App\Repositories\Location\ILocationRepository;
use App\Services\Public\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Session\ISessionService;
use App\Services\Commerce\Ticket\ITicketService;

final class YummySectionDataService implements IYummySectionDataService
{
    public function __construct(
        private IEventService $eventService,
        private IImageService $imageService,
        private ISessionService $sessionService,
        private ITicketService $ticketService,
        private ILocationRepository $locationRepository,
        private PageYummySectionMapper $yummySectionMapper,
    ) {}

    // Loads the Yummy restaurant cards. //
    public function buildRestaurantCards(): YummyRestaurantCardsSectionData
    {
        $events = $this->eventService->findByType('Yummy');
        $eventIds = $this->eventIds($events);
        $sessions = $this->sessionService->findGroupedByEventIds($eventIds, 3);

        return $this->yummySectionMapper->buildRestaurantCards(
            $events,
            $this->heroesByEvent($events),
            $this->findLocationsByEvent($sessions),
            $sessions,
            $this->ticketService->findRegularPriceRangeByEventIds($eventIds),
            $this->imageService->findByEventIdsAndTypes($eventIds, ['card_image', 'hero_section_bg']),
        );
    }

    // Collects the live Yummy event ids. //
    private function eventIds(array $events): array
    {
        return array_values(array_filter(array_map(
            static fn(Event $event): ?int => $event->id,
            $events,
        )));
    }

    // Loads the Yummy hero rows keyed by event id. //
    private function heroesByEvent(array $events): array
    {
        $heroes = [];

        foreach ($events as $event) {
            if (($event->id ?? 0) > 0) {
                $heroes[(int) $event->id] = $this->eventService->getHero((int) $event->id);
            }
        }

        return $heroes;
    }

    // Loads the first Yummy location for each event. //
    private function findLocationsByEvent(array $sessions): array
    {
        $eventLocations = [];
        $locationIds = [];

        foreach ($sessions as $eventId => $eventSessions) {
            $firstSession = $eventSessions[0] ?? null;

            if (($firstSession?->locationId ?? 0) <= 0) {
                continue;
            }

            $eventLocations[$eventId] = (int) $firstSession->locationId;
            $locationIds[] = (int) $firstSession->locationId;
        }

        $locations = $this->locationRepository->findLocationsByIds(array_values(array_unique($locationIds)));

        return array_map(
            static fn(int $locationId) => $locations[$locationId] ?? null,
            $eventLocations,
        );
    }
}

