<?php

namespace App\Services\Admin\Event;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Admin\Event\AdminEventFormErrors;
use App\Models\Admin\Event\AdminEventFormInput;
use App\Models\Admin\Event\AdminEventFormOptions;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Event\AdminEventMediaInput;
use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventSummary;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Event\Event;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Image\IImageRepository;
use App\Repositories\Image\ImageRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Repositories\TicketType\TicketTypeRepository;
use App\Services\Session\ISessionService;
use App\Services\Session\SessionService;

final class EventCrudService
{
    public static function createDefault(EventType $eventType): self
    {
        return new self(
            $eventType,
            new EventRepository(),
            new LocationRepository(),
            new HallRepository(),
            new TicketTypeRepository(),
            new ArtistRepository(),
            new ImageRepository(),
            new PageRepository(),
            new PageSectionRepository(),
            EventCrudValidator::createDefault(),
            SessionService::createDefault(),
        );
    }

    public function __construct(
        private EventType $eventType,
        private IEventRepository $eventRepository,
        private ILocationRepository $locationRepository,
        private IHallRepository $hallRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private IArtistRepository $artistRepository,
        private IImageRepository $imageRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private EventCrudValidator $validator,
        private ISessionService $sessionService,
    ) {}

    /**
     * @return AdminEventSummary[]
     */
    // Loads the events managed by one domain-owned event controller. //
    public function getEvents(): array
    {
        return array_map(fn(Event $event): AdminEventSummary => $this->buildEventSummary($event), $this->eventRepository->findEventsByTypeSlug($this->eventType->value));
    }

    // Loads the empty create form state for one event domain. //
    public function getCreateState(): AdminEventFormState
    {
        return $this->buildFormState(null, $this->buildEmptyInput(), new AdminEventFormErrors());
    }

    // Loads one stored event into the edit form state. //
    public function getEditState(int $eventId): AdminEventFormState
    {
        $event = $this->requireEvent($eventId);
        return $this->buildFormState((int) $event->id, $this->mapInput($event), new AdminEventFormErrors());
    }

    // Builds the submitted create form state from the typed request payload. //
    public function getSubmittedCreateState(array $post, array $files): AdminEventFormState
    {
        return $this->buildSubmittedFormState(null, null, $post, $files);
    }

