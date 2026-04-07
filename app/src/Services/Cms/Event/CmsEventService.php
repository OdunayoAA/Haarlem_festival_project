<?php

namespace App\Services\Cms\Event;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Mappers\CmsMapper\CmsEventMapper;
use App\Mappers\CmsMapper\CmsEventMediaMapper;
use App\Mappers\CmsMapper\CmsEventMediaSchemaMapper;
use App\Models\Cms\CmsEventEditorState;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Event;
use App\Mappers\CmsMapper\CmsEventSessionFormMapper;
use App\Mappers\CmsMapper\CmsEventSessionModelMapper;
use App\Repositories\EventType\EventTypeRepository;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Order\OrderItemRepository;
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
use App\Services\Artist\ArtistService;
use App\Services\Artist\IArtistService;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Image\ImageService;

final class CmsEventService implements ICmsEventService
{
    private CmsEventMapper $eventMapper;
    private CmsEventMediaMapper $mediaMapper;
    private CmsEventMediaSchemaMapper $mediaSchemaMapper;
    private ICmsEventValidator $validator;
    private ICmsEventPageSyncService $pageSyncService;
    private ICmsEventSessionSyncService $sessionSyncService;

    public static function createDefault(): self
    {
        $eventService = EventService::createDefault();
        $eventTypeRepository = new EventTypeRepository();
        $locationRepository = new LocationRepository();
        $hallRepository = new HallRepository();
        $pageRepository = new PageRepository();
        $pageSectionRepository = new PageSectionRepository();
        $sessionRepository = new SessionRepository();
        $ticketRepository = new TicketRepository();
        $festivalPassRepository = new FestivalPassRepository();
        $ticketTypeRepository = new TicketTypeRepository();
        $artistService = ArtistService::createDefault();
        $imageService = new ImageService();
        $orderItemRepository = new OrderItemRepository();
        $cmsPageService = \App\Services\Cms\Page\CmsPageService::createDefault();
        $cmsPageEditorService = CmsPageEditorService::createDefault($cmsPageService);
        $mediaSchemaMapper = new CmsEventMediaSchemaMapper();
        $mediaMapper = new CmsEventMediaMapper($imageService);

        return new self(
            eventService: $eventService,
            eventTypeRepository: $eventTypeRepository,
            locationRepository: $locationRepository,
            hallRepository: $hallRepository,
            pageRepository: $pageRepository,
            pageSectionRepository: $pageSectionRepository,
            sessionRepository: $sessionRepository,
            ticketRepository: $ticketRepository,
            festivalPassRepository: $festivalPassRepository,
            ticketTypeRepository: $ticketTypeRepository,
            artistService: $artistService,
            imageService: $imageService,
            cmsPageEditorService: $cmsPageEditorService,
            eventMapper: new CmsEventMapper(
                $pageRepository,
                $pageSectionRepository,
                $eventTypeRepository,
                $locationRepository,
                $hallRepository,
                $ticketTypeRepository,
                $artistService,
                $mediaSchemaMapper,
            ),
            mediaMapper: $mediaMapper,
            mediaSchemaMapper: $mediaSchemaMapper,
            validator: new CmsEventValidator(
                $eventService,
                $eventTypeRepository,
                $locationRepository,
                $hallRepository,
                $ticketTypeRepository,
                $artistService,
                $pageRepository,
                $mediaMapper,
            ),
            pageSyncService: new CmsEventPageSyncService($pageRepository, $pageSectionRepository),
            sessionSyncService: new CmsEventSessionSyncService(
                $sessionRepository,
                $ticketRepository,
                $festivalPassRepository,
                $ticketTypeRepository,
                $artistService,
                $orderItemRepository,
                new CmsEventSessionFormMapper(),
                new CmsEventSessionModelMapper(),
            ),
        );
    }

