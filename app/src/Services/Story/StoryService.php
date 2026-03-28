<?php

namespace App\Services\Story;

use App\Exceptions\PageNotFoundException;
use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\SessionWithLocation;
use App\Models\Story\StoryDetailPageData;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingPageData;
use App\Models\Story\StoryScheduleDayGroup;
use App\Models\Story\StorySchedulePageData;
use App\Models\TicketPrice;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Ticket\TicketService;

class StoryService implements IStoryService
{
    public function __construct(
        ?IPageRepository $pageRepository = null,
        ?IPageSectionRepository $pageSectionRepository = null,
        ?ISessionRepository $sessionRepository = null,
        ?ILocationRepository $locationRepository = null,
        ?EventService $eventService = null,
        ?TicketService $ticketService = null,
        ?ImageService $imageService = null,
        private ?StoryDataLoader $storyDataLoader = null,
        private ?StoryAggregateLoader $storyAggregateLoader = null,
        private ?StoryLandingMapper $storyLandingMapper = null,
        private ?StoryScheduleMapper $storyScheduleMapper = null,
        private ?StoryDetailMapper $storyDetailMapper = null,
    ) {
        $this->storyDataLoader = $storyDataLoader ?? new StoryDataLoader(
            pageRepository: $pageRepository,
            pageSectionRepository: $pageSectionRepository,
            sessionRepository: $sessionRepository,
            locationRepository: $locationRepository,
            eventService: $eventService,
            ticketService: $ticketService,
            imageService: $imageService,
        );
        $this->storyAggregateLoader = $storyAggregateLoader ?? new StoryAggregateLoader($this->storyDataLoader);
        $this->storyLandingMapper = $storyLandingMapper ?? new StoryLandingMapper();
        $this->storyScheduleMapper = $storyScheduleMapper ?? new StoryScheduleMapper();
        $this->storyDetailMapper = $storyDetailMapper ?? new StoryDetailMapper();
    }

    // Loads the Stories landing page through the StoryDataLoader shared data reader.
    public function getLandingPage(): ?Page
    {
        return $this->storyDataLoader->getLandingPage();
    }

    // Loads the Stories landing page with sections through the StoryDataLoader shared data reader.
    public function getLandingPageWithSections(): ?Page
    {
        return $this->storyDataLoader->getLandingPageWithSections();
    }

    // Loads the shared CMS sections for one Story page through the StoryDataLoader shared data reader.
    public function getSectionsForPage(int $pageId): array
    {
        return $this->storyDataLoader->getSectionsForPage($pageId);
    }

    // Loads all Story events through the StoryDataLoader shared data reader.
    public function getStoryEvents(): array
    {
        return $this->storyDataLoader->getStoryEvents();
    }

    // Loads one Story event by slug through the StoryDataLoader shared data reader.
    public function getEventBySlug(string $slug): ?Event
    {
        return $this->storyDataLoader->getEventBySlug($slug);
    }

    // Loads one Story detail page by event id through the StoryDataLoader shared data reader.
    public function getPageByEventId(int $eventId): ?Page
    {
        return $this->storyDataLoader->getPageByEventId($eventId);
    }

    // Loads one Story page by slug through the StoryDataLoader shared data reader.
    public function getPageBySlug(string $slug): ?Page
    {
        return $this->storyDataLoader->getPageBySlug($slug);
    }

    // Loads Story sessions through the StoryDataLoader shared data reader.
    public function getSessionsForEvent(int $eventId): array
    {
        return $this->storyDataLoader->getSessionsForEvent($eventId);
    }

    // Loads Story ticket prices through the StoryDataLoader shared data reader.
    public function getPricesForEvent(int $eventId): array
    {
        return $this->storyDataLoader->getPricesForEvent($eventId);
    }

    // Loads Story images through the StoryDataLoader shared data reader.
    public function getImagesForEvent(int $eventId): array
    {
        return $this->storyDataLoader->getImagesForEvent($eventId);
    }

    // Builds Story landing cards by passing shared Story event aggregates to the StoryLandingMapper.
    public function getLandingCards(): array
    {
        return $this->storyLandingMapper->mapLandingCards($this->storyAggregateLoader->getStoryEventAggregates());
    }

    // Builds Story schedule groups by passing shared Story event aggregates to the StoryScheduleMapper.
    public function getScheduleGroups(): array
    {
        return $this->storyScheduleMapper->mapScheduleGroups($this->storyAggregateLoader->getStoryEventAggregates());
    }

    // Builds Story landing page data by loading the page and passing Story event aggregates to the StoryLandingMapper.
    public function getLandingPageData(): StoryLandingPageData
    {
        return $this->storyLandingMapper->mapPageData($this->requireLandingPageWithSections(), $this->storyAggregateLoader->getStoryEventAggregates());
    }

    // Builds Story detail page data by loading the Story event context and passing it to the StoryDetailMapper.
    public function getDetailPageDataBySlug(string $slug): StoryDetailPageData
    {
        $event = $this->requireEventBySlug($slug);
        $page = $this->requireDetailPageByEventId((int) $event->id);

        return $this->storyDetailMapper->mapPageData(
            $event,
            $page,
            $this->getSessionsForEvent((int) $event->id),
            $this->getPricesForEvent((int) $event->id),
            $this->getImagesForEvent((int) $event->id),
        );
    }

    // Builds Story schedule page data by loading the page and passing Story event aggregates to the StoryScheduleMapper.
    public function getSchedulePageData(): StorySchedulePageData
    {
        return $this->storyScheduleMapper->mapPageData($this->requireLandingPageWithSections(), $this->storyAggregateLoader->getStoryEventAggregates());
    }

    // Requires the Stories landing page with sections before the StoryLandingMapper or StoryScheduleMapper can map it.
    private function requireLandingPageWithSections(): Page
    {
        $page = $this->getLandingPageWithSections();

        if ($page === null || $page->id === null) {
            throw new PageNotFoundException('Story landing page not found.');
        }

        return $page;
    }

    // Requires one Story event before the StoryDetailMapper can map the Story detail page data.
    private function requireEventBySlug(string $slug): Event
    {
        $event = $this->getEventBySlug($slug);

        if ($event === null || $event->id === null) {
            throw new PageNotFoundException('Story event not found.');
        }

        return $event;
    }

    // Requires one Story detail page before the StoryDetailMapper can map the Story detail page data.
    private function requireDetailPageByEventId(int $eventId): Page
    {
        $page = $this->getPageByEventId($eventId);

        if ($page === null || $page->id === null) {
            throw new PageNotFoundException('Story detail page not found.');
        }

        return $page;
    }
}

