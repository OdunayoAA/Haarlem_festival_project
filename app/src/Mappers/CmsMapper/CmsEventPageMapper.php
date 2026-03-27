<?php

namespace App\Mappers\CmsMapper;

use App\Enum\EventType;
use App\Exceptions\CmsPageException;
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
        if ($this->isDanceEvent($event->event_type_id)) {
            $this->deleteDetailPageForEvent($event);
            return;
        }

        $pageDefinitionId = $this->resolveDetailPageDefinitionId($event->event_type_id);
        $page = $this->pageRepository->findByEventId((int) $event->id);

        if ($page === null) {
            $pageId = $this->pageRepository->create(new Page(
                id: null,
                page_definition_id: $pageDefinitionId,
                event_id: $event->id,
                event_type_id: $event->event_type_id,
                title: $event->title,
                slug: $event->slug,
                created_by: $createdBy,
            ));

            $this->seedDefaultSections($pageId, $pageDefinitionId);
            return;
        }

        $this->pageRepository->update(new Page(
            id: $page->id,
            page_definition_id: $pageDefinitionId,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $page->created_by,
            event_type: $page->eventType,
            page_definition_code: $page->pageDefinitionCode,
            sections: $page->sections,
        ));

        if ($page->id !== null && $this->pageSectionRepository->findByPageId($page->id) === []) {
            $this->seedDefaultSections($page->id, $pageDefinitionId);
        }
    }

    // Deletes the linked event detail page when that event type no longer owns one.
    public function deleteDetailPageForEvent(Event $event): void
    {
        $page = $this->pageRepository->findByEventId((int) $event->id);

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Resolves the CMS detail-page definition id for one event type.
    private function resolveDetailPageDefinitionId(int $eventTypeId): int
    {
        $pageDefinitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($pageDefinitionId === null) {
            throw new CmsPageException('The CMS detail page definition is missing for this event type.');
        }

        return $pageDefinitionId;
    }

    // Seeds the default detail-page sections for a new event using the stored page template.
    private function seedDefaultSections(int $pageId, int $pageDefinitionId): void
    {
        $templatePage = $this->pageRepository->findTemplatePageByDefinitionId($pageDefinitionId);

        if ($templatePage?->id === null) {
            throw new CmsPageException('The CMS detail page template is missing its content blocks.');
        }

        foreach ($this->pageSectionRepository->findByPageId($templatePage->id) as $templateSection) {
            $this->pageSectionRepository->create(new PageSection(
                id: null,
                page_id: $pageId,
                section_type: $templateSection->section_type,
                title: $templateSection->title,
                content: null,
                image_url: null,
                sort_order: $templateSection->sort_order,
                is_visible: $templateSection->is_visible,
                button_text: $templateSection->button_text,
                button_url: $templateSection->button_url,
                subtitle: $templateSection->subtitle,
                label_text: $templateSection->label_text,
                data: [],
            ));
        }
    }

    // Checks whether the selected event type should be managed through Dance artists instead of event pages.
    private function isDanceEvent(int $eventTypeId): bool
    {
        return $eventTypeId === EventType::Dance->id();
    }
}
