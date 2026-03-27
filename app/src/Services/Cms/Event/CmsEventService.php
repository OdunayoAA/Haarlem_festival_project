<?php

namespace App\Services\Cms\Event;

use App\Enum\EventType;
use App\Exceptions\CmsEventException;
use App\Mappers\CmsMapper\CmsEventMapper;
use App\Mappers\CmsMapper\CmsEventMediaMapper;
use App\Mappers\CmsMapper\CmsEventMediaSchemaMapper;
use App\Mappers\CmsMapper\CmsEventPageMapper;
use App\Mappers\CmsMapper\CmsEventSessionMapper;
use App\Mappers\CmsMapper\CmsEventValidationMapper;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsSectionFormState;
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
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;

final class CmsEventService implements ICmsEventService
{
    private CmsEventMapper $eventMapper;
    private CmsEventMediaMapper $mediaMapper;
    private CmsEventMediaSchemaMapper $mediaSchemaMapper;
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
        private ?ICmsPageEditorService $cmsPageEditorService = null,
        ?CmsEventMapper $eventMapper = null,
        ?CmsEventMediaMapper $mediaMapper = null,
        ?CmsEventMediaSchemaMapper $mediaSchemaMapper = null,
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
        $this->cmsPageEditorService = $this->cmsPageEditorService ?? new CmsPageEditorService();
        $this->mediaSchemaMapper = $mediaSchemaMapper ?? new CmsEventMediaSchemaMapper();
        $this->mediaMapper = $mediaMapper ?? new CmsEventMediaMapper($this->imageService);
        $this->eventMapper = $eventMapper ?? new CmsEventMapper(
            $this->pageRepository,
            $this->pageSectionRepository,
            $this->eventTypeRepository,
            $this->locationRepository,
            $this->hallRepository,
            $this->ticketTypeRepository,
            $this->mediaSchemaMapper,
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
        return $this->eventMapper->mapManagedEvents($this->eventService->findAll());
    }

    // Loads one event by id for the admin edit flow.
    public function getEventById(int $id): ?Event
    {
        return $this->eventService->findById($id);
    }

    // Loads the event form options with the event mapper so the CMS form stays DB-driven.
    public function getEventFormOptions(): CmsEventFormOptions
    {
        return $this->eventMapper->mapFormOptions();
    }

