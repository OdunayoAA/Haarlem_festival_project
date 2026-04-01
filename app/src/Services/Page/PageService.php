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
    public static function createDefault(): self
    {
        return new self(
            pageRepository: new PageRepository(),
            pageSectionRepository: new PageSectionRepository(),
            pageSectionDataMapper: PageSectionDataMapper::createDefault(),
            eventService: EventService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private PageSectionDataMapper $pageSectionDataMapper,
        private IEventService $eventService,
    ) {}

    // This loads one public page and uses PageSectionDataMapper to enrich its DB sections.
    public function getPage(string $slug): Page
    {
        return $this->loadPageWithSections($slug);
    }

    // This loads one public event detail page from the real event slug.
    public function getEventDetailPage(string $slug): Page
    {
        $event = $this->eventService->findBySlug($slug);
        $page = $event?->id !== null
            ? $this->pageRepository->findByEventId((int) $event->id)
            : null;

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
        $page->sections = array_map(fn($section) => $this->pageSectionDataMapper->map($page, $section), $this->sectionsForPage($page));

        return $page;
    }

    /**
     * @return array<int, \App\Models\PageSection>
     */
    // This loads the stored page sections used by the shared public page mapper.
    private function sectionsForPage(Page $page): array
    {
        return $this->pageSectionRepository->findByPageId((int) $page->id);
    }
}
