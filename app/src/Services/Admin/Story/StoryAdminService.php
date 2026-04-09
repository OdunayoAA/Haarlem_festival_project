<?php

namespace App\Services\Admin\Story;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Mappers\Story\StoryLandingRequestMapper;
use App\Mappers\Story\StoryLandingSectionMapper;
use App\Mappers\Story\StoryEventFormMapper;
use App\Mappers\Story\StorySessionMapper;
use App\Models\Admin\Event\AdminEventSummary;
use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Admin\Story\StoryEventFormErrors;
use App\Models\Admin\Story\StoryEventFormInput;
use App\Models\Admin\Story\StoryEventFormOptions;
use App\Models\Admin\Story\StoryEventFormState;
use App\Models\Admin\Story\StoryLandingPageState;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Event\Event;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Repositories\TicketType\TicketTypeRepository;
use App\Services\Admin\Support\AdminUploadStorage;
use App\Services\Session\ISessionService;
use App\Services\Session\SessionService;

final class StoryAdminService implements IStoryAdminService
{
    private const LANDING_CODE = 'landing-stories';

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new EventRepository(),
            new LocationRepository(),
            new TicketTypeRepository(),
            SessionService::createDefault(),
            new StorySessionMapper(),
            new StoryEventValidator(),
            $uploads,
            new StoryLandingSectionMapper(),
            new StoryLandingRequestMapper($uploads),
            new StoryEventFormMapper($uploads),
            StoryDetailPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private IEventRepository $eventRepository,
        private ILocationRepository $locationRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private ISessionService $sessionService,
        private StorySessionMapper $sessionMapper,
        private StoryEventValidator $validator,
        private AdminUploadStorage $uploads,
        private StoryLandingSectionMapper $landingSections,
        private StoryLandingRequestMapper $landingRequests,
        private StoryEventFormMapper $formMapper,
        private IStoryDetailPageService $detailPages,
    ) {}

    // Get: Loads the Story landing page state. //
    public function getLandingPageState(): StoryLandingPageState
    {
        $page = $this->loadLandingPage();
        return new StoryLandingPageState(trim((string) ($page->title ?? '')), trim((string) ($page->slug ?? '')), $this->landingSections->toInput($this->loadLandingSections((int) $page->id)));
    }

    // Post: Updates the Story landing page state. //
    public function updateLandingPage(array $post, array $files): StoryLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Get: Loads one Story detail page state. //
    public function getEventDetailPageState(int $eventId): StoryDetailPageState
    {
        return $this->detailPages->getEventDetailPageState($eventId);
    }

    // Post: Updates one Story detail page state. //
    public function updateEventDetailPage(int $eventId, array $post, array $files): StoryDetailPageState
    {
        return $this->detailPages->updateEventDetailPage($eventId, $post, $files);
    }

    // Get: Loads the Story event list. //
    public function listStoryEvents(): array
    {
        return array_map(fn(Event $event): AdminEventSummary => $this->buildEventSummary($event), $this->eventRepository->findEventsByTypeSlug(EventType::Stories->value));
    }

    // Get: Loads the Story create-event state. //
    public function getCreateEventFormState(): StoryEventFormState
    {
        return $this->buildEventFormState(null, $this->newEmptyEventFormInput(), new StoryEventFormErrors());
    }

    // Post: Loads the submitted Story create-event state. //
    public function buildCreateEventFormStateFromRequest(array $post, array $files): StoryEventFormState
    {
        return $this->buildSubmittedEventFormState(null, null, $post, $files);
    }

    // Get: Loads one Story edit-event state. //
    public function getEditEventFormState(int $eventId): StoryEventFormState
    {
        $event = $this->loadStoryEventOrFail($eventId);
        return $this->buildEventFormState((int) $event->id, $this->mapStoredEventToFormInput($event), new StoryEventFormErrors());
    }

    // Post: Loads the submitted Story edit-event state. //
    public function buildEditEventFormStateFromRequest(int $eventId, array $post, array $files): StoryEventFormState
    {
        return $this->buildSubmittedEventFormState($eventId, $this->loadStoryEventOrFail($eventId), $post, $files);
    }

    // Post: Stores one Story event. //
    public function createStoryEvent(StoryEventFormState $state, int $userId): int
    {
        $input = $this->resolveStoredEventInput($state->input, $this->newEmptyEventFormInput());
        $eventId = $this->eventRepository->createEvent($this->toEventModel(null, $input, $userId));
        $event = $this->loadStoryEventOrFail($eventId);
        $this->saveSessions($eventId, $input);
        $this->detailPages->createEventDetailPage($event, $userId);
        return $eventId;
    }

    // Post: Updates one Story event. //
    public function updateStoryEvent(StoryEventFormState $state): bool
    {
        $event = $this->loadStoryEventOrFail((int) $state->id);
        $input = $this->resolveStoredEventInput($state->input, $this->mapStoredEventToFormInput($event));
        $saved = $this->eventRepository->updateEvent($this->toEventModel((int) $event->id, $input, $event->created_by));
        $updated = $this->toEventModel((int) $event->id, $input, $event->created_by);
        $this->saveSessions((int) $event->id, $input);
        $this->detailPages->syncEventDetailPageMeta($updated);
        return $saved;
    }

    // Post: Deletes one Story event. //
    public function deleteStoryEvent(int $eventId): void
    {
        $event = $this->loadStoryEventOrFail($eventId);
        $this->detailPages->deleteEventDetailPage((int) $event->id);
        $this->eventRepository->deleteEventById((int) $event->id);
    }

    // Loads the Story landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the editable Story landing sections. //
    private function loadLandingSections(int $pageId): array
    {
        return $this->sectionsByType($this->pageSectionRepository->findPageSectionsByPageId($pageId));
    }

    // Maps one page section list by type. //
    private function sectionsByType(array $sections): array
    {
        $items = [];
        foreach ($sections as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Stores the updated Story landing sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->updatePageSection($section);
        }
    }

    // Stores one Story landing image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Builds one Story form state. //
    private function buildEventFormState(?int $eventId, StoryEventFormInput $input, StoryEventFormErrors $errors): StoryEventFormState
    {
        return new StoryEventFormState($eventId, $input, $this->loadEventFormOptions(), $errors);
    }

    // Builds one submitted Story form state. //
    private function buildSubmittedEventFormState(?int $eventId, ?Event $event, array $post, array $files): StoryEventFormState
    {
        $stored = $event === null ? $this->newEmptyEventFormInput() : $this->mapStoredEventToFormInput($event);
        $input = $this->formMapper->fromRequest($post, $files, $stored, $this->ticketTypeRepository->findAllTicketTypes());
        return $this->buildEventFormState($eventId, $input, $this->validator->validate($input, $this->loadEventFormOptions()));
    }

    // Loads the Story event form options. //
    private function loadEventFormOptions(): StoryEventFormOptions
    {
        return new StoryEventFormOptions($this->locationRepository->findAllLocations(), $this->ticketTypeRepository->findAllTicketTypes());
    }

    // Builds one empty Story event input. //
    private function newEmptyEventFormInput(): StoryEventFormInput
    {
        return new StoryEventFormInput('', '', '', []);
    }

    // Loads one Story event or fails safely. //
    private function loadStoryEventOrFail(int $eventId): Event
    {
        $event = $this->eventRepository->findEventById($eventId);
        if ($event !== null && $event->event_type_id === EventType::Stories->id()) {
            return $event;
        }
        throw new NotFoundException('The selected story event could not be found.');
    }

    // Maps one stored Story event into typed input. //
    private function mapStoredEventToFormInput(Event $event): StoryEventFormInput
    {
        $sessions = $this->sessionService->findStorySessions((int) $event->id, $this->ticketTypeRepository->findAllTicketTypes());
        return $this->formMapper->fromEvent($event, $this->sessionMapper->fromSessionService($sessions));
    }

    // Stores the uploaded Story card image when one is posted. //
    private function resolveStoredEventInput(StoryEventFormInput $input, StoryEventFormInput $stored): StoryEventFormInput
    {
        $hero = $input->heroImageUpload->isUploaded() ? $this->uploads->storeUploadedFile($input->heroImageUpload) : $stored->heroImage;
        return new StoryEventFormInput($input->title, $input->description, $hero, $input->sessions, $input->heroImageUpload);
    }

    // Stores the Story sessions for one event. //
    private function saveSessions(int $eventId, StoryEventFormInput $input): void
    {
        $this->sessionService->saveStorySessions($eventId, $this->sessionMapper->toSessionService($input->sessions));
    }

    // Maps one Story input back into the stored event model. //
    private function toEventModel(?int $eventId, StoryEventFormInput $input, int $userId): Event
    {
        return new Event($eventId, EventType::Stories->id(), $input->title, $input->derivedSlug(), $input->description !== '' ? $input->description : null, $input->heroImage !== '' ? $input->heroImage : null, $userId);
    }

    // Builds one Story event summary row. //
    private function buildEventSummary(Event $event): AdminEventSummary
    {
        $page = $this->pageRepository->findPageByEventId((int) ($event->id ?? 0));
        $count = $page?->id === null ? 0 : count($this->pageSectionRepository->findPageSectionsByPageId($page->id));
        return new AdminEventSummary($event, $page?->id, $count);
    }

    // Converts one form value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}

