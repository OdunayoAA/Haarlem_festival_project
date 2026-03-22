<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Event;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Repositories\TicketType\TicketTypeRepository;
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
    private CmsEventSessionMapper $sessionMapper;

    public function __construct(
        private ?IEventService $eventService = null,
        private ?IEventTypeRepository $eventTypeRepository = null,
        private ?ILocationRepository $locationRepository = null,
        private ?IHallRepository $hallRepository = null,
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ITicketRepository $ticketRepository = null,
        private ?IFestivalPassRepository $festivalPassRepository = null,
        private ?ITicketTypeRepository $ticketTypeRepository = null,
        private ?IImageService $imageService = null,
        ?CmsEventMapper $eventMapper = null,
        ?CmsEventMediaMapper $mediaMapper = null,
        ?CmsEventValidationMapper $validationMapper = null,
        ?CmsEventPageMapper $pageMapper = null,
        ?CmsEventSessionMapper $sessionMapper = null,
    ) {
        $this->eventService = $this->eventService ?? new EventService();
        $this->eventTypeRepository = $this->eventTypeRepository ?? new EventTypeRepository();
        $this->locationRepository = $this->locationRepository ?? new LocationRepository();
        $this->hallRepository = $this->hallRepository ?? new HallRepository();
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
        $this->ticketRepository = $this->ticketRepository ?? new TicketRepository();
        $this->festivalPassRepository = $this->festivalPassRepository ?? new FestivalPassRepository();
        $this->ticketTypeRepository = $this->ticketTypeRepository ?? new TicketTypeRepository();
        $this->imageService = $this->imageService ?? new ImageService();
        $this->mediaMapper = $mediaMapper ?? new CmsEventMediaMapper($this->imageService);
        $this->eventMapper = $eventMapper ?? new CmsEventMapper(
            $this->pageRepository,
            $this->pageSectionRepository,
            $this->eventTypeRepository,
            $this->locationRepository,
            $this->hallRepository,
            $this->ticketTypeRepository,
        );
        $this->validationMapper = $validationMapper ?? new CmsEventValidationMapper(
            $this->eventService,
            $this->eventTypeRepository,
            $this->locationRepository,
            $this->hallRepository,
            $this->ticketTypeRepository,
            $this->mediaMapper,
        );
        $this->pageMapper = $pageMapper ?? new CmsEventPageMapper($this->pageRepository, $this->pageSectionRepository);
        $this->sessionMapper = $sessionMapper ?? new CmsEventSessionMapper(
            $this->sessionRepository,
            $this->ticketRepository,
            $this->festivalPassRepository,
            $this->ticketTypeRepository,
        );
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

    // Builds one empty typed event form input for the admin create flow.
    public function buildEmptyEventFormInput(?int $eventTypeId = null): CmsEventFormInput
    {
        return CmsEventFormInput::empty($this->sessionMapper->getTicketTypes(), $eventTypeId);
    }

    // Builds typed event form input from the posted admin request and uploaded files.
    public function buildEventFormInputFromRequest(array $request, array $files = []): CmsEventFormInput
    {
        $ticketTypes = $this->sessionMapper->getTicketTypes();
        $ticketTypesById = [];

        foreach ($ticketTypes as $ticketType) {
            if ($ticketType->id !== null) {
                $ticketTypesById[$ticketType->id] = $ticketType;
            }
        }

        return CmsEventFormInput::fromRequest($request, $files, $ticketTypesById, $ticketTypes);
    }

    // Builds the event form input with the event and session mappers so edit screens reuse one typed source.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput
    {
        return $this->eventMapper->mapFormInput(
            $event,
            $event->id !== null ? $this->sessionMapper->mapSessionsForEvent($event->id) : [],
            $this->sessionMapper->mapPassesForEventType($event->event_type_id),
        );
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
        $this->sessionMapper->syncSessions($eventId, $input->sessions);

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
        $this->sessionMapper->syncSessions($eventId, $input->sessions);
        $this->sessionMapper->syncPasses($freshEvent->event_type_id, $input->passes);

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

