<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Framework\Controller;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Cms\ArtistFormState;
use App\Services\Cms\Artist\ArtistFormLoader;
use App\Services\Cms\Artist\ArtistSaveService;
use App\Services\Cms\Artist\IArtistFormLoader;
use App\Services\Cms\Artist\IArtistSaveService;
use App\ViewModels\Admin\Artists\ArtistFormViewModel;
use App\ViewModels\Admin\Artists\ArtistIndexViewModel;

final class ArtistsAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(ArtistFormLoader::createDefault(), ArtistSaveService::createDefault());
    }

    public function __construct(
        private IArtistFormLoader $artistFormLoader,
        private IArtistSaveService $artistSaveService,
    ) {}

    // GET: Loads the shared admin artist library.
    public function showArtists(): void
    {
        $this->requireAdmin();
        $selectedType = trim((string) ($_GET['type'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));
        $managedArtists = $this->artistFormLoader->getManagedArtists();
        $artistTypes = $this->artistFormLoader->getArtistFormOptions()->artistTypes;
        $viewModel = ArtistIndexViewModel::fromManagedArtists($managedArtists, $artistTypes, $selectedType, $search);
        $this->view('admin/artists/index', ['viewModel' => $viewModel, 'csrfToken' => $this->csrfToken()]);
    }

    // GET: Loads the shared create-artist screen.
    public function showCreateArtistForm(): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->artistFormLoader->getCreateFormState());
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // POST: Stores one new shared artist and its linked detail content.
    public function storeArtist(): void
    {
        $this->requireAdmin();
        $this->saveNewArtist();
    }

    // GET: Loads one shared artist into the edit form.
    public function editArtist(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->renderForm($this->artistFormLoader->getEditFormState((int) ($vars['id'] ?? 0)));
        } catch (NotFoundException|ConflictException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // POST: Updates one shared artist and its linked detail content.
    public function updateArtist(array $vars = []): void
    {
        $this->requireAdmin();
        $this->saveExistingArtist((int) ($vars['id'] ?? 0));
    }

    // POST: Deletes one shared artist and its linked records.
    public function deleteArtist(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->requireCsrfToken();
            $this->artistSaveService->deleteArtist((int) ($vars['id'] ?? 0));
            $this->ok('/admin/artists', 'Artist deleted successfully.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/artists', $exception->getMessage());
        }
    }

    // POST: Saves one new artist from the submitted admin form.
    private function saveNewArtist(): void
    {
        try {
            $this->requireCsrfToken();
            $state = $this->artistFormLoader->getSubmittedCreateFormState($_POST, $_FILES);

            if ($this->renderInvalidForm($state)) {
                return;
            }

            $this->artistSaveService->createArtist($state, $this->sessionUserId());
            $this->ok('/admin/artists', 'Artist created successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->renderFailure($state, $exception->getMessage());
        }
    }

    // POST: Saves one existing artist from the submitted admin form.
    private function saveExistingArtist(int $artistId): void
    {
        try {
            $this->requireCsrfToken();
            $state = $this->artistFormLoader->getSubmittedEditFormState($artistId, $_POST, $_FILES);

            if ($this->renderInvalidForm($state)) {
                return;
            }

            $this->artistSaveService->updateArtist($state);
            $this->ok('/admin/artists', 'Artist updated successfully.');
        } catch (ValidationException|NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->renderFailure($state ?? null, $exception->getMessage());
        }
    }

    // Shows the submitted form again when the artist state has validation errors.
    private function renderInvalidForm(ArtistFormState $state): bool
    {
        if (!$state->hasErrors()) {
            return false;
        }

        $this->renderForm($state);

        return true;
    }

    // Loads the shared artist form with the typed viewmodel.
    private function renderForm(ArtistFormState $state): void
    {
        $this->view('admin/artists/edit', [
            'viewModel' => ArtistFormViewModel::fromFormState($state),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Shows the save failure on the artist form when submitted state exists.
    private function renderFailure(?ArtistFormState $state, string $message): void
    {
        if ($state === null) {
            $this->fail('/admin/artists', $message);
            return;
        }

        $this->error($message);
        $this->renderForm($state->withFormError($message));
    }
}
