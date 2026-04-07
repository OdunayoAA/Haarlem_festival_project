<?php

namespace App\Services\Page;

use App\Exceptions\NotFoundException;
use App\Mappers\Page\PageEventMetadataSectionMapper;
use App\Models\Event;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Session\ISessionRepository;
use App\Services\Artist\IArtistService;
use App\Services\Event\IEventService;
use App\Services\Ticket\ITicketService;

final class EventMetadataSectionDataService implements IEventMetadataSectionDataService
{
    public function __construct(
        private ISessionRepository $sessionRepository,
        private IHallRepository $hallRepository,
        private ILocationRepository $locationRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private IEventService $eventService,
        private IArtistService $artistService,
        private ITicketService $ticketService,
        private PageEventMetadataSectionMapper $eventMetadataSectionMapper,
    ) {}

    // Loads the event meta section. //
    public function buildEventMeta(int $eventId): \App\Models\Page\EventMetaSectionData
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $hallIds = array_values(array_filter(array_map(fn($session) => $session->hallId, $sessions)));
        $sessionIds = array_map(fn($session) => $session->id, $sessions);

        return $this->eventMetadataSectionMapper->buildEventMeta(
            $this->requireEvent($eventId),
            $sessions,
            $this->hallRepository->findByIds($hallIds),
            $this->locationsById($sessions),
            $this->ticketService->findPricingBySessionIds($sessionIds),
            $this->ticketService->findMinPriceByEventIds([$eventId])[$eventId] ?? null,
        );
    }

    // Loads the event description section. //
    public function buildEventDescription(int $eventId): \App\Models\Page\EventDescriptionSectionData
    {
        return $this->eventMetadataSectionMapper->buildEventDescription(
            $this->requireEvent($eventId),
            $this->artistService->findByEventId($eventId),
        );
    }

    // Loads the festival passes section. //
    public function buildFestivalPasses(int $eventId, ?string $eventType): \App\Models\Page\FestivalPassesSectionData
    {
        return $this->eventMetadataSectionMapper->buildFestivalPasses(
            $this->eventService->findById($eventId),
            $this->festivalPassesForType($eventType),
        );
    }

    // Loads the event required for one detail page. //
    private function requireEvent(int $eventId): Event
    {
        $event = $this->eventService->findById($eventId);

        if ($event !== null) {
            return $event;
        }

        throw new NotFoundException("Event not found: {$eventId}");
    }

    // Loads the locations used by the event sessions. //
    private function locationsById(array $sessions): array
    {
        $locationIds = array_values(array_filter(array_map(
            fn($session): ?int => $session->locationId,
            $sessions,
        )));

        return $this->locationRepository->findByIds(array_values(array_unique($locationIds)));
    }

    // Loads the festival passes for the selected event type. //
    private function festivalPassesForType(?string $eventType): array
    {
        $eventTypeId = match ($eventType) {
            'Jazz' => 1,
            'Yummy' => 2,
            'Dance' => 3,
            'Stories' => 4,
            'History' => 5,
            default => null,
        };

        return $eventTypeId === null
            ? []
            : $this->festivalPassRepository->findVisibleByEventTypeId($eventTypeId);
    }
}
