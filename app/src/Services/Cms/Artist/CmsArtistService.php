<?php

namespace App\Services\Cms\Artist;

use App\Exceptions\CmsArtistException;
use App\Mappers\CmsMapper\CmsArtistMapper;
use App\Mappers\CmsMapper\CmsArtistPageMapper;
use App\Mappers\CmsMapper\CmsArtistUploadMapper;
use App\Mappers\CmsMapper\CmsArtistValidationMapper;
use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsManagedArtist;
use App\Models\Cms\CmsSectionFormState;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Artist\IArtistService;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;

final class CmsArtistService implements ICmsArtistService
{
    private CmsArtistMapper $artistMapper;
    private CmsArtistPageMapper $artistPageMapper;
    private CmsArtistUploadMapper $uploadMapper;
    private CmsArtistValidationMapper $validationMapper;

    public function __construct(
        private ?IArtistService $artistService = null,
        private ?IEventService $eventService = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ICmsPageEditorService $cmsPageEditorService = null,
        ?CmsArtistMapper $artistMapper = null,
        ?CmsArtistPageMapper $artistPageMapper = null,
        ?CmsArtistUploadMapper $uploadMapper = null,
        ?CmsArtistValidationMapper $validationMapper = null,
    ) {
        $this->artistService = $this->artistService ?? new ArtistService();
        $this->eventService = $this->eventService ?? new EventService();
        $this->sessionRepository = $this->sessionRepository ?? new SessionRepository();
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
        $this->cmsPageEditorService = $this->cmsPageEditorService ?? new CmsPageEditorService();
        $this->uploadMapper = $uploadMapper ?? new CmsArtistUploadMapper();
        $this->artistMapper = $artistMapper ?? new CmsArtistMapper(
            $this->artistService,
            $this->eventService,
            $this->sessionRepository,
            $this->pageRepository,
            $this->pageSectionRepository,
        );
        $this->artistPageMapper = $artistPageMapper ?? new CmsArtistPageMapper($this->pageRepository, $this->pageSectionRepository);
        $this->validationMapper = $validationMapper ?? new CmsArtistValidationMapper($this->artistService, $this->uploadMapper);
    }

    // Loads every managed artist with the artist mapper so the CMS can render the artist library.
    public function getManagedArtists(): array
    {
        return $this->artistMapper->mapManagedArtists();
    }

    // Loads one artist by id for the admin edit flow.
    public function getArtistById(int $id): ?Artist
    {
        return $this->artistService->findById($id);
    }

