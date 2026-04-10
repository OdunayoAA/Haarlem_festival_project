<?php

namespace App\Services\Public\Page;

use App\Mappers\Page\PageAssetPathMapper;
use App\Mappers\Page\PageStoryLandingSectionMapper;
use App\Mappers\Page\PageStoryScheduleSectionMapper;
use App\Models\Database\Content\Image;
use App\Models\Public\Page\StoryEventAggregate;
use App\Models\Public\Page\StoryEventDetailSectionData;
use App\Models\Database\Event\Session;
use App\Models\Database\Event\SessionWithLocation;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Session\ISessionRepository;
use App\Services\Public\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Commerce\Ticket\ITicketService;

final class StorySectionDataService implements IStorySectionDataService
{
    /** @var StoryEventAggregate[]|null */
    private ?array $storyEvents = null;

    public function __construct(
        private IPageRepository $pageRepository,
        private ISessionRepository $sessionRepository,
        private ILocationRepository $locationRepository,
        private IEventService $eventService,
        private ITicketService $ticketService,
        private IImageService $imageService,
        private PageAssetPathMapper $assetPathMapper,
        private PageStoryLandingSectionMapper $landingSectionMapper,
        private PageStoryScheduleSectionMapper $scheduleSectionMapper,
    ) {}

    // Loads the Story landing cards. //
    public function buildLandingCards(): array
    {
        return $this->landingSectionMapper->buildLandingCards($this->storyEvents());
    }

    // Loads the Story schedule groups. //
    public function buildScheduleGroups(): array
    {
        return $this->scheduleSectionMapper->buildScheduleGroups($this->storyEvents());
    }

    // Loads the Story detail section data. //
    public function buildDetailSectionData(int $eventId): StoryEventDetailSectionData
    {
        return new StoryEventDetailSectionData(
            event: $this->eventService->findById($eventId),
            sessions: $this->sessionsForEvent($eventId),
            prices: $this->ticketService->findPricingByEventId($eventId),
            images: $this->imagesForEvent($eventId),
        );
    }

    // Loads the stored Story events used by the public Story sections. //
    private function storyEvents(): array
    {
        if ($this->storyEvents !== null) {
            return $this->storyEvents;
        }

        $this->storyEvents = array_values(array_filter(array_map(
            fn($event): ?StoryEventAggregate => $this->storyEvent($event),
            $this->eventService->findByType('Stories'),
        )));

        return $this->storyEvents;
    }

    // Loads one Story event aggregate for the public page sections. //
    private function storyEvent(object $event): ?StoryEventAggregate
    {
        if (($event->id ?? 0) <= 0) {
            return null;
        }

        $eventId = (int) $event->id;

        return new StoryEventAggregate(
            event: $event,
            page: $this->pageRepository->findPageByEventId($eventId),
            sessions: $this->sessionsForEvent($eventId),
            prices: $this->ticketService->findPricingByEventId($eventId),
            images: $this->imagesForEvent($eventId),
        );
    }

    // Loads the Story sessions with their location names. //
    private function sessionsForEvent(int $eventId): array
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $locations = $this->locationsForSessions($sessions);

        return array_map(
            fn(Session $session): SessionWithLocation => $this->sessionWithLocation($session, $locations),
            $sessions,
        );
    }

    // Loads the public Story images for one event. //
    private function imagesForEvent(int $eventId): array
    {
        return array_map(
            fn(Image $image): Image => $this->normalizedImage($image),
            $this->imageService->findByEventAndTypes($eventId, ['card_image', 'detail_hero', 'gallery_1', 'gallery_2', 'gallery_3']),
        );
    }

    // Loads the session locations keyed by id. //
    private function locationsForSessions(array $sessions): array
    {
        $locationIds = array_values(array_unique(array_map(
            static fn(Session $session): int => (int) $session->locationId,
            $sessions,
        )));

        return $locationIds === [] ? [] : $this->locationRepository->findLocationsByIds($locationIds);
    }

    // Maps one stored session into the public Story session model. //
    private function sessionWithLocation(Session $session, array $locations): SessionWithLocation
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

    // Maps one stored Story image into the public image model. //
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

