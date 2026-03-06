<?php

namespace App\Services\Page;

use App\Services\Factory\EventServiceFactory;
use App\Models\Page;
use App\Models\PageSection;
use App\Repository\Page\IPageRepository;
use App\Repository\Page\PageRepository;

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
        private IPageRepository    $pageRepo,
        private EventServiceFactory $factory
    ) {}

    public function getPage(string $slug): Page
    {
        // 1. Find page by slug
        $raw = $this->pageRepo->findBySlug($slug);
        if (!$raw) {
            throw new \RuntimeException("Page not found: $slug");
        }

        // 2. Get raw sections from page_sections
        $rawSections = $this->pageRepo->findSectionsByPageId($raw['page_id']);

        // 3. Build PageSection models (static text/image from page_sections)
        $sections = array_map(fn($s) => new PageSection(
            id:          $s['id'],
            pageId:      $s['page_id'],
            sectionType: $s['section_type'],
            title:       $s['title'],
            content:     $s['content'],
            imageUrl:    $s['image_url'],
        ), $rawSections);

        // 4. Factory picks service based on event_type
        //    'Yummy' → YummyService
        //    'Jazz'  → JazzService  etc.
        $eventService = $this->factory->make($raw['event_type']);

        // 5. Enrich each section with dynamic data
        foreach ($sections as $section) {
            $section->data = $eventService->getSectionData(
                $section->sectionType,
                $raw['event_id']
            );
        }

        // 6. Return fully built Page model
        return new Page(
            id:          $raw['page_id'],
            eventId:     $raw['event_id'],
            eventTypeId: $raw['event_type_id'],
            title:       $raw['title'],
            slug:        $raw['slug'],
            eventType:   $raw['event_type'],
            sections:    $sections
        );
    }
}
