<?php

namespace App\Services\Cms;

use App\Enums\EventType;
use App\Enums\SectionType;
use App\Services\Cms\ICmsEventService;
use App\Services\Event\EventService;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

class CmsEventService implements ICmsEventService
{
    public function __construct(
        private ?IPageRepository $pageRepo = null,
        private ?IPageSectionRepository $sectionRepo = null,
    ) {
        $this->pageRepo    = $pageRepo    ?? new PageRepository();
        $this->sectionRepo = $sectionRepo ?? new PageSectionRepository();
    }

    // ---------------------------------------------------------------------
    // Create
    // ---------------------------------------------------------------------
    public function createEvent(array $data, int $createdBy): int
    {
        $eventId = (new EventService())->create($data, $createdBy);

        $pageId = $this->pageRepo->createPage([
            'event_id'      => $eventId,
            'event_type_id' => $data['event_type_id'],
            'slug'          => $data['slug'],
            'title'         => null,
            'created_by'    => $createdBy,
        ]);

        $eventType = EventType::from($data['event_type_name']);
        foreach ($this->defaultSections($eventType, $pageId) as $section) {
            $this->sectionRepo->upsert($section);
        }

        return $pageId;
    }

    // ---------------------------------------------------------------------
    // Update
    // ---------------------------------------------------------------------
    public function updateEvent(int $eventId, array $data): void
    {
        (new EventService())->update($eventId, $data);
    }

    public function updatePageMeta(int $pageId, array $data): void
    {
        $this->pageRepo->updatePage($pageId, $data);
    }

    public function updateSection(int $sectionId, array $data): void
    {
        $this->sectionRepo->update($sectionId, $data);
    }

    public function addSection(int $pageId, array $data): int
    {
        return $this->sectionRepo->create([
            'page_id' => $pageId,
            ...$data,
        ]);
    }

    public function deleteSection(int $sectionId): void
    {
        $this->sectionRepo->delete($sectionId);
    }

    // ---------------------------------------------------------------------
    // Delete
    // ---------------------------------------------------------------------
    public function deleteEvent(int $eventId, int $pageId): void
    {
        $this->sectionRepo->deleteByPageId($pageId);
        $this->pageRepo->deletePage($pageId);
        (new EventService())->delete($eventId);
    }

    // ---------------------------------------------------------------------
    // Default section seeds — uses SectionType enum values
    // ---------------------------------------------------------------------
    private function defaultSections(EventType $eventType, int $pageId): array
    {
        $s = fn(SectionType $type) => [
            'page_id'      => $pageId,
            'section_type' => $type->value,
            'is_visible'   => 1,
        ];

        return match ($eventType) {
            EventType::Yummy   => [
                $s(SectionType::Hero),
                $s(SectionType::AboutUs),
                $s(SectionType::SessionsTiming),
                $s(SectionType::Pricing),
                $s(SectionType::Chef),
                $s(SectionType::Gallery),
            ],
            EventType::Jazz    => [
                $s(SectionType::HeroBanner),
                $s(SectionType::AboutSection),
                $s(SectionType::ArtistOverview),
                $s(SectionType::FestivalPasses),
            ],
            EventType::Stories => [
                $s(SectionType::HeroBanner),
                $s(SectionType::AboutSection),
                $s(SectionType::HowItWorks),
                $s(SectionType::StoryCards),
            ],
            EventType::Dance   => [
                $s(SectionType::HeroBanner),
                $s(SectionType::AboutSection),
            ],
            EventType::History => [
                $s(SectionType::HeroBanner),
                $s(SectionType::AboutSection),
                $s(SectionType::HistoryCards),
            ],
        };
    }
}