    // Loads the artist form options with the artist mapper so the CMS form stays DB-driven.
    public function getArtistFormOptions(): CmsArtistFormOptions
    {
        return $this->artistMapper->mapFormOptions();
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable Dance artist detail-page blocks for the create form.
    public function buildDetailBlocksForCreate(): array
    {
        return $this->cmsPageEditorService->buildTemplateBlocks($this->requireDetailPageDefinitionId());
    }

    // Builds the artist form input with the artist mapper so edit screens reuse one typed source.
    public function buildArtistFormInputFromArtist(Artist $artist): CmsArtistFormInput
    {
        return $this->artistMapper->mapFormInput($artist);
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable Dance artist detail-page blocks for one stored artist.
    public function buildDetailBlocksFromArtist(Artist $artist): array
    {
        return $this->cmsPageEditorService->buildPageBlocks($this->requireDetailPage($artist));
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted Dance artist detail-page blocks for the create form.
    public function buildSubmittedDetailBlocksForCreate(array $request, array $files): array
    {
        return $this->cmsPageEditorService->buildSubmittedTemplateBlocks($this->requireDetailPageDefinitionId(), $request, $files);
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted Dance artist detail-page blocks for one stored artist.
    public function buildSubmittedDetailBlocksFromArtist(int $artistId, array $request, array $files): array
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');

        return $this->cmsPageEditorService->buildSubmittedPageBlocks($this->requireDetailPage($artist), $request, $files);
    }

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Tells the controller whether the submitted Dance artist detail-page blocks contain validation errors.
    public function detailBlocksHaveErrors(array $detailBlocks): bool
    {
        return $this->cmsPageEditorService->hasErrors($detailBlocks);
    }

    // Validates the artist form input with the artist validation mapper.
    public function validateArtistFormInput(CmsArtistFormInput $input, ?int $artistId = null): CmsArtistFormErrors
    {
        return $this->validationMapper->validate($input, $artistId);
    }

    // Creates one artist with the validation, upload, artist, and page mappers.
    public function createArtistFromInput(CmsArtistFormInput $input, int $createdBy, array $detailBlocks = []): int
    {
        $this->assertValidInput($input);
        $imagePath = $this->uploadMapper->resolveImagePath($input, null);
        $artistId = $this->artistService->create($this->artistMapper->mapArtist($input, null, $imagePath));
        $artist = $this->requireArtist($artistId, 'The artist was created but could not be loaded afterwards.');
        $this->artistMapper->syncSessionLinks($artistId, [], $input->sessionIds);
        $this->artistPageMapper->ensureDetailPageForArtist($artist, $createdBy);
        $this->syncDetailBlocks($artist, $detailBlocks);

        return $artistId;
    }

    // Updates one artist with the validation, upload, artist, and page mappers.
    public function updateArtistFromInput(int $artistId, CmsArtistFormInput $input, array $detailBlocks = []): bool
    {
        $existingArtist = $this->requireArtist($artistId, 'Artist not found.');
        $this->assertValidInput($input, $artistId);
        $existingSessionIds = $this->artistService->findSessionIdsByArtistId($artistId);
        $imagePath = $this->uploadMapper->resolveImagePath($input, $existingArtist);
        $result = $this->artistService->update($this->artistMapper->mapArtist($input, $existingArtist, $imagePath));
        $this->artistMapper->syncSessionLinks($artistId, $existingSessionIds, $input->sessionIds);
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->artistPageMapper->ensureDetailPageForArtist($artist, 0);
        $this->syncDetailBlocks($artist, $detailBlocks);

        return $result;
    }

    // Deletes one artist together with its linked Dance artist page.
    public function deleteArtist(int $artistId): bool
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->artistPageMapper->deleteDetailPageForArtist($artist);

        return $this->artistService->delete($artistId);
    }

    // Throws the first business validation message when the CMS artist form is not valid.
    private function assertValidInput(CmsArtistFormInput $input, ?int $artistId = null): void
    {
        $errors = $this->validationMapper->validate($input, $artistId);

        if ($errors->hasAny()) {
            throw new CmsArtistException($errors->firstMessage());
        }
    }

    // Loads one artist or throws the business-rule message used by the CMS.
    private function requireArtist(int $artistId, string $message): Artist
    {
        $artist = $this->artistService->findById($artistId);

        if ($artist === null) {
            throw new CmsArtistException($message);
        }

        return $artist;
    }

    // Resolves the stored Dance artist detail-page definition id.
    private function requireDetailPageDefinitionId(): int
    {
        $pageDefinitionId = $this->pageRepository->findPageDefinitionIdByCode('detail-dance-artist');

        if ($pageDefinitionId === null) {
            throw new CmsArtistException('The Dance artist page template is missing in the CMS.');
        }

        return $pageDefinitionId;
    }

    // Loads the linked Dance artist detail page after ensuring it exists.
    private function requireDetailPage(Artist $artist): \App\Models\Page
    {
        $this->artistPageMapper->ensureDetailPageForArtist($artist, 0);
        $page = $this->pageRepository->findBySlug((string) ($artist->slug ?? ''));

        if ($page === null) {
            throw new CmsArtistException('The linked Dance artist page could not be loaded.');
        }

        return $page;
    }

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Syncs the submitted Dance artist detail-page blocks onto the linked page.
    private function syncDetailBlocks(Artist $artist, array $detailBlocks): void
    {
        if ($detailBlocks === []) {
            return;
        }

        $this->cmsPageEditorService->syncPageBlocks($this->requireDetailPage($artist), $detailBlocks);
    }
}
