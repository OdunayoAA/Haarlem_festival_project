<?php

namespace App\Services\Cms;

use App\Enum\EventType;
use App\Enum\SectionType;
use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Event\EventService;
use RuntimeException;
use Throwable;

class CmsEventService implements ICmsEventService
{
    public function __construct(
        private ?IPageRepository $pageRepo = null,
        private ?IPageSectionRepository $sectionRepo = null,
    ) {
        $this->pageRepo = $pageRepo ?? new PageRepository();
        $this->sectionRepo = $sectionRepo ?? new PageSectionRepository();
    }

    public function createEvent(array $data, int $createdBy): int
    {
        try {
            $event = new Event(
                id: null,
                event_type_id: (int) $data['event_type_id'],
                title: (string) $data['title'],
                slug: (string) $data['slug'],
                description: $data['description'] ?? null,
                hero_image: $data['hero_image'] ?? null,
                created_by: $createdBy,
                created_at: null,
            );

            $eventService = new EventService();
            $eventId = $eventService->create($event);

            $page = new Page(
                id: null,
                event_id: $eventId,
                event_type_id: (int) $data['event_type_id'],
                title: $data['page_title'] ?? null,
                slug: $data['page_slug'] ?? ($data['slug'] ?? null),
                created_by: $createdBy,
            );

            $pageId = $this->pageRepo->create($page);

            $eventType = $this->resolveEventType($data);

            foreach ($this->defaultSections($eventType, $pageId) as $section) {
                $this->sectionRepo->create($section);
            }

            return $pageId;
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to create CMS event.', 0, $e);
        }
    }

    public function updateEvent(int $eventId, array $data): bool
    {
        try {
            $eventService = new EventService();
            $existing = $eventService->findById($eventId);

            if ($existing === null) {
                throw new RuntimeException("Event not found: {$eventId}");
            }

            $event = new Event(
                id: $existing->id,
                event_type_id: isset($data['event_type_id']) ? (int) $data['event_type_id'] : $existing->event_type_id,
                title: isset($data['title']) ? (string) $data['title'] : $existing->title,
                slug: isset($data['slug']) ? (string) $data['slug'] : $existing->slug,
                description: array_key_exists('description', $data) ? $data['description'] : $existing->description,
                hero_image: array_key_exists('hero_image', $data) ? $data['hero_image'] : $existing->hero_image,
                created_by: $existing->created_by,
                created_at: $existing->created_at,
            );

            return $eventService->update($event);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to update event {$eventId}.", 0, $e);
        }
    }

    public function updatePageMeta(int $pageId, array $data): bool
    {
        try {
            $existing = $this->pageRepo->findById($pageId);

            if ($existing === null) {
                throw new RuntimeException("Page not found: {$pageId}");
            }

            $page = new Page(
                id: $existing->id,
                event_id: array_key_exists('event_id', $data) ? ($data['event_id'] !== null && $data['event_id'] !== '' ? (int) $data['event_id'] : null) : $existing->event_id,
                event_type_id: array_key_exists('event_type_id', $data) ? ($data['event_type_id'] !== null && $data['event_type_id'] !== '' ? (int) $data['event_type_id'] : null) : $existing->event_type_id,
                title: array_key_exists('title', $data) ? ($data['title'] !== '' ? $data['title'] : null) : $existing->title,
                slug: array_key_exists('slug', $data) ? ($data['slug'] !== '' ? $data['slug'] : null) : $existing->slug,
                created_by: array_key_exists('created_by', $data) ? (int) $data['created_by'] : $existing->created_by,
                event_type: $existing->eventType,
                sections: $existing->sections,
            );

            return $this->pageRepo->update($page);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to update page {$pageId}.", 0, $e);
        }
    }

