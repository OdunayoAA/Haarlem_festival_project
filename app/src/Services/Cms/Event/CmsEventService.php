<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Event;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Image\ImageService;
use RuntimeException;
use Throwable;

final class CmsEventService implements ICmsEventService
{
    private CmsEventMapper $eventMapper;
    private CmsEventMediaMapper $mediaMapper;
    private CmsEventValidationMapper $validationMapper;
    private CmsEventPageMapper $pageMapper;

    public function __construct(
        private ?IEventService $eventService = null,
        private ?IEventTypeRepository $eventTypeRepository = null,
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ITicketRepository $ticketRepository = null,
        private ?IImageService $imageService = null,
        ?CmsEventMapper $eventMapper = null,
        ?CmsEventMediaMapper $mediaMapper = null,
        ?CmsEventValidationMapper $validationMapper = null,
        ?CmsEventPageMapper $pageMapper = null,
    ) {
        $this->eventService = $this->eventService ?? new EventService();
        $this->eventTypeRepository = $this->eventTypeRepository ?? new EventTypeRepository();
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
        $this->ticketRepository = $this->ticketRepository ?? new TicketRepository();
        $this->imageService = $this->imageService ?? new ImageService();
        $this->mediaMapper = $mediaMapper ?? new CmsEventMediaMapper($this->imageService);
        $this->eventMapper = $eventMapper ?? new CmsEventMapper($this->pageRepository, $this->pageSectionRepository, $this->eventTypeRepository);
        $this->validationMapper = $validationMapper ?? new CmsEventValidationMapper($this->eventService, $this->eventTypeRepository, $this->mediaMapper);
        $this->pageMapper = $pageMapper ?? new CmsEventPageMapper($this->pageRepository, $this->pageSectionRepository);
    }

    // Loads every managed event with the event mapper so the CMS can render the event library.
    public function getManagedEvents(): array
    {
        try {
            return $this->eventMapper->mapManagedEvents($this->eventService->findAll());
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

    // Loads the event form options with the event mapper so the CMS form stays DB-driven.
    public function getEventFormOptions(): CmsEventFormOptions
    {
        try {
            return $this->eventMapper->mapFormOptions();
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load event form options.', 0, $throwable);
        }
    }

    // Builds the event form input with the event mapper so edit screens reuse one typed source.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput
    {
        return $this->eventMapper->mapFormInput($event);
    }

    // Validates the event form input with the event validation mapper.
    public function validateEventFormInput(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors
    {
        return $this->validationMapper->validate($input, $eventId);
    }

    // Creates one event with the validation, media, event, and page mappers.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy): int
    {
        $this->assertValidInput($input);
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, null);
        $eventId = $this->eventService->create($this->eventMapper->mapEvent($input, $createdBy, null, $mediaPaths));
        $createdEvent = $this->requireEvent($eventId, 'The event was created but could not be loaded afterwards.');
        $this->mediaMapper->syncSharedEventImages($createdEvent, $mediaPaths);
        $this->pageMapper->ensureDetailPageForEvent($createdEvent, $createdBy);

        return $eventId;
    }

    // Updates one event with the validation, media, event, and page mappers.
    public function updateEventFromInput(int $eventId, CmsEventFormInput $input): bool
    {
        $existingEvent = $this->requireEvent($eventId, 'Event not found.');
        $this->assertValidInput($input, $eventId);
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, $existingEvent);
        $result = $this->eventService->update($this->eventMapper->mapEvent($input, $existingEvent->created_by, $existingEvent, $mediaPaths));
        $freshEvent = $this->requireEvent($eventId, 'The updated event could not be loaded afterwards.');
        $this->mediaMapper->syncSharedEventImages($freshEvent, $mediaPaths);
        $this->pageMapper->ensureDetailPageForEvent($freshEvent, $existingEvent->created_by);

        return $result;
    }

    // Deletes one event and its linked shared CMS records.
    public function deleteEvent(int $eventId): bool
    {
        $this->requireEvent($eventId, 'Event not found.');

        foreach ($this->sessionRepository->findByEventId($eventId) as $session) {
            if (($session->id ?? 0) > 0) {
                $this->ticketRepository->deleteBySessionId((int) $session->id);
            }
        }

        $this->sessionRepository->deleteByEventId($eventId);
        $this->imageService->deleteByEventId($eventId);
        $this->deleteLinkedDetailPage($eventId);

        return $this->eventService->delete($eventId);
    }

    // Throws the first business validation message when the CMS event form is not valid.
    private function assertValidInput(CmsEventFormInput $input, ?int $eventId = null): void
    {
        $errors = $this->validationMapper->validate($input, $eventId);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }
    }

    // Loads one event or throws the business-rule message used by the CMS.
    private function requireEvent(int $eventId, string $message): Event
    {
        $event = $this->eventService->findById($eventId);

        if ($event === null) {
            throw new RuntimeException($message);
        }

        return $event;
    }

    // Deletes the linked detail page and its sections for one shared event.
    private function deleteLinkedDetailPage(int $eventId): void
    {
        $page = $this->pageRepository->findByEventId($eventId);

        if ($page?->id !== null) {
            $this->pageSectionRepository->deleteByPageId($page->id);
            $this->pageRepository->delete($page->id);
        }
    }
}