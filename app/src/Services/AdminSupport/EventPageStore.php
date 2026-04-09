<?php

namespace App\Services\AdminSupport;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\AdminSupport\PageSectionCatalog;

final class EventPageStore
{
    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new PageSectionCatalog());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private PageSectionCatalog $catalog,
    ) {}

    // Ensures the fixed detail page exists for one event type that owns detail pages. //
    public function ensure(Event $event, int $userId): void
    {
        if ($event->event_type_id === EventType::Dance->id()) {
            $this->delete($event->id ?? 0);
            return;
        }

        $page = $this->pageRepository->findByEventId((int) ($event->id ?? 0));
        $page === null ? $this->create($event, $userId) : $this->update($page, $event, $userId);
    }

    // Deletes the linked detail page for one event. //
    public function delete(int $eventId): void
    {
        $page = $this->pageRepository->findByEventId($eventId);

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Creates the linked detail page and fixed section rows. //
    private function create(Event $event, int $userId): void
    {
        $page = $this->newPage($event, $userId, $this->definitionId($event->event_type_id));
        $pageId = $this->pageRepository->create($page);
        $this->seedSections($pageId, $this->definitionCode($page->page_definition_id ?? 0));
    }

    // Updates the linked detail page metadata. //
    private function update(Page $page, Event $event, int $userId): void
    {
        $page->page_definition_id = $this->definitionId($event->event_type_id);
        $page->event_id = $event->id;
        $page->event_type_id = $event->event_type_id;
        $page->title = $event->title;
        $page->slug = $event->slug;
        $page->created_by = $page->created_by > 0 ? $page->created_by : $userId;
        $this->pageRepository->update($page);
    }

    // Builds one new fixed event detail page. //
    private function newPage(Event $event, int $userId, int $definitionId): Page
    {
        return new Page(
            id: null,
            page_definition_id: $definitionId,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $userId,
        );
    }

    // Loads the fixed detail-page definition id for one event type. //
    private function definitionId(int $eventTypeId): int
    {
        $definitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($definitionId !== null) {
            return $definitionId;
        }

        throw new ConflictException('The fixed detail page definition is missing for this event type.');
    }

    // Loads the fixed page-definition code for one detail page definition id. //
    private function definitionCode(int $definitionId): string
    {
        $code = $this->pageRepository->findPageDefinitionCodeById($definitionId);

        if ($code !== null && $code !== '') {
            return $code;
        }

        throw new ConflictException('The fixed detail page definition code could not be loaded.');
    }

    // Seeds the fixed section rows for a newly created page. //
    private function seedSections(int $pageId, string $definitionCode): void
    {
        foreach ($this->catalog->forPageDefinition($definitionCode) as $index => $type) {
            $this->pageSectionRepository->create(new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1));
        }
    }
}
