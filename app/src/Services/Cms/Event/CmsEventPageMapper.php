<?php

namespace App\Services\Cms\Event;

use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;

final class CmsEventPageMapper
{
    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Ensures the linked detail page exists and stays in sync with the event record.
    public function ensureDetailPageForEvent(Event $event, int $createdBy): void
    {
        $page = $this->pageRepository->findByEventId((int) $event->id);

        if ($page === null) {
            $pageId = $this->pageRepository->create(new Page(
                id: null,
                page_definition_id: null,
                event_id: $event->id,
                event_type_id: $event->event_type_id,
                title: $event->title,
                slug: $event->slug,
                created_by: $createdBy,
            ));

            $this->seedDefaultSections($pageId, $event->event_type_id);
            return;
        }

        $this->pageRepository->update(new Page(
            id: $page->id,
            page_definition_id: $page->page_definition_id,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $page->created_by,
            event_type: $page->eventType,
            sections: $page->sections,
        ));

        if ($page->id !== null && $this->pageSectionRepository->findByPageId($page->id) === []) {
            $this->seedDefaultSections($page->id, $event->event_type_id);
        }
    }

    // Seeds the default detail-page sections for a new event using the shared DB pattern for its event type.
    private function seedDefaultSections(int $pageId, int $eventTypeId): void
    {
        foreach (array_values($this->pageSectionRepository->findDefaultSectionTypesForEventTypeId($eventTypeId)) as $index => $sectionType) {
            $this->pageSectionRepository->create(new PageSection(
                id: null,
                page_id: $pageId,
                section_type: $sectionType,
                title: null,
                content: null,
                image_url: null,
                sort_order: $index + 1,
                is_visible: true,
                button_text: null,
                button_url: null,
                subtitle: null,
                label_text: null,
                data: [],
            ));
        }
    }
}