    public function __construct(
        private IEventService $eventService,
        private IEventTypeRepository $eventTypeRepository,
        private ILocationRepository $locationRepository,
        private IHallRepository $hallRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private ISessionRepository $sessionRepository,
        private ITicketRepository $ticketRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private IArtistService $artistService,
        private IImageService $imageService,
        private ICmsPageEditorService $cmsPageEditorService,
        CmsEventMapper $eventMapper,
        CmsEventMediaMapper $mediaMapper,
        CmsEventMediaSchemaMapper $mediaSchemaMapper,
        ICmsEventValidator $validator,
        ICmsEventPageSyncService $pageSyncService,
        ICmsEventSessionSyncService $sessionSyncService,
    ) {
        $this->eventMapper = $eventMapper;
        $this->mediaMapper = $mediaMapper;
        $this->mediaSchemaMapper = $mediaSchemaMapper;
        $this->validator = $validator;
        $this->pageSyncService = $pageSyncService;
        $this->sessionSyncService = $sessionSyncService;
    }

    // Loads every managed event with the event mapper so the CMS can render the event library. //
    public function getManagedEvents(): array
    {
        return $this->eventMapper->mapManagedEvents($this->eventService->findAll());
    }

    // Loads the shared metadata needed to build the CMS event form. //
    public function getEventFormOptions(): CmsEventFormOptions
    {
        return $this->eventMapper->mapFormOptions();
    }

    // Loads the clean create-state used by the event CMS form. //
    public function getCreateFormState(?int $eventTypeId = null): CmsEventEditorState
    {
        return $this->formState(null, $this->emptyInput($eventTypeId), CmsEventFormErrors::empty(), $this->templateDetailBlocks($eventTypeId));
    }

    // Loads the clean edit-state used by the event CMS form. //
    public function getEditFormState(int $eventId): CmsEventEditorState
    {
        $event = $this->requireEvent($eventId, 'Event not found.');

        return $this->formState($eventId, $this->formInputFromEvent($event), CmsEventFormErrors::empty(), $this->detailBlocksForEvent($event));
    }

    // Builds the submitted create-state used by the event CMS form. //
    public function getSubmittedCreateFormState(array $request, array $files): CmsEventEditorState
    {
        $input = $this->requestInput($request, $files);

        return $this->submittedState(null, $input, $request, $files);
    }

    // Builds the submitted edit-state used by the event CMS form. //
    public function getSubmittedEditFormState(int $eventId, array $request, array $files): CmsEventEditorState
    {
        return $this->submittedState($eventId, $this->requestInput($request, $files), $request, $files);
    }

    // Creates one event from the typed CMS editor state. //
    public function createEvent(CmsEventEditorState $state, int $createdBy): int
    {
        $this->ensureSavable($state);
        $event = $this->createStoredEvent($state->input, $createdBy);
        $this->pageSyncService->ensureDetailPageForEvent($event, $createdBy);
        $this->syncDetailBlocks($event, $state->detailBlocks);
        $this->sessionSyncService->syncSessions((int) $event->id, $state->input->sessions);

        return (int) $event->id;
    }

    // Updates one event from the typed CMS editor state. //
    public function updateEvent(CmsEventEditorState $state): bool
    {
        $eventId = $this->requireStateId($state);
        $existingEvent = $this->requireEvent($eventId, 'Event not found.');
        $this->ensureSavable($state);
        $event = $this->updateStoredEvent($existingEvent, $state->input);
        $this->pageSyncService->ensureDetailPageForEvent($event, $existingEvent->created_by);
        $this->syncDetailBlocks($event, $state->detailBlocks);
        $this->syncEventRelations($event, $state->input);

        return true;
    }

    // Deletes one event and its linked shared CMS records. //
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
        $this->pageSyncService->deleteDetailPageForEvent($event);

