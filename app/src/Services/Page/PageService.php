<?php

namespace App\Services\Page;

use App\Services\Factory\EventServiceFactory;
use App\Models\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;

class PageService implements IPageService
{
    public static function createDefault(): self
    {
        return new self(
            PageRepository::createDefault(),
            EventServiceFactory::createDefault()
        );
    }

    public function __construct(
        private IPageRepository     $pageRepo,
        private EventServiceFactory $factory
    ) {}

    public function getPage(string $slug): Page
    {
        // 1. Find page by slug
        $page = $this->pageRepo->findBySlug($slug);
        if (!$page) {
            throw new \RuntimeException("Page not found: $slug");
        }

        // 2. Get sections directly as PageSection models
        $sections = $this->pageRepo->findSectionsByPageId($page->id);

        // 3. Pick the right service (Yummy, Jazz, etc.)
        $eventService = $this->factory->make($page->eventType);

        // 4. Enrich each section with dynamic data
        foreach ($sections as $section) {
            $section->data = $eventService->getSectionData(
                $section->sectionType,
                $page->eventId ?? 0
            );
        }

        // 5. Attach sections and return
        $page->sections = $sections;

        return $page;
    }
}
