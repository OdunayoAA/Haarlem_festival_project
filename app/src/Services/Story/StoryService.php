<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;
use Exception;
use Throwable;

class StoryService implements IStoryService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?EventService $eventService = null,
        private ?SessionService $sessionService = null,
        private ?TicketService $ticketService = null,
        private ?ImageService $imageService = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->sessionService = $sessionService ?? new SessionService();
        $this->ticketService = $ticketService ?? new TicketService();
        $this->imageService = $imageService ?? new ImageService();
    }

    public function getLandingPage(): ?Page
    {
        try {
            return $this->pageRepository->findBySlug('stories');
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story landing page.', 0, $exception);
        }
    }

    public function getSectionsForPage(int $pageId): array
    {
        try {
            return $this->pageSectionRepository->findByPageId($pageId);
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story page sections.', 0, $exception);
        }
    }

    public function getStoryEvents(): array
    {
        try {
            return $this->eventService->findByType('Stories');
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story events.', 0, $exception);
        }
    }

    public function getEventBySlug(string $slug): ?Event
    {
        try {
            return $this->eventService->findBySlug(trim($slug));
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story event.', 0, $exception);
        }
    }

    public function getPageByEventId(int $eventId): ?Page
    {
        try {
            foreach ($this->pageRepository->findAll() as $page) {
                if (($page->eventId ?? 0) === $eventId) {
                    return $page;
                }
            }

            return null;
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story detail page.', 0, $exception);
        }
    }

    public function getSessionsForEvent(int $eventId): array
    {
        try {
            return $this->sessionService->findByEventIdWithLocation($eventId);
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story sessions.', 0, $exception);
        }
    }

    public function getPricesForEvent(int $eventId): array
    {
        try {
            return $this->ticketService->findPricingByEventId($eventId);
        } catch (Throwable $exception) {
            throw new Exception('Failed to load story prices.', 0, $exception);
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
            throw new Exception('Failed to load story images.', 0, $exception);
        }
    }
}