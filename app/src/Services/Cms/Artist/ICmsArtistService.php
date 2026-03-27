<?php

namespace App\Services\Cms\Artist;

use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsManagedArtist;
use App\Models\Cms\CmsSectionFormState;

interface ICmsArtistService
{
    /**
     * @return CmsManagedArtist[]
     */
    // Loads every managed artist together with its shared CMS metadata.
    public function getManagedArtists(): array;

    // Loads one artist by id for the admin edit flow.
    public function getArtistById(int $id): ?Artist;

    // Loads the shared metadata needed to build the CMS artist form.
    public function getArtistFormOptions(): CmsArtistFormOptions;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable Dance artist detail-page blocks for the create form.
    public function buildDetailBlocksForCreate(): array;

    // Resolves the typed artist form input for an existing artist.
    public function buildArtistFormInputFromArtist(Artist $artist): CmsArtistFormInput;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable Dance artist detail-page blocks for one stored artist.
    public function buildDetailBlocksFromArtist(Artist $artist): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted Dance artist detail-page blocks for the create form.
    public function buildSubmittedDetailBlocksForCreate(array $request, array $files): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted Dance artist detail-page blocks for one stored artist.
    public function buildSubmittedDetailBlocksFromArtist(int $artistId, array $request, array $files): array;

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Tells the controller whether the submitted Dance artist detail-page blocks contain validation errors.
    public function detailBlocksHaveErrors(array $detailBlocks): bool;

    // Validates one typed artist form input against the shared DB rules.
    public function validateArtistFormInput(CmsArtistFormInput $input, ?int $artistId = null): CmsArtistFormErrors;

    // Creates one artist and its shared session links from the typed CMS artist form input.
    public function createArtistFromInput(CmsArtistFormInput $input, int $createdBy, array $detailBlocks = []): int;

    // Updates one artist and its shared session links from the typed CMS artist form input.
    public function updateArtistFromInput(int $artistId, CmsArtistFormInput $input, array $detailBlocks = []): bool;

    // Deletes one artist together with its linked shared records.
    public function deleteArtist(int $artistId): bool;
}