    // Builds the submitted edit form state from the typed request payload. //
    public function getSubmittedEditState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->buildSubmittedFormState($eventId, $this->requireEvent($eventId), $post, $files);
    }

    // Stores one new event and its fixed linked data. //
    public function create(AdminEventFormState $state, int $userId): int
    {
        $input = $this->storeUploadedAssets($state->input, $this->buildEmptyInput());
        $eventId = $this->eventRepository->createEvent($this->toEventModel(null, $input, $userId));
        $event = $this->requireEvent($eventId);
        $this->saveSessions($eventId, $input->sessions);
        $this->syncStoredMediaSlots($eventId, $input->media);
        $this->syncDetailPage($event, $userId);
        return $eventId;
    }

    // Updates one stored event and its fixed linked data. //
    public function update(AdminEventFormState $state): bool
    {
        $event = $this->requireEvent((int) $state->id);
        $input = $this->storeUploadedAssets($state->input, $this->mapInput($event));
        $saved = $this->eventRepository->updateEvent($this->toEventModel((int) $event->id, $input, $event->created_by));
        $this->saveSessions((int) $event->id, $input->sessions);
        $this->syncStoredMediaSlots((int) $event->id, $input->media);
        $this->syncDetailPage($this->requireEvent((int) $event->id), $event->created_by);
        return $saved;
    }

    // Deletes one stored event and its fixed linked data. //
    public function delete(int $eventId): void
    {
        $event = $this->requireEvent($eventId);
        $this->deleteDetailPage((int) $event->id);
        $this->imageRepository->deleteByEventId((int) $event->id);
        $this->eventRepository->deleteEventById((int) $event->id);
    }

    // Builds the submitted state from one request and the current event. //
    private function buildSubmittedFormState(?int $eventId, ?Event $event, array $post, array $files): AdminEventFormState
    {
        $fallback = $event === null ? $this->buildEmptyInput() : $this->mapInput($event);
        $input = $this->mapRequestToInput($post, $files, $fallback);
        $options = $this->loadFormOptions();
        $errors = $this->validator->validate($input, $options, $this->eventType, $eventId);
        return new AdminEventFormState(id: $eventId, eventType: $this->eventType, input: $input, options: $options, errors: $errors);
    }

    // Builds one typed form state from its parts. //
    private function buildFormState(?int $eventId, AdminEventFormInput $input, AdminEventFormErrors $errors): AdminEventFormState
    {
        return new AdminEventFormState(id: $eventId, eventType: $this->eventType, input: $input, options: $this->loadFormOptions(), errors: $errors);
    }

    // Builds the shared DB-backed options used by the event form. //
    private function loadFormOptions(): AdminEventFormOptions
    {
        return new AdminEventFormOptions(
            locations: $this->locationRepository->findAllLocations(),
            halls: $this->hallRepository->findAllHalls(),
            ticketTypes: $this->ticketTypeRepository->findAllTicketTypes(),
            danceArtists: $this->artistRepository->findForDanceCms(),
        );
    }

    // Builds the empty input used by the create form. //
    private function buildEmptyInput(): AdminEventFormInput
    {
        return new AdminEventFormInput(
            eventTypeId: $this->eventType->id(),
            title: '',
            description: '',
            heroImage: '',
            promoVideoUrl: '',
            promoVideoThumbnail: '',
            sessions: [],
            media: $this->defaultMediaSlots($this->eventType),
        );
    }

    // Loads one stored event or fails with the domain-safe message. //
    private function requireEvent(int $eventId): Event
    {
        $event = $this->eventRepository->findEventById($eventId);

        if ($event === null || $event->event_type_id !== $this->eventType->id()) {
            throw new NotFoundException('The selected ' . strtolower($this->eventType->value) . ' event could not be found.');
        }

        return $event;
    }

    // Maps one stored event into the new typed form input. //
    private function mapInput(Event $event): AdminEventFormInput
    {
        $ticketTypes = $this->ticketTypeRepository->findAllTicketTypes();
        $sessions = $this->findSessions((int) $event->id, $ticketTypes);
        $media = $this->defaultMediaSlots($this->eventType, $this->loadStoredMediaValues((int) $event->id));
        return new AdminEventFormInput(eventTypeId: $event->event_type_id, title: $event->title, description: (string) ($event->description ?? ''), heroImage: (string) ($event->hero_image ?? ''), promoVideoUrl: (string) ($event->promo_video_url ?? ''), promoVideoThumbnail: (string) ($event->promo_video_thumbnail ?? ''), sessions: $sessions, media: $media);
    }

    /**
     * @param \App\Models\Database\Commerce\TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    // Loads the typed session rows for the selected event domain. //
    private function findSessions(int $eventId, array $ticketTypes): array
    {
        return match ($this->eventType) {
            EventType::Jazz => $this->sessionService->findJazzSessions($eventId, $ticketTypes),
            EventType::Stories => $this->sessionService->findStorySessions($eventId, $ticketTypes),
            EventType::Yummy => $this->sessionService->findYummySessions($eventId, $ticketTypes),
            EventType::History => $this->sessionService->findHistorySessions($eventId, $ticketTypes),
            EventType::Dance => $this->sessionService->findDanceSessions($eventId, $ticketTypes),
        };
    }

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    // Saves the typed session rows for the selected event domain. //
    private function saveSessions(int $eventId, array $sessions): void
    {
        match ($this->eventType) {
            EventType::Jazz => $this->sessionService->saveJazzSessions($eventId, $sessions),
            EventType::Stories => $this->sessionService->saveStorySessions($eventId, $sessions),
            EventType::Yummy => $this->sessionService->saveYummySessions($eventId, $sessions),
            EventType::History => $this->sessionService->saveHistorySessions($eventId, $sessions),
            EventType::Dance => $this->sessionService->saveDanceSessions($eventId, $sessions),
        };
    }

    // Creates or updates the linked detail page for one stored event. //
    private function syncDetailPage(Event $event, int $userId): void
    {
        if ($event->event_type_id === EventType::Dance->id()) {
            $this->deleteDetailPage((int) ($event->id ?? 0));
            return;
        }

        $page = $this->pageRepository->findPageByEventId((int) ($event->id ?? 0));
        $page === null ? $this->createDetailPage($event, $userId) : $this->updateDetailPage($page, $event, $userId);
    }

    // Deletes the linked detail page for one event. //
    private function deleteDetailPage(int $eventId): void
    {
        $page = $this->pageRepository->findPageByEventId($eventId);

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deletePageSectionsByPageId($page->id);
        $this->pageRepository->deletePageById($page->id);
    }

    // Creates the linked detail page and its fixed sections. //
    private function createDetailPage(Event $event, int $userId): void
    {
        $definitionId = $this->loadDefinitionId($event->event_type_id);
        $page = new Page(id: null, page_definition_id: $definitionId, event_id: $event->id, event_type_id: $event->event_type_id, title: $event->title, slug: $event->slug, created_by: $userId);
        $pageId = $this->pageRepository->createPage($page);
        $this->seedDetailSections($pageId, $this->loadDefinitionCode($definitionId));
    }

    // Updates the linked detail page metadata row. //
    private function updateDetailPage(Page $page, Event $event, int $userId): void
    {
        $page->page_definition_id = $this->loadDefinitionId($event->event_type_id);
        $page->event_id = $event->id;
        $page->event_type_id = $event->event_type_id;
        $page->title = $event->title;
        $page->slug = $event->slug;
        $page->created_by = $page->created_by > 0 ? $page->created_by : $userId;
        $this->pageRepository->updatePage($page);
    }

    // Loads the fixed detail page definition id for one event type. //
    private function loadDefinitionId(int $eventTypeId): int
    {
        $definitionId = $this->pageRepository->findEventDetailPageDefinitionId($eventTypeId);

        if ($definitionId !== null) {
            return $definitionId;
        }

        throw new ConflictException('The fixed detail page definition is missing for this event type.');
    }

    // Loads the fixed detail definition code for one page definition id. //
    private function loadDefinitionCode(int $definitionId): string
    {
        $code = $this->pageRepository->findPageDefinitionCodeById($definitionId);

        if ($code !== null && $code !== '') {
            return $code;
        }

        throw new ConflictException('The fixed detail page definition code could not be loaded.');
    }

    // Seeds the fixed detail section rows for a new linked page. //
    private function seedDetailSections(int $pageId, string $definitionCode): void
    {
        foreach ($this->sectionTypes($definitionCode) as $index => $type) {
            $this->pageSectionRepository->createPageSection(new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1));
        }
    }

    /**
     * @return string[]
     */
    // Loads the fixed section types for one event detail definition. //
    private function sectionTypes(string $definitionCode): array
    {
        return match ($definitionCode) {
            'detail-jazz-event' => ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery'],
            'detail-stories-event' => ['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery'],
            'detail-yummy-event' => ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery', 'reservation'],
            'detail-history-event' => ['history_detail_hero', 'history_detail_explore', 'history_detail_significance', 'history_detail_relevance', 'history_detail_location'],
            default => [],
        };
    }

    // Loads the stored image values keyed by image type. //
    private function loadStoredMediaValues(int $eventId): array
    {
        $values = [];

        foreach ($this->imageRepository->findByEventAndTypes($eventId, array_map(static fn(AdminEventMediaInput $slot): string => $slot->imageType, $this->defaultMediaSlots($this->eventType))) as $image) {
            $values[$image->imageType] = $image->fileName;
        }

        return $values;
    }

    // Builds one event summary card from the stored event. //
    private function buildEventSummary(Event $event): AdminEventSummary
    {
        $page = $this->pageRepository->findPageByEventId((int) ($event->id ?? 0));
        $count = $page?->id === null ? 0 : count($this->pageSectionRepository->findPageSectionsByPageId($page->id));
        return new AdminEventSummary($event, $page?->id, $count);
    }

    // Maps one submitted request into the new typed form input. //
    private function mapRequestToInput(array $post, array $files, AdminEventFormInput $fallback): AdminEventFormInput
    {
        $media = $this->mapRequestMediaSlots($post, $files, $fallback->media);
        $sessions = $this->mapRequestSessionRows((array) ($post['sessions'] ?? []));
        return new AdminEventFormInput(eventTypeId: $this->eventType->id(), title: trim((string) ($post['title'] ?? '')), description: trim((string) ($post['description'] ?? '')), heroImage: trim((string) ($post['current_card_image'] ?? $fallback->heroImage)), promoVideoUrl: trim((string) ($post['current_promo_video_url'] ?? $fallback->promoVideoUrl)), promoVideoThumbnail: trim((string) ($post['current_promo_video_thumbnail'] ?? $fallback->promoVideoThumbnail)), heroImageUpload: $this->mapUploadFromRequest($files, 'card_image_upload'), promoVideoUpload: $this->mapUploadFromRequest($files, 'promo_video_upload'), promoVideoThumbnailUpload: $this->mapUploadFromRequest($files, 'promo_video_thumbnail_upload'), sessions: $sessions, media: $media);
    }

    /**
     * @param AdminEventMediaInput[] $fallback
     * @return AdminEventMediaInput[]
     */
    // Maps the submitted fixed media rows into typed media inputs. //
    private function mapRequestMediaSlots(array $post, array $files, array $fallback): array
    {
        $current = (array) ($post['media_slot_current'] ?? []);
        $defaults = $this->defaultMediaSlots($this->eventType);
        $items = [];

        foreach ($defaults as $index => $slot) {
            $items[] = new AdminEventMediaInput(imageType: $slot->imageType, label: $slot->label, helpText: $slot->helpText, currentValue: trim((string) ($current[$slot->imageType] ?? $fallback[$index]->currentValue ?? '')), upload: $this->mapNestedUploadFromRequest($files, 'media_slot_upload', $slot->imageType));
        }

        return $items;
    }

    /**
     * @return AdminEventMediaInput[]
     */
    // Loads the fixed media slots for one event domain. //
    private function defaultMediaSlots(EventType $eventType, array $currentValues = []): array
    {
        return array_map(fn(array $slot): AdminEventMediaInput => $this->newMediaSlot($slot, $currentValues), $this->mediaDefinitions($eventType));
    }

    // Builds one fixed media slot row. //
    private function newMediaSlot(array $slot, array $currentValues): AdminEventMediaInput
    {
        return new AdminEventMediaInput($slot['type'], $slot['label'], $slot['help'], trim((string) ($currentValues[$slot['type']] ?? '')));
    }

    /**
     * @return array<int, array{type:string,label:string,help:string}>
     */
    // Loads the fixed media definitions for one event domain. //
    private function mediaDefinitions(EventType $eventType): array
    {
        return match ($eventType) {
            EventType::Jazz => [
                ['type' => 'detail_hero', 'label' => 'Detail Hero Image', 'help' => 'Used by the Jazz detail hero banner.'],
                ['type' => 'gallery_1', 'label' => 'Gallery Image 1', 'help' => 'Used in the Jazz photo gallery.'],
                ['type' => 'gallery_2', 'label' => 'Gallery Image 2', 'help' => 'Used in the Jazz photo gallery.'],
                ['type' => 'gallery_3', 'label' => 'Gallery Image 3', 'help' => 'Used in the Jazz photo gallery.'],
            ],
            EventType::Yummy => [
                ['type' => 'hero_section_bg', 'label' => 'Hero Image', 'help' => 'Used by the Yummy detail hero image.'],
                ['type' => 'sessions_timing_image', 'label' => 'Sessions Image', 'help' => 'Used beside the sessions and timing block.'],
                ['type' => 'pricing_section_img_1', 'label' => 'Pricing Image 1', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'pricing_section_img_2', 'label' => 'Pricing Image 2', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'pricing_section_img_3', 'label' => 'Pricing Image 3', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'restaurant_entrance', 'label' => 'Gallery Image 1', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'interior_seating_area', 'label' => 'Gallery Image 2', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'dish', 'label' => 'Gallery Image 3', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'decoration', 'label' => 'Gallery Image 4', 'help' => 'Used in the Yummy gallery section.'],
            ],
            default => [],
        };
    }

    /**
     * @return AdminEventSessionInput[]
     */
    // Maps the submitted session rows into typed session inputs. //
    private function mapRequestSessionRows(array $rows): array
    {
        return array_values(array_map(fn(array $row): AdminEventSessionInput => $this->mapSessionRowToInput($row), $rows));
    }

    // Maps one submitted session row into a typed session input. //
    private function mapSessionRowToInput(array $row): AdminEventSessionInput
    {
        $ticketTypes = $this->ticketTypeRepository->findAllTicketTypes();
        $prices = array_map(fn($type) => $this->mapTicketPriceRowToInput((array) ($row['ticket_prices'] ?? []), (int) ($type->id ?? 0), $type->name), $ticketTypes);
        $artists = array_values(array_map('intval', (array) ($row['artist_ids'] ?? [])));
        return new AdminEventSessionInput(id: isset($row['id']) && ctype_digit((string) $row['id']) ? (int) $row['id'] : null, locationId: trim((string) ($row['location_id'] ?? '')), hallId: trim((string) ($row['hall_id'] ?? '')), sessionDate: trim((string) ($row['session_date'] ?? '')), startTime: trim((string) ($row['start_time'] ?? '')), endTime: trim((string) ($row['end_time'] ?? '')), language: trim((string) ($row['language'] ?? '')), totalSeats: trim((string) ($row['total_seats'] ?? '')), availableSeats: trim((string) ($row['available_seats'] ?? '')), remarks: trim((string) ($row['remarks'] ?? '')), ticketPrices: $prices, artistIds: $artists);
    }

    // Maps one submitted price row into a typed ticket price input. //
    private function mapTicketPriceRowToInput(array $rows, int $ticketTypeId, string $ticketTypeName): AdminEventTicketPriceInput
    {
        foreach ($rows as $row) {
            if ((int) ($row['ticket_type_id'] ?? 0) === $ticketTypeId) {
                return new AdminEventTicketPriceInput($ticketTypeId, $ticketTypeName, trim((string) ($row['price'] ?? '')), trim((string) ($row['discount'] ?? '')));
            }
        }

        return new AdminEventTicketPriceInput($ticketTypeId, $ticketTypeName, '', '');
    }

    // Maps one validated form input back into the stored event model. //
    private function toEventModel(?int $eventId, AdminEventFormInput $input, int $userId): Event
    {
        return new Event(id: $eventId, event_type_id: $this->eventType->id(), title: $input->title, slug: $input->derivedSlug(), description: $input->description !== '' ? $input->description : null, hero_image: $input->heroImage !== '' ? $input->heroImage : null, created_by: $userId, promo_video_url: $input->promoVideoUrl !== '' ? $input->promoVideoUrl : null, promo_video_thumbnail: $input->promoVideoThumbnail !== '' ? $input->promoVideoThumbnail : null);
    }

    // Stores the uploaded files and returns the persisted form input. //
    private function storeUploadedAssets(AdminEventFormInput $input, AdminEventFormInput $fallback): AdminEventFormInput
    {
        $media = array_map(fn(AdminEventMediaInput $slot): AdminEventMediaInput => new AdminEventMediaInput($slot->imageType, $slot->label, $slot->helpText, $slot->upload->isUploaded() ? $this->storeUploadedImage($slot->upload) : $slot->currentValue, $slot->upload), $input->media);
        return new AdminEventFormInput(eventTypeId: $input->eventTypeId, title: $input->title, description: $input->description, heroImage: $input->heroImageUpload->isUploaded() ? $this->storeUploadedImage($input->heroImageUpload, true) : $fallback->heroImage, promoVideoUrl: $input->promoVideoUpload->isUploaded() ? $this->storeUploadedVideo($input->promoVideoUpload) : $fallback->promoVideoUrl, promoVideoThumbnail: $input->promoVideoThumbnailUpload->isUploaded() ? $this->storeUploadedImage($input->promoVideoThumbnailUpload, true) : $fallback->promoVideoThumbnail, sessions: $input->sessions, media: $media);
    }

    /**
     * @param AdminEventMediaInput[] $media
     */
    // Replaces the stored detail media rows for the event. //
    private function syncStoredMediaSlots(int $eventId, array $media): void
    {
        foreach ($media as $slot) {
            $existing = $this->imageRepository->findImageByEventAndType($eventId, $slot->imageType);

            if ($slot->currentValue === '') {
                if ($existing !== null) {
                    $this->imageRepository->deleteImageById($existing->id);
                }
                continue;
            }

            if ($existing !== null) {
                $this->imageRepository->deleteImageById($existing->id);
            }

            $this->imageRepository->createImage(new \App\Models\Database\Content\Image(id: 0, eventId: $eventId, fileName: $slot->currentValue, imageType: $slot->imageType, altText: null, sortOrder: 0));
        }
    }

    // Builds one typed uploaded file from a normal file input. //
    private function mapUploadFromRequest(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile(name: (string) ($files[$field]['name'] ?? ''), type: (string) ($files[$field]['type'] ?? ''), temporaryPath: (string) ($files[$field]['tmp_name'] ?? ''), error: (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), size: (int) ($files[$field]['size'] ?? 0));
    }

    // Builds one typed uploaded file from a nested file input. //
    private function mapNestedUploadFromRequest(array $files, string $field, string $key): AdminUploadedFile
    {
        return new AdminUploadedFile(name: (string) ($files[$field]['name'][$key] ?? ''), type: (string) ($files[$field]['type'][$key] ?? ''), temporaryPath: (string) ($files[$field]['tmp_name'][$key] ?? ''), error: (int) ($files[$field]['error'][$key] ?? UPLOAD_ERR_NO_FILE), size: (int) ($files[$field]['size'][$key] ?? 0));
    }

    // Stores one uploaded image and returns its public or DB path. //
    private function storeUploadedImage(AdminUploadedFile $file, bool $publicPath = false): string
    {
        return $this->storeUploadedFile($file, $publicPath ? '/uploads/' : '');
    }

    // Stores one uploaded video and returns its public path. //
    private function storeUploadedVideo(AdminUploadedFile $file): string
    {
        return $this->storeUploadedFile($file, '/uploads/');
    }

    // Stores one uploaded file in the public uploads folder. //
    private function storeUploadedFile(AdminUploadedFile $file, string $prefix): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        $name = strtolower(pathinfo($file->name, PATHINFO_FILENAME));
        $targetName = preg_replace('/[^a-z0-9]+/', '-', $name) . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 12) . ($extension !== '' ? '.' . $extension : '');
        $targetDir = dirname(__DIR__, 4) . '/public/uploads';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            throw new ConflictException('The uploads folder could not be created.');
        }

        if (!move_uploaded_file($file->temporaryPath, $targetDir . '/' . $targetName)) {
            throw new ConflictException('The uploaded file could not be stored.');
        }

        return $prefix . $targetName;
    }
}

