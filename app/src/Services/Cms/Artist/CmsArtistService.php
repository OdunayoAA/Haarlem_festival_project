<?php

namespace App\Services\Cms\Artist;

use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsManagedArtist;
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
    private CmsArtistMapper $artistMapper;
    private CmsArtistUploadMapper $uploadMapper;
    private CmsArtistValidationMapper $validationMapper;

    public function __construct(
        private ?IArtistService $artistService = null,
        private ?IEventService $eventService = null,
        private ?ISessionRepository $sessionRepository = null,
        ?CmsArtistMapper $artistMapper = null,
        ?CmsArtistUploadMapper $uploadMapper = null,
        ?CmsArtistValidationMapper $validationMapper = null,
    ) {
        $this->artistService = $this->artistService ?? new ArtistService();
        $this->eventService = $this->eventService ?? new EventService();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
        $this->uploadMapper = $uploadMapper ?? new CmsArtistUploadMapper();
        $this->artistMapper = $artistMapper ?? new CmsArtistMapper($this->artistService, $this->eventService, $this->sessionRepository);
        $this->validationMapper = $validationMapper ?? new CmsArtistValidationMapper($this->artistService, $this->uploadMapper);
    }

    // Loads every managed artist with the artist mapper so the CMS can render the artist library.
    public function getManagedArtists(): array
    {
        try {
            return $this->artistMapper->mapManagedArtists();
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

    // Loads the artist form options with the artist mapper so the CMS form stays DB-driven.
    public function getArtistFormOptions(): CmsArtistFormOptions
    {
        try {
            return $this->artistMapper->mapFormOptions();
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load artist form options.', 0, $throwable);
        }
    }

    // Builds the artist form input with the artist mapper so edit screens reuse one typed source.
    public function buildArtistFormInputFromArtist(Artist $artist): CmsArtistFormInput
    {
        return $this->artistMapper->mapFormInput($artist);
    }

    // Validates the artist form input with the artist validation mapper.
    public function validateArtistFormInput(CmsArtistFormInput $input, ?int $artistId = null): CmsArtistFormErrors
    {
        return $this->validationMapper->validate($input, $artistId);
    }

    // Creates one artist with the validation, upload, and artist mappers.
    public function createArtistFromInput(CmsArtistFormInput $input): int
    {
        $this->assertValidInput($input);
        $imagePath = $this->uploadMapper->resolveImagePath($input, null);
        $artistId = $this->artistService->create($this->artistMapper->mapArtist($input, null, $imagePath));
        $this->requireArtist($artistId, 'The artist was created but could not be loaded afterwards.');
        $this->artistMapper->syncSessionLinks($artistId, [], $input->sessionIds);

        return $artistId;
    }

    // Updates one artist with the validation, upload, and artist mappers.
    public function updateArtistFromInput(int $artistId, CmsArtistFormInput $input): bool
    {
        $existingArtist = $this->requireArtist($artistId, 'Artist not found.');
        $this->assertValidInput($input, $artistId);
        $existingSessionIds = $this->artistService->findSessionIdsByArtistId($artistId);
        $imagePath = $this->uploadMapper->resolveImagePath($input, $existingArtist);
        $result = $this->artistService->update($this->artistMapper->mapArtist($input, $existingArtist, $imagePath));
        $this->artistMapper->syncSessionLinks($artistId, $existingSessionIds, $input->sessionIds);

        return $result;
    }

    // Deletes one artist after confirming it exists in the shared DB.
    public function deleteArtist(int $artistId): bool
    {
        $this->requireArtist($artistId, 'Artist not found.');

        return $this->artistService->delete($artistId);
    }

    // Throws the first business validation message when the CMS artist form is not valid.
    private function assertValidInput(CmsArtistFormInput $input, ?int $artistId = null): void
    {
        $errors = $this->validationMapper->validate($input, $artistId);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }
    }

    // Loads one artist or throws the business-rule message used by the CMS.
    private function requireArtist(int $artistId, string $message): Artist
    {
        $artist = $this->artistService->findById($artistId);

        if ($artist === null) {
            throw new RuntimeException($message);
        }

        return $artist;
    }
}