        return $this->eventService->delete($eventId);
    }

    // Builds the submitted editor state so the controller can re-render the same typed form after validation errors. //
    private function submittedState(?int $eventId, CmsEventFormInput $input, array $request, array $files): CmsEventEditorState
    {
        $event = $eventId !== null ? $this->requireEvent($eventId, 'Event not found.') : null;
        $detailBlocks = $event !== null
            ? $this->submittedDetailBlocksForEvent($event, $request, $files)
            : $this->submittedTemplateDetailBlocks($input->eventTypeId, $request, $files);

        return $this->formState($eventId, $input, $this->validator->validate($input, $eventId), $detailBlocks);
    }

    // Builds the typed event editor state used by the CMS create and edit screens. //
    private function formState(?int $eventId, CmsEventFormInput $input, CmsEventFormErrors $errors, array $detailBlocks): CmsEventEditorState
    {
        return new CmsEventEditorState(
            id: $eventId,
            input: $input,
            options: $this->eventMapper->mapFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );
    }

    // Builds one empty typed event form input for the admin create flow. //
    private function emptyInput(?int $eventTypeId): CmsEventFormInput
    {
        return CmsEventFormInput::empty(
            ticketTypes: $this->sessionSyncService->getTicketTypes(),
            eventTypeId: $eventTypeId,
            mediaSlotDefinitions: $this->mediaSchemaMapper->mapForEventTypeId($eventTypeId),
        );
    }

    // Builds typed event form input from the posted admin request and uploaded files. //
    private function requestInput(array $request, array $files): CmsEventFormInput
    {
        $ticketTypes = $this->sessionSyncService->getTicketTypes();
        $eventTypeId = $this->submittedEventTypeId($request);

        return CmsEventFormInput::fromRequest(
            request: $request,
            files: $files,
            ticketTypesById: $this->ticketTypesById($ticketTypes),
            ticketTypes: $ticketTypes,
            mediaSlotDefinitions: $this->mediaSchemaMapper->mapForEventTypeId($eventTypeId),
        );
    }

    // Builds the event form input with the event and session mappers so edit screens reuse one typed source. //
    private function formInputFromEvent(Event $event): CmsEventFormInput
    {
        $input = $this->eventMapper->mapFormInput(
            $event,
            $event->id !== null ? $this->sessionSyncService->mapSessionsForEvent($event->id) : [],
            $this->sessionSyncService->mapPassesForEventType($event->event_type_id),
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

    // Builds the clean detail-page blocks used by the selected event create form. //
    private function templateDetailBlocks(?int $eventTypeId): array
    {
        $pageDefinitionId = $this->detailPageDefinitionId($eventTypeId);

        return $pageDefinitionId !== null ? $this->cmsPageEditorService->buildTemplateBlocks($pageDefinitionId) : [];
    }

    // Builds the stored detail-page blocks used by the selected event edit form. //
    private function detailBlocksForEvent(Event $event): array
    {
        $page = $this->requireDetailPage($event);

        return $page !== null ? $this->cmsPageEditorService->buildPageBlocks($page) : [];
    }

    // Builds the submitted detail-page blocks used by the selected event edit form. //
    private function submittedDetailBlocksForEvent(Event $event, array $request, array $files): array
    {
        $page = $this->requireDetailPage($event);

        return $page !== null ? $this->cmsPageEditorService->buildSubmittedPageBlocks($page, $request, $files) : [];
    }

    // Builds the submitted detail-page blocks used by the selected event create form. //
    private function submittedTemplateDetailBlocks(?int $eventTypeId, array $request, array $files): array
    {
        $pageDefinitionId = $this->detailPageDefinitionId($eventTypeId);

        return $pageDefinitionId !== null ? $this->cmsPageEditorService->buildSubmittedTemplateBlocks($pageDefinitionId, $request, $files) : [];
    }

    // Creates one stored event and syncs its shared media immediately. //
    private function createStoredEvent(CmsEventFormInput $input, int $createdBy): Event
    {
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, null);
        $eventId = $this->eventService->create($this->eventMapper->mapEvent($input, $createdBy, null, $mediaPaths));
        $event = $this->requireEvent($eventId, 'The event was created but could not be loaded afterwards.');
        $this->syncEventMedia($event, $input, $mediaPaths);

        return $event;
    }

    // Updates one stored event and syncs its shared media immediately. //
    private function updateStoredEvent(Event $existingEvent, CmsEventFormInput $input): Event
    {
        $mediaPaths = $this->mediaMapper->resolveMediaPaths($input, $existingEvent);
        $this->eventService->update($this->eventMapper->mapEvent($input, $existingEvent->created_by, $existingEvent, $mediaPaths));
        $event = $this->requireEvent((int) $existingEvent->id, 'The updated event could not be loaded afterwards.');
        $this->syncEventMedia($event, $input, $mediaPaths);

        return $event;
    }

    /**
     * @param array<string, string> $mediaPaths
     */
    // Syncs the stored card media and template media slots for one event. //
    private function syncEventMedia(Event $event, CmsEventFormInput $input, array $mediaPaths): void
    {
        $slotPaths = $this->mediaMapper->resolveSlotPaths($input->mediaSlots);
        $this->mediaMapper->syncSharedEventImages($event, $mediaPaths);
        $this->mediaMapper->syncEventMediaSlots($event, $slotPaths);
    }

    // Syncs the stored sessions and shared passes for one saved event. //
    private function syncEventRelations(Event $event, CmsEventFormInput $input): void
    {
        $eventId = (int) ($event->id ?? 0);
        $this->sessionSyncService->syncSessions($eventId, $input->sessions);
        $resolvedPasses = $this->mediaMapper->resolvePassInputs($input->passes, $this->sessionSyncService->mapPassesForEventType($event->event_type_id));
        $this->sessionSyncService->syncPasses($event->event_type_id, $resolvedPasses);
    }

    /**
     * @param array $detailBlocks
     */
    // Syncs the submitted detail-page blocks onto the linked event page when that event type owns one. //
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

    // Guards the CMS event save flow so invalid editor states never reach storage. //
    private function ensureSavable(CmsEventEditorState $state): void
    {
        if ($state->hasErrors()) {
            throw new ValidationException($this->firstStateMessage($state));
        }
    }

    // Resolves the first business message that should be shown for a failed event save. //
    private function firstStateMessage(CmsEventEditorState $state): string
    {
        if ($state->errors->hasAny()) {
            return $state->errors->firstMessage();
        }

        foreach ($state->detailBlocks as $detailBlock) {
            if ($detailBlock->errors->hasAny()) {
                return $detailBlock->errors->firstMessage();
            }
        }

        return 'The event could not be saved.';
    }

    // Loads one event or throws the business-rule message used by the CMS. //
    private function requireEvent(int $eventId, string $message): Event
    {
        $event = $this->eventService->findById($eventId);

        if ($event === null) {
            throw new NotFoundException($message);
        }

        return $event;
    }

    // Resolves the stored detail-page definition id for the selected event type when it owns event pages. //
    private function detailPageDefinitionId(?int $eventTypeId): ?int
    {
        if ($eventTypeId === null || $eventTypeId === EventType::Dance->id()) {
            return null;
        }

        $pageDefinitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($pageDefinitionId === null) {
            throw new ConflictException('The selected event type is missing its detail-page template.');
        }

        return $pageDefinitionId;
    }

    // Loads the linked detail page for the selected event after ensuring it exists. //
    private function requireDetailPage(Event $event): ?\App\Models\Page
    {
        if ($event->event_type_id === EventType::Dance->id()) {
            return null;
        }

        $this->pageSyncService->ensureDetailPageForEvent($event, $event->created_by);
        $page = $this->pageRepository->findByEventId((int) ($event->id ?? 0));

        if ($page === null) {
            throw new NotFoundException('The linked detail page could not be loaded for this event.');
        }

        return $page;
    }

    // Loads the required event id from the typed editor state. //
    private function requireStateId(CmsEventEditorState $state): int
    {
        if ($state->id === null) {
            throw new NotFoundException('Event not found.');
        }

        return $state->id;
    }

    /**
     * @param array<int, \App\Models\TicketType> $ticketTypes
     * @return array<int, \App\Models\TicketType>
     */
    // Builds the ticket-type lookup used by the submitted event form parser. //
    private function ticketTypesById(array $ticketTypes): array
    {
        $ticketTypesById = [];

        foreach ($ticketTypes as $ticketType) {
            if ($ticketType->id !== null) {
                $ticketTypesById[$ticketType->id] = $ticketType;
            }
        }

        return $ticketTypesById;
    }

    // Resolves the selected event type from the submitted event form payload. //
    private function submittedEventTypeId(array $request): ?int
    {
        return isset($request['event_type_id']) && ctype_digit((string) $request['event_type_id'])
            ? (int) $request['event_type_id']
            : null;
    }
}

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
