<?php

namespace App\Services\Public\Page;

use App\Mappers\Page\PageJazzSectionMapper;
use App\Models\Database\Event\Event;
use App\Models\Public\Page\AlbumCollectionSectionData;
use App\Models\Public\Page\JazzArtistOverviewSectionData;
use App\Services\Public\Artist\IArtistService;
use App\Services\Public\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Session\ISessionService;
use App\Services\Commerce\Ticket\ITicketService;

final class JazzSectionDataService implements IJazzSectionDataService
{
    public function __construct(
        private IEventService $eventService,
        private ISessionService $sessionService,
        private IImageService $imageService,
        private IArtistService $artistService,
        private ITicketService $ticketService,
        private PageJazzSectionMapper $jazzSectionMapper,
    ) {}

    // Loads the Jazz artist overview cards. //
    public function buildArtistOverview(?string $eventType): JazzArtistOverviewSectionData
    {
        $events = $this->eventService->findByType($eventType ?? 'Jazz');
        $eventIds = $this->eventIds($events);

        return $this->jazzSectionMapper->buildArtistOverview(
            $events,
            $this->imageService->findByEventIdsAndTypes($eventIds, ['card_image']),
            $this->sessionService->findGroupedByEventIds($eventIds),
            $this->artistService->findByEventIdsGrouped($eventIds),
            $this->ticketService->findMinPriceByEventIds($eventIds),
        );
    }

    // Loads the Jazz album highlights. //
    public function buildAlbumHighlights(int $eventId): AlbumCollectionSectionData
    {
        return $this->jazzSectionMapper->buildAlbumHighlights(
            $this->artistService->findAlbumsByEventId($eventId),
        );
    }

    // Collects the live Jazz event ids. //
    private function eventIds(array $events): array
    {
        return array_values(array_filter(array_map(
            static fn(Event $event): ?int => $event->id,
            $events,
        )));
    }
}
