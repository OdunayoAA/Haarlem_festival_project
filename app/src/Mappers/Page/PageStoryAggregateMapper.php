<?php

namespace App\Mappers\Page;

use App\Models\Image;
use App\Models\Session;
use App\Models\SessionWithLocation;
use App\Models\Page\StoryEventAggregate;
use App\Models\Page\StoryEventDetailSectionData;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Ticket\TicketService;

final class PageStoryAggregateMapper
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ILocationRepository $locationRepository = null,
        private ?EventService $eventService = null,
        private ?TicketService $ticketService = null,
        private ?ImageService $imageService = null,
        private ?PageAssetPathMapper $assetPathMapper = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->sessionRepository = $sessionRepository ?? new SessionRepository();
        $this->locationRepository = $locationRepository ?? new LocationRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->ticketService = $ticketService ?? new TicketService();
        $this->imageService = $imageService ?? new ImageService();
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This loads the full Story event aggregates used by the shared story landing and schedule mappers.
    public function buildAggregates(): array
    {
        $aggregates = [];

        foreach ($this->eventService->findByType('Stories') as $event) {
            if (($event->id ?? 0) <= 0) {
                continue;
            }

            $aggregates[] = new StoryEventAggregate(
                event: $event,
                page: $this->pageRepository->findByEventId((int) $event->id),
                sessions: $this->sessionsForEvent((int) $event->id),
                prices: $this->ticketService->findPricingByEventId((int) $event->id),
                images: $this->imagesForEvent((int) $event->id),
            );
        }

        return $aggregates;
    }

    // This builds the typed Story detail section data used by the shared story detail media schedule view.
    public function buildDetailSectionData(int $eventId): StoryEventDetailSectionData
    {
        return new StoryEventDetailSectionData(
            event: $this->eventService->findById($eventId),
            sessions: $this->sessionsForEvent($eventId),
            prices: $this->ticketService->findPricingByEventId($eventId),
            images: $this->imagesForEvent($eventId),
        );
    }

    // This loads Story sessions and maps them into the shared SessionWithLocation model.
    private function sessionsForEvent(int $eventId): array
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $locationIds = array_values(array_unique(array_map(static fn(Session $session): int => (int) $session->locationId, $sessions)));
        $locations = $locationIds === [] ? [] : $this->locationRepository->findByIds($locationIds);

        return array_map(fn(Session $session): SessionWithLocation => $this->mapSession($session, $locations), $sessions);
    }

    // This loads the Story image set and uses PageAssetPathMapper for the normalized public image paths.
    private function imagesForEvent(int $eventId): array
    {
        $images = $this->imageService->findByEventAndTypes($eventId, [
            'card_image',
            'detail_hero',
            'gallery_1',
            'gallery_2',
            'gallery_3',
        ]);

        return array_map(fn(Image $image): Image => $this->normalizedImage($image), $images);
    }

    // This maps one raw Story session and its live location into the shared SessionWithLocation model.
    private function mapSession(Session $session, array $locations): SessionWithLocation
    {
        $location = $locations[$session->locationId] ?? null;

        return new SessionWithLocation(
            id: $session->id,
            eventId: $session->eventId,
            sessionDate: $session->sessionDate,
            startTime: $session->startTime,
            endTime: $session->endTime,
            language: $session->language,
            totalSeats: $session->totalSeats,
            availableSeats: $session->availableSeats,
            remarks: $session->remarks,
            locationName: $location?->name ?? '',
            locationAddress: $location?->address ?? '',
            locationCity: $location?->city ?? '',
        );
    }

    // This clones one stored Story image row while keeping only the normalized public image path needed by the frontend.
    private function normalizedImage(Image $image): Image
    {
        return new Image(
            id: $image->id,
            eventId: $image->eventId,
            fileName: $this->assetPathMapper->normalizeStoredImagePath($image->fileName),
            imageType: $image->imageType,
            altText: $image->altText,
            sortOrder: $image->sortOrder,
        );
    }
}
