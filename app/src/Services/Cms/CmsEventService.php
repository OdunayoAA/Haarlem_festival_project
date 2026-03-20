<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Cms\CmsUploadedFile;
use App\Models\Event;
use App\Models\EventType;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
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
    private const HERO_IMAGE_TYPE = 'hero_section_bg';
    private const PROMO_THUMBNAIL_IMAGE_TYPE = 'promo_video_thumbnail';

    /** @var array<string, string> */
    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    /** @var array<string, string> */
    private const VIDEO_MIME_TO_EXTENSION = [
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/ogg' => 'ogv',
    ];

    public function __construct(
        private ?IEventService $eventService = null,
        private ?IEventTypeRepository $eventTypeRepository = null,
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ITicketRepository $ticketRepository = null,
        private ?IImageService $imageService = null,
    ) {
        $this->eventService = $this->eventService ?? new EventService();
        $this->eventTypeRepository = $this->eventTypeRepository ?? new EventTypeRepository();
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
        $this->ticketRepository = $this->ticketRepository ?? new TicketRepository();
        $this->imageService = $this->imageService ?? new ImageService();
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
        $eventTypeError = '';
        $titleError = '';
        $heroImageError = $this->validateUploadedFile(
            $input->heroImageUpload,
            'hero image',
            self::IMAGE_MIME_TO_EXTENSION,
            5 * 1024 * 1024
        );
        $promoVideoError = $this->validateUploadedFile(
            $input->promoVideoUpload,
            'promo video',
            self::VIDEO_MIME_TO_EXTENSION,
            50 * 1024 * 1024
        );
        $promoThumbnailError = $this->validateUploadedFile(
            $input->promoVideoThumbnailUpload,
            'promo video thumbnail',
            self::IMAGE_MIME_TO_EXTENSION,
            5 * 1024 * 1024
        );

        if ($input->eventTypeId === null) {
            $eventTypeError = 'Please choose the event type for this event.';
        } elseif ($this->eventTypeRepository->findById($input->eventTypeId) === null) {
            $eventTypeError = 'The selected event type could not be found.';
        }

        if ($input->title === '') {
            $titleError = 'Please enter the event title.';
        } elseif ($input->derivedSlug() === '') {
            $titleError = 'The event title must contain letters or numbers so the slug can be generated.';
        } else {
            $existingEvent = $this->eventService->findBySlug($input->derivedSlug());
            if ($existingEvent !== null && $existingEvent->id !== $eventId) {
                $titleError = 'An event with this title already exists. Please choose a different title.';
            }
        }

        return new CmsEventFormErrors(
            eventTypeId: $eventTypeError,
            title: $titleError,
            heroImage: $heroImageError,
            promoVideoUrl: $promoVideoError,
            promoVideoThumbnail: $promoThumbnailError,
        );
    }

    // Creates one event and its linked detail page from the typed CMS event form input.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy): int
    {
        $errors = $this->validateEventFormInput($input);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        $mediaPaths = $this->resolveMediaPaths($input, null);
        $event = $this->buildEventModel($input, $createdBy, null, $mediaPaths);
        $eventId = $this->eventService->create($event);
        $createdEvent = $this->eventService->findById($eventId);

        if ($createdEvent === null) {
            throw new RuntimeException('The event was created but could not be loaded afterwards.');
        }

        $this->syncSharedEventImages($createdEvent, $mediaPaths);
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

        $mediaPaths = $this->resolveMediaPaths($input, $existingEvent);
        $updatedEvent = $this->buildEventModel($input, $existingEvent->created_by, $existingEvent, $mediaPaths);
        $result = $this->eventService->update($updatedEvent);
        $freshEvent = $this->eventService->findById($eventId);

        if ($freshEvent === null) {
            throw new RuntimeException('The updated event could not be loaded afterwards.');
        }

        $this->syncSharedEventImages($freshEvent, $mediaPaths);
        $this->ensureDetailPageForEvent($freshEvent, $existingEvent->created_by);

        return $result;
    }

    // Deletes one shared event together with its linked page, sections, sessions, and shared images.
    public function deleteEvent(int $eventId): bool
    {
        $event = $this->eventService->findById($eventId);

        if ($event === null) {
            throw new RuntimeException('Event not found.');
        }

        $sessions = $this->sessionRepository->findByEventId($eventId);
        foreach ($sessions as $session) {
            if (($session->id ?? 0) > 0) {
                $this->ticketRepository->deleteBySessionId((int) $session->id);
            }
        }

        $this->sessionRepository->deleteByEventId($eventId);
        $this->imageService->deleteByEventId($eventId);

        $page = $this->pageRepository->findByEventId($eventId);
        if ($page?->id !== null) {
            $this->pageSectionRepository->deleteByPageId($page->id);
            $this->pageRepository->delete($page->id);
        }

        return $this->eventService->delete($eventId);
    }

    /**
     * @param array{heroImage: string, promoVideoUrl: string, promoVideoThumbnail: string} $mediaPaths
     */
    // Builds the stored event model from the typed CMS event form input.
    private function buildEventModel(CmsEventFormInput $input, int $createdBy, ?Event $existingEvent, array $mediaPaths): Event
    {
        return new Event(
            id: $existingEvent?->id,
            event_type_id: (int) $input->eventTypeId,
            title: $input->title,
            slug: $existingEvent?->id !== null ? $input->derivedSlug() : $input->derivedSlug(),
            description: $input->description !== '' ? $input->description : null,
            hero_image: $mediaPaths['heroImage'] !== '' ? $mediaPaths['heroImage'] : null,
            created_by: $createdBy,
            created_at: $existingEvent?->created_at,
            promo_video_url: $mediaPaths['promoVideoUrl'] !== '' ? $mediaPaths['promoVideoUrl'] : null,
            promo_video_thumbnail: $mediaPaths['promoVideoThumbnail'] !== '' ? $mediaPaths['promoVideoThumbnail'] : null,
            eventTypeName: $existingEvent?->eventTypeName,
        );
    }

    // Resolves the stored media paths after applying any uploaded event assets.
    private function resolveMediaPaths(CmsEventFormInput $input, ?Event $existingEvent): array
    {
        $heroImage = $existingEvent?->hero_image ?? $input->heroImage;
        $promoVideoUrl = $existingEvent?->promo_video_url ?? $input->promoVideoUrl;
        $promoVideoThumbnail = $existingEvent?->promo_video_thumbnail ?? $input->promoVideoThumbnail;

        if ($input->heroImageUpload->hasUpload()) {
            $heroImage = $this->storeUploadedFile($input->heroImageUpload, 'event-hero', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024);
        }

        if ($input->promoVideoUpload->hasUpload()) {
            $promoVideoUrl = $this->storeUploadedFile($input->promoVideoUpload, 'event-video', self::VIDEO_MIME_TO_EXTENSION, 50 * 1024 * 1024);
        }

        if ($input->promoVideoThumbnailUpload->hasUpload()) {
            $promoVideoThumbnail = $this->storeUploadedFile($input->promoVideoThumbnailUpload, 'event-video-thumb', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024);
        }

        return [
            'heroImage' => trim((string) $heroImage),
            'promoVideoUrl' => trim((string) $promoVideoUrl),
            'promoVideoThumbnail' => trim((string) $promoVideoThumbnail),
        ];
    }

    /**
     * @param array{heroImage: string, promoVideoUrl: string, promoVideoThumbnail: string} $mediaPaths
     */
    // Syncs the shared images table with the event hero and promo thumbnail uploads.
    private function syncSharedEventImages(Event $event, array $mediaPaths): void
    {
        if ($event->id === null) {
            return;
        }

        $this->replaceSharedImageType(
            eventId: $event->id,
            imageType: self::HERO_IMAGE_TYPE,
            publicPath: $mediaPaths['heroImage'],
            altText: $event->title !== '' ? $event->title . ' hero image' : null,
        );

        $this->replaceSharedImageType(
            eventId: $event->id,
            imageType: self::PROMO_THUMBNAIL_IMAGE_TYPE,
            publicPath: $mediaPaths['promoVideoThumbnail'],
            altText: $event->title !== '' ? $event->title . ' promo thumbnail' : null,
        );
    }

    // Replaces one shared event image type so the shared DB stays aligned with the event row.
    private function replaceSharedImageType(int $eventId, string $imageType, string $publicPath, ?string $altText): void
    {
        $existingImages = $this->imageService->findByEventAndTypes($eventId, [$imageType]);
        foreach ($existingImages as $existingImage) {
            $this->imageService->delete($existingImage->id);
        }

        if ($publicPath === '') {
            return;
        }

        $path = (string) parse_url($publicPath, PHP_URL_PATH);
        $fileName = basename($path !== '' ? $path : $publicPath);

        if ($fileName === '') {
            return;
        }

        $this->imageService->create(new Image(
            id: 0,
            eventId: $eventId,
            fileName: $fileName,
            imageType: $imageType,
            altText: $altText,
            sortOrder: 1,
        ));
    }

    /**
     * @param array<string, string> $allowedMimeTypes
     */
    // Validates one uploaded file selection for the event CMS form.
    private function validateUploadedFile(CmsUploadedFile $file, string $label, array $allowedMimeTypes, int $maxSize): string
    {
        if (!$file->hasUpload()) {
            return '';
        }

        if ($file->errorCode !== UPLOAD_ERR_OK) {
            return 'The ' . $label . ' upload failed. Please try again.';
        }

        if ($file->size <= 0 || $file->size > $maxSize) {
            return 'The ' . $label . ' must be smaller than ' . $this->formatMegabytes($maxSize) . ' MB.';
        }

        if ($file->temporaryPath === '' || !is_uploaded_file($file->temporaryPath)) {
            return 'The ' . $label . ' upload is not valid.';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);

        if (!isset($allowedMimeTypes[$mimeType])) {
            return 'The selected ' . $label . ' type is not supported.';
        }

        return '';
    }

    /**
     * @param array<string, string> $allowedMimeTypes
     */
    // Stores one uploaded event asset and returns the public path used by the frontend.
    private function storeUploadedFile(CmsUploadedFile $file, string $prefix, array $allowedMimeTypes, int $maxSize): string
    {
        $validationMessage = $this->validateUploadedFile($file, $prefix, $allowedMimeTypes, $maxSize);
        if ($validationMessage !== '') {
            throw new RuntimeException($validationMessage);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
        $extension = $allowedMimeTypes[$mimeType] ?? null;

        if ($extension === null) {
            throw new RuntimeException('The uploaded file type is not supported.');
        }

        $uploadDirectory = dirname(__DIR__, 3) . '/public/uploads';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Unable to create the upload directory.');
        }

        $fileName = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new RuntimeException('The uploaded file could not be saved.');
        }

        return '/uploads/' . $fileName;
    }

    // Formats a byte limit into the MB label shown in the upload validation error.
    private function formatMegabytes(int $bytes): string
    {
        return number_format($bytes / (1024 * 1024), 0);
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
