<?php

namespace App\Services\Page;

use App\Exceptions\PageNotFoundException;
use App\Mappers\Page\PageSectionDataMapper;
use App\Models\Page;
use App\Models\Story\StorySchedulePageData;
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
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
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

        $page->sections = array_map(
            fn($section) => $this->pageSectionDataMapper->map($page, $section),
            $this->pageSectionRepository->findByPageId((int) $page->id)
        );

        return $page;
    }
}
