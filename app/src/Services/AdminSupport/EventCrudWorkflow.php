<?php

namespace App\Services\AdminSupport;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\AdminContent\AdminUploadedFile;
use App\Models\AdminEvent\AdminEventFormErrors;
use App\Models\AdminEvent\AdminEventFormInput;
use App\Models\AdminEvent\AdminEventFormOptions;
use App\Models\AdminEvent\AdminEventFormState;
use App\Models\AdminEvent\AdminEventMediaInput;
use App\Models\AdminEvent\AdminEventSessionInput;
use App\Models\AdminEvent\AdminEventSummary;
use App\Models\AdminEvent\AdminEventTicketPriceInput;
use App\Models\Event;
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
use App\Services\AdminSupport\EventFormValidator;
use App\Services\AdminSupport\EventMediaCatalog;
use App\Services\AdminSupport\EventPageStore;
use App\Services\AdminSupport\EventSessionStore;

final class EventCrudWorkflow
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
            EventFormValidator::createDefault(),
            EventSessionStore::createDefault(),
            EventPageStore::createDefault(),
            new EventMediaCatalog(),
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
        private EventFormValidator $validator,
        private EventSessionStore $sessionStore,
        private EventPageStore $pageStore,
        private EventMediaCatalog $mediaCatalog,
    ) {}

    /**
     * @return AdminEventSummary[]
     */
    // Loads the events managed by one domain-owned event controller. //
    public function getEvents(): array
    {
        return array_map(fn(Event $event): AdminEventSummary => $this->summary($event), $this->eventRepository->findByType($this->eventType->value));
    }

    // Loads the empty create form state for one event domain. //
    public function getCreateState(): AdminEventFormState
    {
        return $this->state(null, $this->blankInput(), new AdminEventFormErrors());
    }

    // Loads one stored event into the edit form state. //
    public function getEditState(int $eventId): AdminEventFormState
    {
        $event = $this->requireEvent($eventId);
        return $this->state((int) $event->id, $this->mapInput($event), new AdminEventFormErrors());
    }

    // Builds the submitted create form state from the typed request payload. //
    public function getSubmittedCreateState(array $post, array $files): AdminEventFormState
    {
        return $this->submittedState(null, null, $post, $files);
    }

    // Builds the submitted edit form state from the typed request payload. //
    public function getSubmittedEditState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->submittedState($eventId, $this->requireEvent($eventId), $post, $files);
    }

    // Stores one new event and its fixed linked data. //
    public function create(AdminEventFormState $state, int $userId): int
    {
        $input = $this->storeUploads($state->input, $this->blankInput());
        $eventId = $this->eventRepository->create($this->eventModel(null, $input, $userId));
        $event = $this->requireEvent($eventId);
        $this->sessionStore->sync($eventId, $input->sessions);
        $this->syncMedia($eventId, $input->media);
        $this->pageStore->ensure($event, $userId);
        return $eventId;
    }

    // Updates one stored event and its fixed linked data. //
    public function update(AdminEventFormState $state): bool
    {
        $event = $this->requireEvent((int) $state->id);
        $input = $this->storeUploads($state->input, $this->mapInput($event));
        $saved = $this->eventRepository->update($this->eventModel((int) $event->id, $input, $event->created_by));
        $this->sessionStore->sync((int) $event->id, $input->sessions);
        $this->syncMedia((int) $event->id, $input->media);
        $this->pageStore->ensure($this->requireEvent((int) $event->id), $event->created_by);
        return $saved;
    }

    // Deletes one stored event and its fixed linked data. //
    public function delete(int $eventId): void
    {
        $event = $this->requireEvent($eventId);
        $this->pageStore->delete((int) $event->id);
        $this->imageRepository->deleteByEventId((int) $event->id);
        $this->eventRepository->delete((int) $event->id);
    }

    // Builds the submitted state from one request and the current event. //
    private function submittedState(?int $eventId, ?Event $event, array $post, array $files): AdminEventFormState
    {
        $fallback = $event === null ? $this->blankInput() : $this->mapInput($event);
        $input = $this->requestInput($post, $files, $fallback);
        $options = $this->options();
        $errors = $this->validator->validate($input, $options, $this->eventType, $eventId);
        return new AdminEventFormState(id: $eventId, eventType: $this->eventType, input: $input, options: $options, errors: $errors);
    }

    // Builds one typed form state from its parts. //
    private function state(?int $eventId, AdminEventFormInput $input, AdminEventFormErrors $errors): AdminEventFormState
    {
        return new AdminEventFormState(id: $eventId, eventType: $this->eventType, input: $input, options: $this->options(), errors: $errors);
    }

    // Builds the shared DB-backed options used by the event form. //
    private function options(): AdminEventFormOptions
    {
        return new AdminEventFormOptions(
            locations: $this->locationRepository->findAll(),
            halls: $this->hallRepository->findAll(),
            ticketTypes: $this->ticketTypeRepository->findAll(),
            danceArtists: $this->artistRepository->findForDanceCms(),
        );
    }

    // Builds the empty input used by the create form. //
    private function blankInput(): AdminEventFormInput
    {
        return new AdminEventFormInput(
            eventTypeId: $this->eventType->id(),
            title: '',
            description: '',
            heroImage: '',
            promoVideoUrl: '',
            promoVideoThumbnail: '',
            sessions: [],
            media: $this->mediaCatalog->defaults($this->eventType),
        );
    }

    // Loads one stored event or fails with the domain-safe message. //
    private function requireEvent(int $eventId): Event
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null || $event->event_type_id !== $this->eventType->id()) {
            throw new NotFoundException('The selected ' . strtolower($this->eventType->value) . ' event could not be found.');
        }

        return $event;
    }

    // Maps one stored event into the new typed form input. //
    private function mapInput(Event $event): AdminEventFormInput
    {
        $ticketTypes = $this->ticketTypeRepository->findAll();
        $sessions = $this->sessionStore->forEvent((int) $event->id, $ticketTypes);
        $media = $this->mediaCatalog->defaults($this->eventType, $this->mediaValues((int) $event->id));
        return new AdminEventFormInput(eventTypeId: $event->event_type_id, title: $event->title, description: (string) ($event->description ?? ''), heroImage: (string) ($event->hero_image ?? ''), promoVideoUrl: (string) ($event->promo_video_url ?? ''), promoVideoThumbnail: (string) ($event->promo_video_thumbnail ?? ''), sessions: $sessions, media: $media);
    }

    // Loads the stored image values keyed by image type. //
    private function mediaValues(int $eventId): array
    {
        $values = [];

        foreach ($this->imageRepository->findByEventAndTypes($eventId, array_map(static fn(AdminEventMediaInput $slot): string => $slot->imageType, $this->mediaCatalog->defaults($this->eventType))) as $image) {
            $values[$image->imageType] = $image->fileName;
        }

        return $values;
    }

    // Builds one event summary card from the stored event. //
    private function summary(Event $event): AdminEventSummary
    {
        $page = $this->pageRepository->findByEventId((int) ($event->id ?? 0));
        $count = $page?->id === null ? 0 : count($this->pageSectionRepository->findByPageId($page->id));
        return new AdminEventSummary($event, $page?->id, $count);
    }

    // Maps one submitted request into the new typed form input. //
    private function requestInput(array $post, array $files, AdminEventFormInput $fallback): AdminEventFormInput
    {
        $media = $this->requestMedia($post, $files, $fallback->media);
        $sessions = $this->requestSessions((array) ($post['sessions'] ?? []));
        return new AdminEventFormInput(eventTypeId: $this->eventType->id(), title: trim((string) ($post['title'] ?? '')), description: trim((string) ($post['description'] ?? '')), heroImage: trim((string) ($post['current_card_image'] ?? $fallback->heroImage)), promoVideoUrl: trim((string) ($post['current_promo_video_url'] ?? $fallback->promoVideoUrl)), promoVideoThumbnail: trim((string) ($post['current_promo_video_thumbnail'] ?? $fallback->promoVideoThumbnail)), heroImageUpload: $this->upload($files, 'card_image_upload'), promoVideoUpload: $this->upload($files, 'promo_video_upload'), promoVideoThumbnailUpload: $this->upload($files, 'promo_video_thumbnail_upload'), sessions: $sessions, media: $media);
    }

    /**
     * @param AdminEventMediaInput[] $fallback
     * @return AdminEventMediaInput[]
     */
    // Maps the submitted fixed media rows into typed media inputs. //
    private function requestMedia(array $post, array $files, array $fallback): array
    {
        $current = (array) ($post['media_slot_current'] ?? []);
        $defaults = $this->mediaCatalog->defaults($this->eventType, []);
        $items = [];

        foreach ($defaults as $index => $slot) {
            $items[] = new AdminEventMediaInput(imageType: $slot->imageType, label: $slot->label, helpText: $slot->helpText, currentValue: trim((string) ($current[$slot->imageType] ?? $fallback[$index]->currentValue ?? '')), upload: $this->nestedUpload($files, 'media_slot_upload', $slot->imageType));
        }

        return $items;
    }

    /**
     * @return AdminEventSessionInput[]
     */
    // Maps the submitted session rows into typed session inputs. //
    private function requestSessions(array $rows): array
    {
        return array_values(array_map(fn(array $row): AdminEventSessionInput => $this->sessionInput($row), $rows));
    }

    // Maps one submitted session row into a typed session input. //
    private function sessionInput(array $row): AdminEventSessionInput
    {
        $ticketTypes = $this->ticketTypeRepository->findAll();
        $prices = array_map(fn($type) => $this->ticketPriceInput((array) ($row['ticket_prices'] ?? []), (int) ($type->id ?? 0), $type->name), $ticketTypes);
        $artists = array_values(array_map('intval', (array) ($row['artist_ids'] ?? [])));
        return new AdminEventSessionInput(id: isset($row['id']) && ctype_digit((string) $row['id']) ? (int) $row['id'] : null, locationId: trim((string) ($row['location_id'] ?? '')), hallId: trim((string) ($row['hall_id'] ?? '')), sessionDate: trim((string) ($row['session_date'] ?? '')), startTime: trim((string) ($row['start_time'] ?? '')), endTime: trim((string) ($row['end_time'] ?? '')), language: trim((string) ($row['language'] ?? '')), totalSeats: trim((string) ($row['total_seats'] ?? '')), availableSeats: trim((string) ($row['available_seats'] ?? '')), remarks: trim((string) ($row['remarks'] ?? '')), ticketPrices: $prices, artistIds: $artists);
    }

    // Maps one submitted price row into a typed ticket price input. //
    private function ticketPriceInput(array $rows, int $ticketTypeId, string $ticketTypeName): AdminEventTicketPriceInput
    {
        foreach ($rows as $row) {
            if ((int) ($row['ticket_type_id'] ?? 0) === $ticketTypeId) {
                return new AdminEventTicketPriceInput($ticketTypeId, $ticketTypeName, trim((string) ($row['price'] ?? '')), trim((string) ($row['discount'] ?? '')));
            }
        }

        return new AdminEventTicketPriceInput($ticketTypeId, $ticketTypeName, '', '');
    }

    // Maps one validated form input back into the stored event model. //
    private function eventModel(?int $eventId, AdminEventFormInput $input, int $userId): Event
    {
        return new Event(id: $eventId, event_type_id: $this->eventType->id(), title: $input->title, slug: $input->derivedSlug(), description: $input->description !== '' ? $input->description : null, hero_image: $input->heroImage !== '' ? $input->heroImage : null, created_by: $userId, promo_video_url: $input->promoVideoUrl !== '' ? $input->promoVideoUrl : null, promo_video_thumbnail: $input->promoVideoThumbnail !== '' ? $input->promoVideoThumbnail : null);
    }

    // Stores the uploaded files and returns the persisted form input. //
    private function storeUploads(AdminEventFormInput $input, AdminEventFormInput $fallback): AdminEventFormInput
    {
        $media = array_map(fn(AdminEventMediaInput $slot): AdminEventMediaInput => new AdminEventMediaInput($slot->imageType, $slot->label, $slot->helpText, $slot->upload->isUploaded() ? $this->storeImage($slot->upload) : $slot->currentValue, $slot->upload), $input->media);
        return new AdminEventFormInput(eventTypeId: $input->eventTypeId, title: $input->title, description: $input->description, heroImage: $input->heroImageUpload->isUploaded() ? $this->storeImage($input->heroImageUpload, true) : $fallback->heroImage, promoVideoUrl: $input->promoVideoUpload->isUploaded() ? $this->storeVideo($input->promoVideoUpload) : $fallback->promoVideoUrl, promoVideoThumbnail: $input->promoVideoThumbnailUpload->isUploaded() ? $this->storeImage($input->promoVideoThumbnailUpload, true) : $fallback->promoVideoThumbnail, sessions: $input->sessions, media: $media);
    }

    /**
     * @param AdminEventMediaInput[] $media
     */
    // Replaces the stored detail media rows for the event. //
    private function syncMedia(int $eventId, array $media): void
    {
        foreach ($media as $slot) {
            $existing = $this->imageRepository->findOneByEventAndType($eventId, $slot->imageType);

            if ($slot->currentValue === '') {
                if ($existing !== null) {
                    $this->imageRepository->delete($existing->id);
                }
                continue;
            }

            if ($existing !== null) {
                $this->imageRepository->delete($existing->id);
            }

            $this->imageRepository->create(new \App\Models\Image(id: 0, eventId: $eventId, fileName: $slot->currentValue, imageType: $slot->imageType, altText: null, sortOrder: 0));
        }
    }

    // Builds one typed uploaded file from a normal file input. //
    private function upload(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile(name: (string) ($files[$field]['name'] ?? ''), type: (string) ($files[$field]['type'] ?? ''), temporaryPath: (string) ($files[$field]['tmp_name'] ?? ''), error: (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), size: (int) ($files[$field]['size'] ?? 0));
    }

    // Builds one typed uploaded file from a nested file input. //
    private function nestedUpload(array $files, string $field, string $key): AdminUploadedFile
    {
        return new AdminUploadedFile(name: (string) ($files[$field]['name'][$key] ?? ''), type: (string) ($files[$field]['type'][$key] ?? ''), temporaryPath: (string) ($files[$field]['tmp_name'][$key] ?? ''), error: (int) ($files[$field]['error'][$key] ?? UPLOAD_ERR_NO_FILE), size: (int) ($files[$field]['size'][$key] ?? 0));
    }

    // Stores one uploaded image and returns its public or DB path. //
    private function storeImage(AdminUploadedFile $file, bool $publicPath = false): string
    {
        return $this->storeFile($file, $publicPath ? '/uploads/' : '');
    }

    // Stores one uploaded video and returns its public path. //
    private function storeVideo(AdminUploadedFile $file): string
    {
        return $this->storeFile($file, '/uploads/');
    }

    // Stores one uploaded file in the public uploads folder. //
    private function storeFile(AdminUploadedFile $file, string $prefix): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        $name = strtolower(pathinfo($file->name, PATHINFO_FILENAME));
        $targetName = preg_replace('/[^a-z0-9]+/', '-', $name) . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 12) . ($extension !== '' ? '.' . $extension : '');
        $targetDir = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            throw new ConflictException('The uploads folder could not be created.');
        }

        if (!move_uploaded_file($file->temporaryPath, $targetDir . '/' . $targetName)) {
            throw new ConflictException('The uploaded file could not be stored.');
        }

        return $prefix . $targetName;
    }
}
