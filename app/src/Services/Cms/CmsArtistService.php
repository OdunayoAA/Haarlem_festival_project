<?php

namespace App\Services\Cms;

use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsArtistSessionOption;
use App\Models\Cms\CmsManagedArtist;
use App\Models\Cms\CmsUploadedFile;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Artist\IArtistService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use RuntimeException;
use Throwable;

final class CmsArtistService implements ICmsArtistService
{
    /** @var array<string, string> */
    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    public function __construct(
        private ?IArtistService $artistService = null,
        private ?IEventService $eventService = null,
        private ?ISessionRepository $sessionRepository = null,
    ) {
        $this->artistService = $this->artistService ?? new ArtistService();
        $this->eventService = $this->eventService ?? new EventService();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
    }

    /**
     * @return CmsManagedArtist[]
     */
    // Loads every managed artist together with its shared CMS metadata.
    public function getManagedArtists(): array
    {
        try {
            $artists = $this->artistService->findAll();
            $managedArtists = [];

            foreach ($artists as $artist) {
                $sessionIds = $artist->id !== null ? $this->artistService->findSessionIdsByArtistId($artist->id) : [];
                $eventTypeNames = $artist->id !== null ? $this->resolveEventTypeNamesForSessionIds($sessionIds) : [];

                $managedArtists[] = new CmsManagedArtist(
                    artist: $artist,
                    sessionsCount: count($sessionIds),
                    eventTypeNames: $eventTypeNames,
                );
            }

            return $managedArtists;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS artists.', 0, $throwable);
        }
    }

