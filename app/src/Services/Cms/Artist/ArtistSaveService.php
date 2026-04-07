<?php

namespace App\Services\Cms\Artist;

use App\Exceptions\NotFoundException;
use App\Mappers\CmsMapper\ArtistContentMapper;
use App\Mappers\CmsMapper\ArtistFormMapper;
use App\Mappers\CmsMapper\ArtistUploadMapper;
use App\Models\Artist;
use App\Models\Cms\ArtistFormState;
use App\Models\Cms\ArtistFormData;
use App\Repositories\Artist\ArtistMediaRepository;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistMediaRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Artist\IArtistService;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;

final class ArtistSaveService implements IArtistSaveService
{
    public static function createDefault(): self
    {
        $artistService = ArtistService::createDefault();
        $pageRepository = new PageRepository();
        $pageSectionRepository = new PageSectionRepository();
        $uploadMapper = new ArtistUploadMapper();
        $cmsPageService = \App\Services\Cms\Page\CmsPageService::createDefault();

        return new self(
            artistService: $artistService,
            artistRepository: new ArtistRepository(),
            artistMediaRepository: new ArtistMediaRepository(),
            cmsPageEditorService: CmsPageEditorService::createDefault($cmsPageService),
            formMapper: new ArtistFormMapper(),
            contentMapper: new ArtistContentMapper($uploadMapper),
            uploadMapper: $uploadMapper,
            detailPageService: new ArtistDetailPageService($pageRepository, $pageSectionRepository),
        );
    }

    public function __construct(
        private IArtistService $artistService,
        private IArtistRepository $artistRepository,
        private IArtistMediaRepository $artistMediaRepository,
        private ICmsPageEditorService $cmsPageEditorService,
        private ArtistFormMapper $formMapper,
        private ArtistContentMapper $contentMapper,
        private ArtistUploadMapper $uploadMapper,
        private IArtistDetailPageService $detailPageService,
    ) {}

    // Creates one artist from the typed form state. //
    public function createArtist(ArtistFormState $state, int $createdBy): int
    {
        $this->ensureSavable($state);
        $artistId = $this->storeArtist($state->form, null);
        $artist = $this->requireArtist($artistId, 'The artist was created but could not be loaded afterwards.');
        $this->saveArtistDetails($artist, $createdBy, null, $state->detailBlocks, $state->form);

        return $artistId;
    }

    // Updates one artist from the typed form state. //
    public function updateArtist(ArtistFormState $state): bool
    {
        $artistId = $this->requireStateId($state);
        $existingArtist = $this->requireArtist($artistId, 'Artist not found.');
        $this->ensureSavable($state);
        $result = $this->storeArtist($state->form, $existingArtist) > 0;
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->saveArtistDetails($artist, 0, (string) ($existingArtist->slug ?? ''), $state->detailBlocks, $state->form);

        return $result;
    }

    // Deletes one artist together with its linked detail page. //
    public function deleteArtist(int $artistId): bool
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');
        $this->detailPageService->deleteDetailPage($artist);

        return $this->artistService->delete($artistId);
    }

    // Stores one artist and keeps upload handling inside the mapper layer. //
    private function storeArtist(ArtistFormData $form, ?Artist $existingArtist): int
    {
        $imagePath = $this->uploadMapper->resolveImagePath($form, $existingArtist);
        $artist = $this->formMapper->mapArtist($form, $existingArtist, $imagePath);

        return $existingArtist === null
            ? $this->artistService->create($artist)
            : ($this->artistService->update($artist) ? (int) $artist->id : 0);
    }

    // Saves the linked detail page and the public artist content. //
    private function saveArtistDetails(Artist $artist, int $createdBy, ?string $previousSlug, array $detailBlocks, ArtistFormData $form): void
    {
        $page = $this->detailPageService->saveDetailPage($artist, $createdBy, $previousSlug);

        if ($detailBlocks !== []) {
            $this->cmsPageEditorService->syncPageBlocks($page, $detailBlocks);
        }

        $this->saveArtistContent((int) ($artist->id ?? 0), $form);
    }

    // Saves the artist albums, detail media, and career stats. //
    private function saveArtistContent(int $artistId, ArtistFormData $form): void
    {
        $definitions = $this->formMapper->getDanceArtistMediaSlotDefinitions();
        $this->artistRepository->replaceAlbumsForArtist($artistId, $this->contentMapper->mapAlbums($form));
        $this->artistMediaRepository->replaceForArtist($artistId, $this->contentMapper->mapMedia($form, $definitions));
        $this->artistRepository->replaceStatsForArtist($artistId, $this->contentMapper->mapStats($form));
    }

    // Guards the artist save flow so invalid form states never reach storage. //
    private function ensureSavable(ArtistFormState $state): void
    {
        if ($state->hasErrors()) {
            throw new ValidationException($this->firstStateMessage($state));
        }
    }

    // Resolves the first business message that should be shown for a failed save. //
    private function firstStateMessage(ArtistFormState $state): string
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

    // Loads one artist or throws the business-rule message used by the CMS. //
    private function requireArtist(int $artistId, string $message): Artist
    {
        $artist = $this->artistService->findById($artistId);

        if ($artist !== null) {
            return $artist;
        }

        throw new NotFoundException($message);
    }

    // Loads the required artist id from the typed form state. //
    private function requireStateId(ArtistFormState $state): int
    {
        if ($state->id !== null) {
            return $state->id;
        }

        throw new NotFoundException('Artist not found.');
    }
}
use App\Exceptions\ValidationException;
