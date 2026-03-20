<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Ticket\TicketService;
use RuntimeException;
use Throwable;

class StoryService implements IStoryService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ILocationRepository $locationRepository = null,
        private ?EventService $eventService = null,
        private ?TicketService $ticketService = null,
        private ?ImageService $imageService = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->sessionRepository = $sessionRepository ?? new SessionRepository();
        $this->locationRepository = $locationRepository ?? new LocationRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->ticketService = $ticketService ?? new TicketService();
        $this->imageService = $imageService ?? new ImageService();
    }

    public function getLandingPage(): ?Page
    {
        try {
            return $this->pageRepository->findBySlug('stories');
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story landing page.', 0, $exception);
        }
    }

    public function getLandingPageWithSections(): ?Page
    {
        $page = $this->getLandingPage();

        if ($page !== null && $page->id !== null) {
            $page->sections = $this->getSectionsForPage($page->id);
        }

        return $page;
    }

    public function getSectionsForPage(int $pageId): array
    {
        try {
            return $this->pageSectionRepository->findByPageId($pageId);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story page sections.', 0, $exception);
        }
    }

    public function getStoryEvents(): array
    {
        try {
            return $this->eventService->findByType('Stories');
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story events.', 0, $exception);
        }
    }

    public function getEventBySlug(string $slug): ?Event
    {
        try {
            return $this->eventService->findBySlug(trim($slug));
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story event.', 0, $exception);
        }
    }

    public function getPageByEventId(int $eventId): ?Page
    {
        try {
            $page = $this->pageRepository->findByEventId($eventId);

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->getSectionsForPage($page->id);
            }

            return $page;
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story detail page.', 0, $exception);
        }
    }

    public function getPageBySlug(string $slug): ?Page
    {
        try {
            $page = $this->pageRepository->findBySlug(trim($slug));

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->getSectionsForPage($page->id);
            }

            return $page;
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story page.', 0, $exception);
        }
    }

    public function getSessionsForEvent(int $eventId): array
    {
        try {
            $sessions = $this->sessionRepository->findByEventId($eventId);
            $locationIds = array_values(array_unique(array_map(
                static fn(Session $session): int => $session->locationId,
                $sessions
            )));
            $locations = $this->locationRepository->findByIds($locationIds);

            return array_map(
                static function (Session $session) use ($locations): SessionWithLocation {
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
                },
                $sessions
            );
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story sessions.', 0, $exception);
        }
    }

    public function getPricesForEvent(int $eventId): array
    {
        try {
            return $this->ticketService->findPricingByEventId($eventId);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story prices.', 0, $exception);
        }
    }

    public function getImagesForEvent(int $eventId): array
    {
        try {
            return $this->imageService->findByEventAndTypes($eventId, [
                'card_image',
                'detail_hero',
                'gallery_1',
                'gallery_2',
                'gallery_3',
            ]);
        } catch (Throwable $exception) {
            throw new RuntimeException('Failed to load story images.', 0, $exception);
        }
    }
}