    // Loads one artist by id for the admin edit flow.
    public function getArtistById(int $id): ?Artist
    {
        try {
            return $this->artistService->findById($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load artist.', 0, $throwable);
        }
    }

    // Loads the shared metadata needed to build the CMS artist form.
    public function getArtistFormOptions(): CmsArtistFormOptions
    {
        try {
            return new CmsArtistFormOptions(
                artistTypes: $this->artistService->findDistinctTypes(),
                sessionOptions: $this->buildSessionOptions(),
            );
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load artist form options.', 0, $throwable);
        }
    }

    // Resolves the typed artist form input for an existing artist.
    public function buildArtistFormInputFromArtist(Artist $artist): CmsArtistFormInput
    {
        $sessionIds = $artist->id !== null ? $this->artistService->findSessionIdsByArtistId($artist->id) : [];
        return CmsArtistFormInput::fromArtist($artist, $sessionIds);
    }

    // Validates one typed artist form input against the shared DB rules.
    public function validateArtistFormInput(CmsArtistFormInput $input, ?int $artistId = null): CmsArtistFormErrors
    {
        $nameError = '';
        $typeError = '';
        $imageError = $this->validateUploadedFile($input->imageUpload, 'artist image', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024);

        if ($input->name === '') {
            $nameError = 'Please enter the artist name.';
        } elseif ($input->derivedSlug() === '') {
            $nameError = 'The artist name must contain letters or numbers so the slug can be generated.';
        } else {
            $existingArtist = $this->artistService->findBySlug($input->derivedSlug());
            if ($existingArtist !== null && $existingArtist->id !== $artistId) {
                $nameError = 'An artist with this name already exists. Please choose a different name.';
            }
        }

        if ($input->type === '') {
            $typeError = 'Please choose or enter the artist type.';
        }

        return new CmsArtistFormErrors(
            name: $nameError,
            type: $typeError,
            image: $imageError,
        );
    }

    // Creates one artist and its shared session links from the typed CMS artist form input.
    public function createArtistFromInput(CmsArtistFormInput $input): int
    {
        $errors = $this->validateArtistFormInput($input);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        $imagePath = $this->resolveImagePath($input, null);
        $artistId = $this->artistService->create($this->buildArtistModel($input, null, $imagePath));
        $createdArtist = $this->artistService->findById($artistId);

        if ($createdArtist === null) {
            throw new RuntimeException('The artist was created but could not be loaded afterwards.');
        }

        $this->syncSessionLinks($artistId, [], $input->sessionIds);

        return $artistId;
    }

    // Updates one artist and its shared session links from the typed CMS artist form input.
    public function updateArtistFromInput(int $artistId, CmsArtistFormInput $input): bool
    {
        $existingArtist = $this->artistService->findById($artistId);

        if ($existingArtist === null) {
            throw new RuntimeException('Artist not found.');
        }

        $errors = $this->validateArtistFormInput($input, $artistId);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        $existingSessionIds = $this->artistService->findSessionIdsByArtistId($artistId);
        $imagePath = $this->resolveImagePath($input, $existingArtist);
        $result = $this->artistService->update($this->buildArtistModel($input, $existingArtist, $imagePath));
        $this->syncSessionLinks($artistId, $existingSessionIds, $input->sessionIds);

        return $result;
    }

    // Deletes one artist together with its linked shared records.
    public function deleteArtist(int $artistId): bool
    {
        $artist = $this->artistService->findById($artistId);

        if ($artist === null) {
            throw new RuntimeException('Artist not found.');
        }

        return $this->artistService->delete($artistId);
    }

    /**
     * @return CmsArtistSessionOption[]
     */
    // Builds the real session choices used to attach artists in the CMS.
    private function buildSessionOptions(): array
    {
        $events = $this->eventService->findAll();
        $eventIds = array_values(array_map(
            static fn($event): int => (int) ($event->id ?? 0),
            array_filter($events, static fn($event): bool => ($event->id ?? 0) > 0)
        ));
        $sessions = $this->sessionRepository->findByEventIds($eventIds);
        $eventsById = [];

        foreach ($events as $event) {
            if ($event->id !== null) {
                $eventsById[$event->id] = $event;
            }
        }

        $options = [];

        foreach ($sessions as $session) {
            $event = $eventsById[$session->eventId] ?? null;
            if ($event === null) {
                continue;
            }

            $options[] = new CmsArtistSessionOption(
                sessionId: $session->id,
                eventTypeName: trim((string) ($event->eventTypeName ?? 'Event')),
                eventTitle: $event->title,
                sessionLabel: $session->sessionDate . ' | ' . substr($session->startTime, 0, 5) . '-' . substr($session->endTime, 0, 5),
            );
        }

        usort(
            $options,
            static fn(CmsArtistSessionOption $left, CmsArtistSessionOption $right): int => [$left->eventTypeName, $left->eventTitle, $left->sessionLabel]
                <=> [$right->eventTypeName, $right->eventTitle, $right->sessionLabel]
        );

        return $options;
    }

    /**
     * @param int[] $sessionIds
     * @return string[]
     */
    // Resolves the event type labels linked to one artist through its sessions.
    private function resolveEventTypeNamesForSessionIds(array $sessionIds): array
    {
        if ($sessionIds === []) {
            return [];
        }

        $sessionsById = [];
        foreach ($this->sessionRepository->findByEventIds(array_values(array_map(static fn($event) => (int) ($event->id ?? 0), $this->eventService->findAll()))) as $session) {
            $sessionsById[$session->id] = $session;
        }

        $eventIds = [];
        foreach ($sessionIds as $sessionId) {
            if (isset($sessionsById[$sessionId])) {
                $eventIds[] = $sessionsById[$sessionId]->eventId;
            }
        }

        $eventsById = $this->eventService->findByIds(array_values(array_unique($eventIds)));
        $labels = [];

        foreach ($eventsById as $event) {
            $label = trim((string) ($event->eventTypeName ?? ''));
            if ($label !== '') {
                $labels[] = $label;
            }
        }

        $labels = array_values(array_unique($labels));
        sort($labels);

        return $labels;
    }

    // Builds the stored artist model from the typed CMS artist form input.
    private function buildArtistModel(CmsArtistFormInput $input, ?Artist $existingArtist, string $imagePath): Artist
    {
        return new Artist(
            id: $existingArtist?->id,
            name: $input->name,
            type: $input->type !== '' ? $input->type : null,
            slug: $input->derivedSlug() !== '' ? $input->derivedSlug() : null,
            imageUrl: $imagePath !== '' ? $imagePath : null,
            shortDescription: $input->shortDescription !== '' ? $input->shortDescription : null,
        );
    }

    // Resolves the stored image path after applying any uploaded artist asset.
    private function resolveImagePath(CmsArtistFormInput $input, ?Artist $existingArtist): string
    {
        $imagePath = $existingArtist?->imageUrl ?? $input->imageUrl;

        if ($input->imageUpload->hasUpload()) {
            $imagePath = $this->storeUploadedFile($input->imageUpload, 'artist-image', self::IMAGE_MIME_TO_EXTENSION, 5 * 1024 * 1024);
        }

        return trim((string) $imagePath);
    }

    /**
     * @param int[] $existingSessionIds
     * @param int[] $requestedSessionIds
     */
    // Syncs the shared session links for one artist.
    private function syncSessionLinks(int $artistId, array $existingSessionIds, array $requestedSessionIds): void
    {
        $sessionIdsToDetach = array_diff($existingSessionIds, $requestedSessionIds);
        $sessionIdsToAttach = array_diff($requestedSessionIds, $existingSessionIds);

        foreach ($sessionIdsToDetach as $sessionId) {
            $this->artistService->detachFromSession((int) $sessionId, $artistId);
        }

        foreach ($sessionIdsToAttach as $sessionId) {
            $this->artistService->attachToSession((int) $sessionId, $artistId);
        }
    }

    /**
     * @param array<string, string> $allowedMimeTypes
     */
    // Validates one uploaded file selection for the artist CMS form.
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
    // Stores one uploaded artist asset and returns the public path used by the frontend.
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
}
