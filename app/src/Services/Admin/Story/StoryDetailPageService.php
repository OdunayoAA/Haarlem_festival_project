<?php

namespace App\Services\Admin\Story;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Mappers\Story\StoryDetailRequestMapper;
use App\Mappers\Story\StoryDetailSectionMapper;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Admin\Story\StoryDetailPageInput;
use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Event\Event;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminUploadStorage;

final class StoryDetailPageService implements IStoryDetailPageService
{
    private const DETAIL_CODE = 'detail-stories-event';
    private const SECTION_TYPES = ['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery'];

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new EventRepository(),
            new PageRepository(),
            new PageSectionRepository(),
            new StoryDetailRequestMapper($uploads),
            new StoryDetailSectionMapper(),
            $uploads,
        );
    }

    public function __construct(
        private IEventRepository $eventRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private StoryDetailRequestMapper $requestMapper,
        private StoryDetailSectionMapper $sectionMapper,
        private AdminUploadStorage $uploads,
    ) {}

    // Get: Loads one Story detail page using the real public payload fields. //
    public function getEventDetailPageState(int $eventId): StoryDetailPageState
    {
        [$event, $page, $sections] = $this->loadDetailContext($eventId);
        return new StoryDetailPageState($eventId, $event->title, (string) ($page->slug ?? ''), $this->sectionMapper->toInput($sections));
    }

    // Post: Updates one Story detail page using the real public payload fields. //
    public function updateEventDetailPage(int $eventId, array $post, array $files): StoryDetailPageState
    {
        [,, $sections] = $this->loadDetailContext($eventId);
        $stored = $this->sectionMapper->toInput($sections);
        $input = $this->requestMapper->fromRequest($post, $files, $stored);
        $this->saveDetailSections($sections, $input);
        return $this->getEventDetailPageState($eventId);
    }

    // Post: Creates the linked fixed Story detail page. //
    public function createEventDetailPage(Event $event, int $userId): void
    {
        $pageId = $this->pageRepository->createPage($this->buildEventDetailPage($event, $userId));
        foreach (self::SECTION_TYPES as $index => $type) {
            $this->pageSectionRepository->createPageSection(new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1));
        }
    }

    // Post: Updates the linked Story detail page title and slug. //
    public function syncEventDetailPageMeta(Event $event): void
    {
        $page = $this->pageRepository->findPageByEventId((int) $event->id);
        $page === null ? $this->createEventDetailPage($event, (int) $event->created_by) : $this->saveEventDetailPageMeta($page, $event);
    }

    // Post: Deletes the linked fixed Story detail page. //
    public function deleteEventDetailPage(int $eventId): void
    {
        $page = $this->pageRepository->findPageByEventId($eventId);
        if ($page?->id === null) {
            return;
        }
        $this->pageSectionRepository->deletePageSectionsByPageId($page->id);
        $this->pageRepository->deletePageById($page->id);
    }

    // Loads the event, page, and fixed Story detail sections. //
    private function loadDetailContext(int $eventId): array
    {
        $event = $this->loadEventOrFail($eventId);
        $page = $this->loadDetailPageOrFail($eventId);
        return [$event, $page, $this->loadRequiredSectionsOrFail((int) $page->id)];
    }

    // Loads one Story event or fails. //
    private function loadEventOrFail(int $eventId): Event
    {
        $event = $this->eventRepository->findEventById($eventId);
        if ($event !== null) {
            return $event;
        }
        throw new NotFoundException('The selected Story event could not be found.');
    }

    // Loads the linked Story detail page or fails. //
    private function loadDetailPageOrFail(int $eventId): Page
    {
        $page = $this->pageRepository->findPageByEventId($eventId);
        if ($page !== null && $page->pageDefinitionCode === self::DETAIL_CODE) {
            return $page;
        }
        throw new ConflictException('The selected Story event is missing its fixed detail page.');
    }

    // Loads the fixed Story detail sections or fails. //
    private function loadRequiredSectionsOrFail(int $pageId): array
    {
        $map = [];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            $map[$section->sectionType] = $section;
        }
        foreach (self::SECTION_TYPES as $type) {
            if (!isset($map[$type])) {
                throw new ConflictException('The Story detail page is missing the ' . $type . ' section.');
            }
        }
        return $map;
    }

    // Stores the submitted Story detail input back onto the fixed section rows. //
    private function saveDetailSections(array $sections, StoryDetailPageInput $input): void
    {
        $this->sectionMapper->apply($sections, $input, fn(string $current, AdminUploadedFile $upload): string => $this->resolveStoredImage($current, $upload));
        array_walk($sections, fn(PageSection $section): bool => $this->pageSectionRepository->updatePageSection($section));
    }

    // Builds one linked Story detail page row. //
    private function buildEventDetailPage(Event $event, int $userId): Page
    {
        return new Page(id: null, page_definition_id: (int) $this->pageRepository->findEventDetailPageDefinitionId($event->event_type_id), event_id: $event->id, event_type_id: $event->event_type_id, title: $event->title, slug: $event->slug, created_by: $userId);
    }

    // Saves the linked Story detail page metadata. //
    private function saveEventDetailPageMeta(Page $page, Event $event): void
    {
        $page->title = $event->title;
        $page->slug = $event->slug;
        $this->pageRepository->updatePage($page);
    }

    // Resolves the stored image path from the current value and uploaded file. //
    private function resolveStoredImage(string $current, AdminUploadedFile $upload): string
    {
        return $upload->isUploaded() ? $this->uploads->storeUploadedFile($upload) : trim($current);
    }
}

