<?php

namespace App\Services\Public\Page;

use App\Mappers\Page\PageDanceSectionMapper;
use App\Models\Database\Event\Event;
use App\Models\Public\Page\ArtistCollectionSectionData;
use App\Models\Public\Page\DanceProgramSectionData;
use App\Repositories\Location\ILocationRepository;
use App\Services\Public\Artist\IArtistService;
use App\Services\Public\Event\IEventService;
use App\Services\Session\ISessionService;

final class DanceSectionDataService implements IDanceSectionDataService
{
    public function __construct(
        private IArtistService $artistService,
        private IEventService $eventService,
        private ISessionService $sessionService,
        private ILocationRepository $locationRepository,
        private PageDanceSectionMapper $danceSectionMapper,
    ) {}

    // Loads the Dance artist section. //
    public function buildArtists(): ArtistCollectionSectionData
    {
        return $this->danceSectionMapper->buildArtists(
            $this->artistService->findForDanceCms(),
        );
    }

    // Loads the Dance program section. //
    public function buildProgram(): DanceProgramSectionData
    {
        $events = $this->eventService->findByType('Dance');
        $eventIds = $this->eventIds($events);
        $sessions = $this->sessionService->findGroupedByEventIds($eventIds, 50);

        return $this->danceSectionMapper->buildProgram(
            $events,
            $sessions,
            $this->artistService->findByEventIdsGrouped($eventIds),
            $this->findLocations($events, $sessions),
        );
    }

    // Collects the live Dance event ids. //
    private function eventIds(array $events): array
    {
        return array_values(array_filter(array_map(
            static fn(Event $event): ?int => $event->id,
            $events,
        )));
    }

    // Loads the venue rows used by the Dance program cards. //
    private function findLocations(array $events, array $sessions): array
    {
        $locationIds = [];

        foreach ($events as $event) {
            $firstSession = ($sessions[$event->id] ?? [])[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        return $this->locationRepository->findLocationsByIds(array_values(array_unique($locationIds)));
    }
}

