<?php

namespace App\Services\Public\Page;

use App\Enum\SectionType;
use App\Mappers\Page\PageHomeSectionMapper;
use App\Models\Database\Event\Event;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Session\ISessionRepository;
use App\Services\Public\Event\IEventService;

final class HomeSectionDataService implements IHomeSectionDataService
{
    public function __construct(
        private IEventService $eventService,
        private ISessionRepository $sessionRepository,
        private ILocationRepository $locationRepository,
        private PageHomeSectionMapper $homeSectionMapper,
    ) {}

    // Loads the shared homepage section data. //
    public function build(SectionType $type): ?object
    {
        $events = $this->eventService->findAll();
        $sessions = $this->sessionRepository->findByEventIds($this->eventIds($events));

        return match ($type) {
            SectionType::AboutSection => $this->homeSectionMapper->buildStats($events, $sessions),
            SectionType::Locations => $this->homeSectionMapper->buildLocations($events, $sessions, $this->locationRepository->findAllLocations()),
            default => null,
        };
    }

    // Collects the live homepage event ids. //
    private function eventIds(array $events): array
    {
        return array_values(array_filter(array_map(
            static fn(Event $event): ?int => $event->id,
            $events,
        )));
    }
}

