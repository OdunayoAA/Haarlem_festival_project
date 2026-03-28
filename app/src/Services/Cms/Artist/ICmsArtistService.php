<?php

namespace App\Services\Cms\Artist;

use App\Models\Cms\CmsArtistEditorState;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsManagedArtist;

interface ICmsArtistService
{
    /**
     * @return CmsManagedArtist[]
     */
    // Loads every managed artist together with its shared CMS metadata.
    public function getManagedArtists(): array;

    // Loads the shared metadata needed to build the CMS artist form.
    public function getArtistFormOptions(): CmsArtistFormOptions;

    // Loads the clean create-state used by the Dance artist CMS form.
    public function getCreateEditorState(): CmsArtistEditorState;

    // Loads the clean edit-state used by the Dance artist CMS form.
    public function getEditEditorState(int $artistId): CmsArtistEditorState;

    // Builds the submitted create-state used by the Dance artist CMS form.
    public function getSubmittedCreateEditorState(array $request, array $files): CmsArtistEditorState;

    // Builds the submitted edit-state used by the Dance artist CMS form.
    public function getSubmittedEditEditorState(int $artistId, array $request, array $files): CmsArtistEditorState;

    // Creates one Dance artist from the typed CMS editor state.
    public function createArtist(CmsArtistEditorState $state, int $createdBy): int;

    // Updates one Dance artist from the typed CMS editor state.
    public function updateArtist(CmsArtistEditorState $state): bool;

    // Deletes one artist together with its linked shared records.
    public function deleteArtist(int $artistId): bool;
}