    public function updateSection(int $sectionId, array $data): bool
    {
        try {
            $existing = $this->sectionRepo->findById($sectionId);

            if ($existing === null) {
                throw new RuntimeException("Section not found: {$sectionId}");
            }

            $section = new PageSection(
                id: $existing->id,
                page_id: array_key_exists('page_id', $data) ? (int) $data['page_id'] : $existing->page_id,
                section_type: array_key_exists('section_type', $data) ? (string) $data['section_type'] : $existing->section_type,
                title: array_key_exists('title', $data) ? ($data['title'] !== '' ? $data['title'] : null) : $existing->title,
                content: array_key_exists('content', $data) ? ($data['content'] !== '' ? $data['content'] : null) : $existing->content,
                image_url: array_key_exists('image_url', $data) ? ($data['image_url'] !== '' ? $data['image_url'] : null) : $existing->image_url,
                sort_order: array_key_exists('sort_order', $data) ? (int) $data['sort_order'] : $existing->sort_order,
                is_visible: array_key_exists('is_visible', $data) ? (bool) $data['is_visible'] : $existing->is_visible,
                button_text: array_key_exists('button_text', $data) ? ($data['button_text'] !== '' ? $data['button_text'] : null) : $existing->button_text,
                button_url: array_key_exists('button_url', $data) ? ($data['button_url'] !== '' ? $data['button_url'] : null) : $existing->button_url,
                subtitle: array_key_exists('subtitle', $data) ? ($data['subtitle'] !== '' ? $data['subtitle'] : null) : $existing->subtitle,
                label_text: array_key_exists('label_text', $data) ? ($data['label_text'] !== '' ? $data['label_text'] : null) : $existing->label_text,
                data: $existing->data,
            );

            return $this->sectionRepo->update($section);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to update section {$sectionId}.", 0, $e);
        }
    }

    public function addSection(int $pageId, array $data): int
    {
        try {
            $section = new PageSection(
                id: null,
                page_id: $pageId,
                section_type: (string) $data['section_type'],
                title: $data['title'] ?? null,
                content: $data['content'] ?? null,
                image_url: $data['image_url'] ?? null,
                sort_order: isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
                is_visible: isset($data['is_visible']) ? (bool) $data['is_visible'] : true,
                button_text: $data['button_text'] ?? null,
                button_url: $data['button_url'] ?? null,
                subtitle: $data['subtitle'] ?? null,
                label_text: $data['label_text'] ?? null,
                data: [],
            );

            return $this->sectionRepo->create($section);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to add section to page {$pageId}.", 0, $e);
        }
    }

    public function deleteSection(int $sectionId): bool
    {
        try {
            return $this->sectionRepo->delete($sectionId);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to delete section {$sectionId}.", 0, $e);
        }
    }

    public function deleteEvent(int $eventId, int $pageId): bool
    {
        try {
            $this->sectionRepo->deleteByPageId($pageId);
            $this->pageRepo->delete($pageId);

            return (new EventService())->delete($eventId);
        } catch (Throwable $e) {
            throw new RuntimeException("Failed to delete event {$eventId}.", 0, $e);
        }
    }

    /**
     * @return PageSection[]
     */
    private function defaultSections(EventType $eventType, int $pageId): array
    {
        $section = fn(SectionType $type, int $sortOrder) => new PageSection(
            id: null,
            page_id: $pageId,
            section_type: $type->value,
            title: null,
            content: null,
            image_url: null,
            sort_order: $sortOrder,
            is_visible: true,
            button_text: null,
            button_url: null,
            subtitle: null,
            label_text: null,
            data: [],
        );

        return match ($eventType) {
            EventType::Yummy => [
                $section(SectionType::Hero, 1),
                $section(SectionType::AboutUs, 2),
                $section(SectionType::SessionsTiming, 3),
                $section(SectionType::Pricing, 4),
                $section(SectionType::Chef, 5),
                $section(SectionType::Gallery, 6),
            ],
            EventType::Jazz => [
                $section(SectionType::HeroBanner, 1),
                $section(SectionType::AboutSection, 2),
                $section(SectionType::ArtistOverview, 3),
                $section(SectionType::FestivalPasses, 4),
            ],
            EventType::Stories => [
                $section(SectionType::HeroBanner, 1),
                $section(SectionType::AboutSection, 2),
                $section(SectionType::HowItWorks, 3),
                $section(SectionType::StoryCards, 4),
            ],
            EventType::Dance => [
                $section(SectionType::HeroBanner, 1),
                $section(SectionType::AboutSection, 2),
            ],
            EventType::History => [
                $section(SectionType::HeroBanner, 1),
                $section(SectionType::AboutSection, 2),
                $section(SectionType::HistoryCards, 3),
            ],
        };
    }

    private function resolveEventType(array $data): EventType
    {
        if (isset($data['event_type_name'])) {
            return EventType::from((string) $data['event_type_name']);
        }

        if (!isset($data['event_type_id'])) {
            throw new RuntimeException('Missing event_type_id or event_type_name.');
        }

        return match ((int) $data['event_type_id']) {
            1 => EventType::Jazz,
            2 => EventType::Yummy,
            3 => EventType::Dance,
            4 => EventType::Stories,
            5 => EventType::History,
            default => throw new RuntimeException('Unknown event type id: ' . $data['event_type_id']),
        };
    }
}
