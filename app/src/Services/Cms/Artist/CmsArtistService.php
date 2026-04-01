<?php

namespace App\Services\Cms\Artist;

use App\Exceptions\CmsArtistException;
use App\Mappers\CmsMapper\CmsArtistMapper;
use App\Mappers\CmsMapper\CmsArtistPageMapper;
use App\Mappers\CmsMapper\CmsArtistUploadMapper;
use App\Mappers\CmsMapper\CmsArtistValidationMapper;
use App\Models\Artist;
use App\Models\ArtistAlbum;
use App\Models\Cms\CmsArtistEditorState;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Dance\ArtistMedia;
use App\Models\Dance\ArtistStat;
use App\Repositories\Artist\ArtistMediaRepository;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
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
        private ?IArtistRepository $artistRepository = null,
        private ?ArtistMediaRepository $artistMediaRepository = null,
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
        $this->artistRepository = $this->artistRepository ?? new ArtistRepository();
        $this->artistMediaRepository = $this->artistMediaRepository ?? new ArtistMediaRepository();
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
        $this->validationMapper = $validationMapper ?? new CmsArtistValidationMapper(
            $this->artistService,
            $this->eventService,
            $this->pageRepository,
            $this->uploadMapper,
        );
    }

    // Loads every managed artist with the artist mapper so the CMS can render the artist library.
    public function getManagedArtists(): array
    {
        return $this->artistMapper->mapManagedArtists();
    }

    // Loads the shared metadata needed to build the CMS artist form.
    public function getArtistFormOptions(): CmsArtistFormOptions
    {
        return $this->artistMapper->mapFormOptions();
    }

    // Loads the clean create-state used by the Dance artist CMS form.
    public function getCreateEditorState(): CmsArtistEditorState
    {
        return $this->editorState(
            null,
            CmsArtistFormInput::empty($this->artistMapper->getDanceArtistMediaSlotDefinitions()),
            CmsArtistFormErrors::empty(),
            $this->templateDetailBlocks(),
        );
    }

    // Loads the clean edit-state used by the Dance artist CMS form.
    public function getEditEditorState(int $artistId): CmsArtistEditorState
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');

        return $this->editorState($artistId, $this->artistMapper->mapFormInput($artist), CmsArtistFormErrors::empty(), $this->detailBlocksForArtist($artist));
    }

    // Builds the submitted create-state used by the Dance artist CMS form.
    public function getSubmittedCreateEditorState(array $request, array $files): CmsArtistEditorState
    {
        return $this->submittedState(
            null,
            CmsArtistFormInput::fromRequest($request, $files, $this->artistMapper->getDanceArtistMediaSlotDefinitions()),
            $request,
            $files,
        );
    }

    // Builds the submitted edit-state used by the Dance artist CMS form.
    public function getSubmittedEditEditorState(int $artistId, array $request, array $files): CmsArtistEditorState
    {
        return $this->submittedState(
            $artistId,
            CmsArtistFormInput::fromRequest($request, $files, $this->artistMapper->getDanceArtistMediaSlotDefinitions()),
            $request,
            $files,
        );
    }

    // Creates one Dance artist from the typed CMS editor state.
    public function createArtist(CmsArtistEditorState $state, int $createdBy): int
    {
        $this->ensureSavable($state);
        $artistId = $this->storeArtist($state->input, null);
        $artist = $this->requireArtist($artistId, 'The artist was created but could not be loaded afterwards.');
        $this->syncArtistDetails($artist, $createdBy, $state->detailBlocks, $state->input);

        return $artistId;
    }

    // Updates one Dance artist from the typed CMS editor state.
    public function updateArtist(CmsArtistEditorState $state): bool
    {
        $artistId = $this->requireStateId($state);
        $existingArtist = $this->requireArtist($artistId, 'Artist not found.');
        $this->ensureSavable($state);
        $result = $this->storeArtist($state->input, $existingArtist) > 0;
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->syncArtistDetails($artist, 0, $state->detailBlocks, $state->input);

        return $result;
    }

    // Deletes one artist together with its linked Dance artist page.
    public function deleteArtist(int $artistId): bool
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->artistPageMapper->deleteDetailPageForArtist($artist);

        return $this->artistService->delete($artistId);
    }

    // Builds the submitted editor state so the controller can render the same typed form on validation errors.
    private function submittedState(?int $artistId, CmsArtistFormInput $input, array $request, array $files): CmsArtistEditorState
    {
        $artist = $artistId !== null ? $this->requireArtist($artistId, 'Artist not found.') : null;
        $detailBlocks = $artist !== null
            ? $this->cmsPageEditorService->buildSubmittedPageBlocks($this->requireDetailPage($artist), $request, $files)
            : $this->cmsPageEditorService->buildSubmittedTemplateBlocks($this->requireDetailPageDefinitionId(), $request, $files);

        return $this->editorState($artistId, $input, $this->validationMapper->validate($input, $artistId), $detailBlocks);
    }

    // Builds the typed artist editor state used by the CMS create and edit screens.
    private function editorState(?int $artistId, CmsArtistFormInput $input, CmsArtistFormErrors $errors, array $detailBlocks): CmsArtistEditorState
    {
        return new CmsArtistEditorState(
            id: $artistId,
            input: $input,
            options: $this->artistMapper->mapFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );
    }

    // Builds the clean Dance artist template blocks used by the create form.
    private function templateDetailBlocks(): array
    {
        return $this->cmsPageEditorService->buildTemplateBlocks($this->requireDetailPageDefinitionId());
    }

    // Builds the stored Dance artist page blocks used by the edit form.
    private function detailBlocksForArtist(Artist $artist): array
    {
        return $this->cmsPageEditorService->buildPageBlocks($this->requireDetailPage($artist));
    }

    // Stores one artist and keeps the upload path handling inside the CMS mapper layer.
    private function storeArtist(CmsArtistFormInput $input, ?Artist $existingArtist): int
    {
        $imagePath = $this->uploadMapper->resolveImagePath($input, $existingArtist);
        $artist = $this->artistMapper->mapArtist($input, $existingArtist, $imagePath);

        return $existingArtist === null ? $this->artistService->create($artist) : ($this->artistService->update($artist) ? (int) $artist->id : 0);
    }

    // Syncs the saved artist detail page and public detail content in one place.
    private function syncArtistDetails(Artist $artist, int $createdBy, array $detailBlocks, CmsArtistFormInput $input): void
    {
        $artistId = (int) ($artist->id ?? 0);
        $this->artistPageMapper->ensureDetailPageForArtist($artist, $createdBy);

        if ($detailBlocks !== []) {
            $this->cmsPageEditorService->syncPageBlocks($this->requireDetailPage($artist), $detailBlocks);
        }

        $this->syncArtistContent($artistId, $input);
    }

    // Syncs the stored artist albums, fixed detail media, and career stats shown on the public page.
    private function syncArtistContent(int $artistId, CmsArtistFormInput $input): void
    {
        $this->artistRepository->replaceAlbumsForArtist($artistId, $this->mapAlbums($input));
        $this->artistMediaRepository->replaceForArtist($artistId, $this->mapMedia($input));
        $this->artistRepository->replaceStatsForArtist($artistId, $this->mapStats($input));
    }

    /**
     * @return ArtistAlbum[]
     */
    // Maps the submitted album cards into the stored artist album rows.
    private function mapAlbums(CmsArtistFormInput $input): array
    {
        $albums = [];

        foreach ($input->albums as $index => $album) {
            if (!$album->hasContent()) {
                continue;
            }

            $coverImage = $this->uploadMapper->resolveAlbumCoverPath($album, $index + 1);
            $sortOrder = is_numeric($album->sortOrder) ? (int) $album->sortOrder : ($index + 1);

            $albums[] = new ArtistAlbum(
                id: 0,
                artistId: $input->id ?? 0,
                title: $album->title,
                releaseDate: $album->releaseDate !== '' ? $album->releaseDate : null,
                description: $album->description !== '' ? $album->description : null,
                coverImage: $coverImage !== '' ? $coverImage : null,
                listenUrl: $album->listenUrl !== '' ? $album->listenUrl : null,
                sortOrder: $sortOrder,
                buttonText: $album->buttonText !== '' ? $album->buttonText : null,
                artistName: null,
            );
        }

        return $albums;
    }

    /**
     * @return ArtistMedia[]
     */
    // Maps the submitted fixed dance detail media slots back into the stored artist media rows.
    private function mapMedia(CmsArtistFormInput $input): array
    {
        $slotPaths = $this->uploadMapper->resolveMediaSlotPaths($input->mediaSlots);
        $definitionsByType = [];
        $media = [];

        foreach ($this->artistMapper->getDanceArtistMediaSlotDefinitions() as $definition) {
            $definitionsByType[$definition->imageType] = $definition;
        }

        foreach ($slotPaths as $imageType => $path) {
            $storedPath = trim($path);

            if ($storedPath === '') {
                continue;
            }

            [$mediaType, $sortOrder] = $this->mediaTypeAndOrder($imageType);
            $definition = $definitionsByType[$imageType] ?? null;

            $media[] = new ArtistMedia(
                id: 0,
                artistId: $input->id ?? 0,
                fileName: $storedPath,
                mediaType: $mediaType,
                altText: $definition?->label,
                sortOrder: $sortOrder,
            );
        }

        return $media;
    }

    /**
     * @return ArtistStat[]
     */
    // Filters the submitted stat cards down to the public stats that actually contain content.
    private function mapStats(CmsArtistFormInput $input): array
    {
        return array_values(array_filter(
            $input->stats,
            static fn(ArtistStat $stat): bool => trim($stat->statValue) !== '' || trim($stat->statLabel) !== '',
        ));
    }

    /**
     * @return array{0:string,1:int}
     */
    // Resolves one fixed editor slot back to the stored artist media type and sort order.
    private function mediaTypeAndOrder(string $imageType): array
    {
        if (preg_match('/^(top_song|top_album|gallery)_(\d+)$/', $imageType, $matches) === 1) {
            return [$matches[1], (int) $matches[2]];
        }

        return [$imageType, 1];
    }

    // Guards the CMS artist save flow so invalid editor states never reach storage.
    private function ensureSavable(CmsArtistEditorState $state): void
    {
        if ($state->hasErrors()) {
            throw new CmsArtistException($this->firstStateMessage($state));
        }
    }

    // Resolves the first business message that should be shown for a failed artist save.
    private function firstStateMessage(CmsArtistEditorState $state): string
    {
        if ($state->errors->hasAny()) {
            return $state->errors->firstMessage();
        }

        foreach ($state->detailBlocks as $detailBlock) {
            if ($detailBlock->errors->hasAny()) {
                return $detailBlock->errors->firstMessage();
            }
        }

        return 'The artist could not be saved.';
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

    // Loads the required artist id from the typed editor state.
    private function requireStateId(CmsArtistEditorState $state): int
    {
        if ($state->id === null) {
            throw new CmsArtistException('Artist not found.');
        }

        return $state->id;
    }
}