    // Builds one empty typed event form input for the admin create flow.
    public function buildEmptyEventFormInput(?int $eventTypeId = null): CmsEventFormInput
    {
        return CmsEventFormInput::empty(
            ticketTypes: $this->sessionMapper->getTicketTypes(),
            eventTypeId: $eventTypeId,
            mediaSlotDefinitions: $this->mediaSchemaMapper->mapForEventTypeId($eventTypeId),
        );
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable detail-page blocks for the selected create-event event type.
    public function buildDetailBlocksForCreate(?int $eventTypeId): array
    {
        $pageDefinitionId = $this->detailPageDefinitionId($eventTypeId);

        return $pageDefinitionId !== null
            ? $this->cmsPageEditorService->buildTemplateBlocks($pageDefinitionId)
            : [];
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

        $eventTypeId = isset($request['event_type_id']) && ctype_digit((string) $request['event_type_id'])
            ? (int) $request['event_type_id']
            : null;

        return CmsEventFormInput::fromRequest(
            request: $request,
            files: $files,
            ticketTypesById: $ticketTypesById,
            ticketTypes: $ticketTypes,
            mediaSlotDefinitions: $this->mediaSchemaMapper->mapForEventTypeId($eventTypeId),
        );
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted detail-page blocks for the selected create-event event type.
    public function buildSubmittedDetailBlocksForCreate(CmsEventFormInput $input, array $request, array $files): array
    {
        $pageDefinitionId = $this->detailPageDefinitionId($input->eventTypeId);

        return $pageDefinitionId !== null
            ? $this->cmsPageEditorService->buildSubmittedTemplateBlocks($pageDefinitionId, $request, $files)
            : [];
    }

    // Builds the event form input with the event and session mappers so edit screens reuse one typed source.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput
    {
        $input = $this->eventMapper->mapFormInput(
            $event,
            $event->id !== null ? $this->sessionMapper->mapSessionsForEvent($event->id) : [],
            $this->sessionMapper->mapPassesForEventType($event->event_type_id),
        );

        return new CmsEventFormInput(
            eventTypeId: $input->eventTypeId,
            title: $input->title,
            description: $input->description,
            heroImage: $input->heroImage,
            promoVideoUrl: $input->promoVideoUrl,
            promoVideoThumbnail: $input->promoVideoThumbnail,
            sessions: $input->sessions,
            passes: $input->passes,
            mediaSlots: $event->id !== null
                ? $this->mediaMapper->mapStoredMediaSlots($event->id, $this->mediaSchemaMapper->mapForEventTypeId($event->event_type_id))
                : [],
        );
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable detail-page blocks for one stored event.
    public function buildDetailBlocksFromEvent(Event $event): array
    {
        $page = $this->requireDetailPage($event);

        return $page !== null ? $this->cmsPageEditorService->buildPageBlocks($page) : [];
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted detail-page blocks for one stored event.
    public function buildSubmittedDetailBlocksFromEvent(int $eventId, array $request, array $files): array
    {
        $event = $this->requireEvent($eventId, 'Event not found.');
        $page = $this->requireDetailPage($event);

        return $page !== null ? $this->cmsPageEditorService->buildSubmittedPageBlocks($page, $request, $files) : [];
    }

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Tells the controller whether the submitted event detail-page blocks contain validation errors.
    public function detailBlocksHaveErrors(array $detailBlocks): bool
    {
        return $this->cmsPageEditorService->hasErrors($detailBlocks);
    }

    // Validates the event form input with the event validation mapper.
    public function validateEventFormInput(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors
    {
        return $this->validationMapper->validate($input, $eventId);
    }

    // Creates one event with the validation, media, event, and page mappers.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy, array $detailBlocks = []): int
    {
        $this->assertValidInput($input);
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, null);
        $eventId = $this->eventService->create($this->eventMapper->mapEvent($input, $createdBy, null, $mediaPaths));
        $createdEvent = $this->requireEvent($eventId, 'The event was created but could not be loaded afterwards.');
        $slotPaths = $this->mediaMapper->resolveSlotPaths($input->mediaSlots);
        $this->mediaMapper->syncSharedEventImages($createdEvent, $mediaPaths);
        $this->mediaMapper->syncEventMediaSlots($createdEvent, $slotPaths);
        $this->pageMapper->ensureDetailPageForEvent($createdEvent, $createdBy);
        $this->syncDetailBlocks($createdEvent, $detailBlocks);
        $this->sessionMapper->syncSessions($eventId, $input->sessions);

        return $eventId;
    }

    // Updates one event with the validation, media, event, and page mappers.
    public function updateEventFromInput(int $eventId, CmsEventFormInput $input, array $detailBlocks = []): bool
    {
        $existingEvent = $this->requireEvent($eventId, 'Event not found.');
        $this->assertValidInput($input, $eventId);
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, $existingEvent);
        $result = $this->eventService->update($this->eventMapper->mapEvent($input, $existingEvent->created_by, $existingEvent, $mediaPaths));
        $freshEvent = $this->requireEvent($eventId, 'The updated event could not be loaded afterwards.');
        $slotPaths = $this->mediaMapper->resolveSlotPaths($input->mediaSlots);
        $this->mediaMapper->syncSharedEventImages($freshEvent, $mediaPaths);
        $this->mediaMapper->syncEventMediaSlots($freshEvent, $slotPaths);
        $this->pageMapper->ensureDetailPageForEvent($freshEvent, $existingEvent->created_by);
        $this->syncDetailBlocks($freshEvent, $detailBlocks);
        $this->sessionMapper->syncSessions($eventId, $input->sessions);
        $resolvedPasses = $this->mediaMapper->resolvePassInputs(
            $input->passes,
            $this->sessionMapper->mapPassesForEventType($freshEvent->event_type_id),
        );
        $this->sessionMapper->syncPasses($freshEvent->event_type_id, $resolvedPasses);

        return $result;
    }

    // Deletes one event and its linked shared CMS records.
    public function deleteEvent(int $eventId): bool
    {
        $event = $this->requireEvent($eventId, 'Event not found.');

        foreach ($this->sessionRepository->findByEventId($eventId) as $session) {
            if (($session->id ?? 0) > 0) {
                $this->ticketRepository->deleteBySessionId((int) $session->id);
            }
        }

        $this->sessionRepository->deleteByEventId($eventId);
        $this->imageService->deleteByEventId($eventId);
        $this->pageMapper->deleteDetailPageForEvent($event);

        return $this->eventService->delete($eventId);
    }

    // Throws the first business validation message when the CMS event form is not valid.
    private function assertValidInput(CmsEventFormInput $input, ?int $eventId = null): void
    {
        $errors = $this->validationMapper->validate($input, $eventId);

        if ($errors->hasAny()) {
            throw new CmsEventException($errors->firstMessage());
        }
    }

    // Loads one event or throws the business-rule message used by the CMS.
    private function requireEvent(int $eventId, string $message): Event
    {
        $event = $this->eventService->findById($eventId);

        if ($event === null) {
            throw new CmsEventException($message);
        }

        return $event;
    }

    // Resolves the stored detail-page definition id for the selected event type when it owns event pages.
    private function detailPageDefinitionId(?int $eventTypeId): ?int
    {
        if ($eventTypeId === null || $eventTypeId === EventType::Dance->id()) {
            return null;
        }

        $pageDefinitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($pageDefinitionId === null) {
            throw new CmsEventException('The selected event type is missing its detail-page template.');
        }

        return $pageDefinitionId;
    }

    // Loads the linked detail page for the selected event after ensuring it exists.
    private function requireDetailPage(Event $event): ?\App\Models\Page
    {
        if ($event->event_type_id === EventType::Dance->id()) {
            return null;
        }

        $this->pageMapper->ensureDetailPageForEvent($event, $event->created_by);
        $page = $this->pageRepository->findByEventId((int) ($event->id ?? 0));

        if ($page === null) {
            throw new CmsEventException('The linked detail page could not be loaded for this event.');
        }

        return $page;
    }

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Syncs the submitted detail-page blocks onto the linked event page when that event type owns one.
    private function syncDetailBlocks(Event $event, array $detailBlocks): void
    {
        if ($detailBlocks === []) {
            return;
        }

        $page = $this->requireDetailPage($event);

        if ($page !== null) {
            $this->cmsPageEditorService->syncPageBlocks($page, $detailBlocks);
        }
    }
}


