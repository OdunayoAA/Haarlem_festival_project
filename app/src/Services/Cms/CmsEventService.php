<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Event;
use App\Models\EventType;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use RuntimeException;
use Throwable;

final class CmsEventService implements ICmsEventService
{
    public function __construct(
        private ?IEventService $eventService = null,
        private ?IEventTypeRepository $eventTypeRepository = null,
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
    ) {
        $this->eventService = $this->eventService ?? new EventService();
        $this->eventTypeRepository = $this->eventTypeRepository ?? new EventTypeRepository();
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
    }

    /**
     * @return CmsManagedEvent[]
     */
    // Loads every managed event with its linked detail page metadata for the admin CMS.
    public function getManagedEvents(): array
    {
        try {
            $events = $this->eventService->findAll();
            $managedEvents = [];

            foreach ($events as $event) {
                $page = $event->id !== null ? $this->pageRepository->findByEventId($event->id) : null;
                $sectionsCount = 0;

                if ($page?->id !== null) {
                    $sectionsCount = count($this->pageSectionRepository->findByPageId($page->id));
                }

                $managedEvents[] = new CmsManagedEvent(
                    event: $event,
                    pageId: $page?->id,
                    sectionsCount: $sectionsCount,
                );
            }

            return $managedEvents;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS events.', 0, $throwable);
        }
    }

    // Loads one event by id for the admin edit flow.
    public function getEventById(int $id): ?Event
    {
        try {
            return $this->eventService->findById($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load event.', 0, $throwable);
        }
    }

    // Loads the shared metadata needed to build the CMS event form.
    public function getEventFormOptions(): CmsEventFormOptions
    {
        try {
            $eventTypes = $this->eventTypeRepository->findAll();
            $templates = array_map(
                fn(EventType $eventType): CmsEventTypeTemplate => new CmsEventTypeTemplate(
                    eventType: $eventType,
                    defaultSectionTypes: $eventType->id !== null
                        ? $this->pageSectionRepository->findDefaultSectionTypesForEventTypeId($eventType->id)
                        : []
                ),
                $eventTypes
            );

            return new CmsEventFormOptions(
                eventTypes: $eventTypes,
                templates: $templates,
            );
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load event form options.', 0, $throwable);
        }
    }

    // Resolves the typed event form input for an existing event.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput
    {
        return CmsEventFormInput::fromEvent($event);
    }

    // Validates one typed event form input against the shared DB rules.
    public function validateEventFormInput(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors
    {
        if ($input->eventTypeId === null) {
            return new CmsEventFormErrors(eventTypeId: 'Please choose the event type for this event.');
        }

        $eventType = $this->eventTypeRepository->findById($input->eventTypeId);
        if ($eventType === null) {
            return new CmsEventFormErrors(eventTypeId: 'The selected event type could not be found.');
        }

        if ($input->title === '') {
            return new CmsEventFormErrors(title: 'Please enter the event title.');
        }

        $slug = $input->derivedSlug();
        if ($slug === '') {
            return new CmsEventFormErrors(title: 'The event title must contain letters or numbers so the slug can be generated.');
        }

        $existingEvent = $this->eventService->findBySlug($slug);
        if ($existingEvent !== null && $existingEvent->id !== $eventId) {
            return new CmsEventFormErrors(title: 'An event with this title already exists. Please choose a different title.');
        }

        return CmsEventFormErrors::empty();
    }

    // Creates one event and its linked detail page from the typed CMS event form input.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy): int
    {
        $errors = $this->validateEventFormInput($input);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        $event = $this->buildEventModel($input, $createdBy, null);
        $eventId = $this->eventService->create($event);
        $createdEvent = $this->eventService->findById($eventId);

        if ($createdEvent === null) {
            throw new RuntimeException('The event was created but could not be loaded afterwards.');
        }

        $this->ensureDetailPageForEvent($createdEvent, $createdBy);

        return $eventId;
    }

    // Updates one event and its linked detail page from the typed CMS event form input.
    public function updateEventFromInput(int $eventId, CmsEventFormInput $input): bool
    {
        $existingEvent = $this->eventService->findById($eventId);

        if ($existingEvent === null) {
            throw new RuntimeException('Event not found.');
        }

        $errors = $this->validateEventFormInput($input, $eventId);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        $updatedEvent = $this->buildEventModel($input, $existingEvent->created_by, $existingEvent);
        $result = $this->eventService->update($updatedEvent);
        $freshEvent = $this->eventService->findById($eventId);

        if ($freshEvent === null) {
            throw new RuntimeException('The updated event could not be loaded afterwards.');
        }

        $this->ensureDetailPageForEvent($freshEvent, $existingEvent->created_by);

        return $result;
    }

    // Builds the stored event model from the typed CMS event form input.
    private function buildEventModel(CmsEventFormInput $input, int $createdBy, ?Event $existingEvent): Event
    {
        return new Event(
            id: $existingEvent?->id,
            event_type_id: (int) $input->eventTypeId,
            title: $input->title,
            slug: $existingEvent?->slug !== null && $existingEvent->slug !== ''
                ? $existingEvent->slug
                : $input->derivedSlug(),
            description: $input->description !== '' ? $input->description : null,
            hero_image: $input->heroImage !== '' ? $input->heroImage : null,
            created_by: $createdBy,
            created_at: $existingEvent?->created_at,
            promo_video_url: $input->promoVideoUrl !== '' ? $input->promoVideoUrl : null,
            promo_video_thumbnail: $input->promoVideoThumbnail !== '' ? $input->promoVideoThumbnail : null,
            eventTypeName: $existingEvent?->eventTypeName,
        );
    }

    // Ensures the linked detail page exists and stays in sync with the event record.
    private function ensureDetailPageForEvent(Event $event, int $createdBy): void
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
        $sectionTypes = $this->pageSectionRepository->findDefaultSectionTypesForEventTypeId($eventTypeId);

        foreach (array_values($sectionTypes) as $index => $sectionType) {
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
