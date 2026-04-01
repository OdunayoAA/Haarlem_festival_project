<?php

namespace App\Services\Page;

use App\Exceptions\PageNotFoundException;
use App\Mappers\Page\PageSectionDataMapper;
use App\Models\Page;
use App\Models\Page\StorySchedulePageData;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class PageService implements IPageService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?PageSectionDataMapper $pageSectionDataMapper = null,
        private ?IEventService $eventService = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->pageSectionDataMapper = $pageSectionDataMapper ?? new PageSectionDataMapper(
            pageRepository: $this->pageRepository,
            pageSectionRepository: $this->pageSectionRepository,
        );
    }

    // This loads one public page and uses PageSectionDataMapper to enrich its DB sections.
    public function getPage(string $slug): Page
    {
        return $this->loadPageWithSections($slug);
    }

    // This loads one public event detail page from the real event slug.
    public function getEventDetailPage(string $slug): Page
    {
        $event = $this->eventService->findBySlug($slug);
        $page = $event?->id !== null ? $this->pageRepository->findByEventId((int) $event->id) : null;

        if ($page === null) {
            throw new PageNotFoundException("Page not found: {$slug}");
        }

        return $this->mapSections($page);
    }

    // This loads one public Dance artist page from the stored Dance detail page slug.
    public function getDanceArtistDetailPage(string $slug): Page
    {
        $page = $this->pageRepository->findDanceArtistDetailBySlug($slug);

        if ($page === null) {
            throw new PageNotFoundException("Page not found: {$slug}");
        }

        return $this->mapSections($page);
    }

    // This loads the Story schedule page and uses PageSectionDataMapper for the schedule groups.
    public function getStorySchedulePageData(): StorySchedulePageData
    {
        $page = $this->loadPageWithSections('stories');

        return $this->pageSectionDataMapper->buildStorySchedulePageData($page);
    }

    // This loads one shared page row and all of its mapped public sections.
    private function loadPageWithSections(string $slug): Page
    {
        $page = $this->pageRepository->findBySlug($slug);

        if ($page === null) {
            throw new PageNotFoundException("Page not found: {$slug}");
        }

        return $this->mapSections($page);
    }

    // This maps one stored page row into its public section data.
    private function mapSections(Page $page): Page
    {
        $page->sections = array_map(
            fn($section) => $this->pageSectionDataMapper->map($page, $section),
            $this->pageSectionRepository->findByPageId((int) $page->id)
        );

        return $page;
    }
}
