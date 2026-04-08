<?php

namespace App\Services\Cms\Event;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Services\Cms\Page\CmsDetailPageDefaults;
use App\Services\Cms\Page\ICmsDetailPageDefaults;

final class CmsEventPageSyncService implements ICmsEventPageSyncService
{
    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private ICmsDetailPageDefaults $detailPageDefaults = new CmsDetailPageDefaults(),
    ) {}

    // Ensures the linked detail page exists and stays in sync with the event record. //
    public function ensureDetailPageForEvent(Event $event, int $createdBy): void
    {
        if ($this->isDanceEvent($event->event_type_id)) {
            $this->deleteDetailPageForEvent($event);
            return;
        }

        $page = $this->pageRepository->findByEventId((int) $event->id);

        if ($page === null) {
            $this->createDetailPage($event, $createdBy);
            return;
        }

        $this->updateDetailPage($page, $event, $createdBy);
    }

    // Deletes the linked event detail page when that event type no longer owns one. //
    public function deleteDetailPageForEvent(Event $event): void
    {
        $page = $this->pageRepository->findByEventId((int) $event->id);

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Creates one new event detail page and seeds its default sections. //
    private function createDetailPage(Event $event, int $createdBy): void
    {
        $pageDefinitionId = $this->resolveDetailPageDefinitionId($event->event_type_id);
        $pageId = $this->pageRepository->create($this->newDetailPage($event, $createdBy, $pageDefinitionId));
        $this->seedDefaultSections($pageId, $pageDefinitionId);
    }

    // Updates one existing event detail page and restores missing default sections. //
    private function updateDetailPage(Page $page, Event $event, int $createdBy): void
    {
        $pageDefinitionId = $this->resolveDetailPageDefinitionId($event->event_type_id);
        $this->pageRepository->update($this->updatedDetailPage($page, $event, $createdBy, $pageDefinitionId));

        if ($page->id !== null) {
            $this->repairSections($page->id, $pageDefinitionId);
        }
    }

    // Builds one new detail page model for the selected event. //
    private function newDetailPage(Event $event, int $createdBy, int $pageDefinitionId): Page
    {
        return new Page(
            id: null,
            page_definition_id: $pageDefinitionId,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $createdBy,
        );
    }

    // Builds one updated detail page model for the selected event. //
    private function updatedDetailPage(Page $page, Event $event, int $createdBy, int $pageDefinitionId): Page
    {
        return new Page(
            id: $page->id,
            page_definition_id: $pageDefinitionId,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $page->created_by > 0 ? $page->created_by : $createdBy,
            event_type: $page->eventType,
            page_definition_code: $page->pageDefinitionCode,
            sections: $page->sections,
        );
    }

    // Resolves the CMS detail-page definition id for one event type. //
    private function resolveDetailPageDefinitionId(int $eventTypeId): int
    {
        $pageDefinitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($pageDefinitionId === null) {
            throw new ConflictException('The CMS detail page definition is missing for this event type.');
        }

        return $pageDefinitionId;
    }

    // Seeds the default detail-page sections for a new event using the stored page template. //
    private function seedDefaultSections(int $pageId, int $pageDefinitionId): void
    {
        foreach ($this->templateSections($pageDefinitionId, $pageId) as $templateSection) {
            $this->pageSectionRepository->create($this->clonedSection($pageId, $templateSection));
        }
    }

    /**
     * @return PageSection[]
     */
    // Loads the template sections used to seed one new event detail page. //
    private function templateSections(int $pageDefinitionId, int $pageId): array
    {
        $pageDefinitionCode = $this->pageRepository->findPageDefinitionCodeById($pageDefinitionId) ?? '';
        $sections = $this->detailPageDefaults->build($pageDefinitionCode, $pageId);

        if ($sections === []) {
            throw new ConflictException('The CMS detail page template is missing its content blocks.');
        }

        return $sections;
    }

    // Repairs one event detail page so the default sections always exist. //
    private function repairSections(int $pageId, int $pageDefinitionId): void
    {
        $existingTypes = array_map(
            static fn(PageSection $section): string => trim((string) $section->section_type),
            $this->pageSectionRepository->findByPageId($pageId),
        );

        foreach ($this->templateSections($pageDefinitionId, $pageId) as $defaultSection) {
            if (in_array($defaultSection->section_type, $existingTypes, true)) {
                continue;
            }

            $this->pageSectionRepository->create($this->clonedSection($pageId, $defaultSection));
        }
    }

    // Builds one cloned section row for the selected event detail page. //
    private function clonedSection(int $pageId, PageSection $templateSection): PageSection
    {
        return new PageSection(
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
        );
    }

    // Checks whether the selected event type should be managed through Dance artists instead of event pages. //
    private function isDanceEvent(int $eventTypeId): bool
    {
        return $eventTypeId === EventType::Dance->id();
    }
}
